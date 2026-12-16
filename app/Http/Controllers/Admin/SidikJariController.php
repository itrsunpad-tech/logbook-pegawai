<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FingerprintLog;
use App\Models\Logbook;
use App\Models\LogbookAccessOverride;
use App\Models\Shift;
use App\Models\User;
use App\Support\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SidikJariController extends Controller
{
    /** Halaman monitoring: seluruh tap lintas tanggal, terbaru ditampilkan lebih dulu. */
    public function index(): View
    {
        $logs = FingerprintLog::with('user')
            ->orderByDesc('punched_at')
            ->orderByDesc('id')
            ->get()
            ->values();
        $awal = $this->barisKumpulan($logs);

        return view('admin.sidik-jari.index', [
            'awal'    => $awal,
            'status'  => $this->status(),
            'hariIni' => $this->ringkasanHariIni(),
            'units'   => User::query()->whereNotNull('employee_unit')->where('employee_unit', '!=', '')
                ->distinct()->orderBy('employee_unit')->pluck('employee_unit'),
        ]);
    }

    /**
     * Dipanggil JavaScript tiap beberapa detik: kirim data yang lebih baru dari id ?after=...
     */
    public function terbaru(Request $request): JsonResponse
    {
        $after = max(0, (int) $request->query('after', 0));
        $logs = FingerprintLog::with('user')
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(100)
            ->get();
        $baris = [];
        if ($logs->isNotEmpty()) {
            $fingerprintIds = $logs->pluck('fingerprint_id')->filter()->unique()->values();
            $tanggalTap = $logs->map(fn (FingerprintLog $log) => $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->toDateString());
            $mulaiKonteks = Carbon::parse($tanggalTap->min(), FingerprintLog::TZ_TAMPIL)->subDay()->startOfDay()->utc();
            $akhirKonteks = Carbon::parse($tanggalTap->max(), FingerprintLog::TZ_TAMPIL)->addDay()->endOfDay()->utc();
            $konteks = FingerprintLog::with('user')
                ->whereIn('fingerprint_id', $fingerprintIds)
                ->whereBetween('punched_at', [$mulaiKonteks, $akhirKonteks])
                ->orderByDesc('punched_at')
                ->orderByDesc('id')
                ->get();
            $baris = $this->barisKumpulan($konteks);
        }

        return response()->json([
            'rows'     => $baris,
            'status'   => $this->status(),
            'hari_ini' => $this->ringkasanHariIni(),
        ]);
    }

    /** Buka kunci logbook harian pegawai untuk satu tanggal berdasarkan persetujuan HC. */
    public function bukaAksesLogbook(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $user = User::query()->findOrFail($data['user_id']);
        if (! $user->fingerprint_id) {
            return back()->with('error', 'Pegawai belum memiliki ID sidik jari yang terdaftar.');
        }

        $tanggal = Carbon::parse($data['tanggal'], FingerprintLog::TZ_TAMPIL);
        $checkIn = FingerprintLog::query()
            ->where('fingerprint_id', $user->fingerprint_id)
            ->where('punch_state', 0)
            ->whereBetween('punched_at', [
                $tanggal->copy()->startOfDay()->utc(),
                $tanggal->copy()->endOfDay()->utc(),
            ])
            ->orderBy('punched_at')
            ->first();

        if (! $checkIn) {
            return back()->with('error', 'Data fingerprint masuk untuk tanggal tersebut tidak ditemukan.');
        }

        $waktuMasuk = $checkIn->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
        $shift = WorkSchedule::cocokkanDariTap($user, $waktuMasuk);
        $menitTerlambat = WorkSchedule::menitTerlambat($waktuMasuk, $shift);
        $tingkatTerlambat = WorkSchedule::tingkatTerlambat($menitTerlambat);
        $tingkatKunci = (int) config('tardiness.tingkat_kunci_logbook_min', 3);

        if (! $shift || ! $tingkatTerlambat || $tingkatTerlambat < $tingkatKunci) {
            return back()->with('error', "Akses hanya dapat dibuka untuk keterlambatan Tingkat {$tingkatKunci} ke atas.");
        }

        if (Logbook::query()->where('user_id', $user->id)->whereDate('tanggal', $tanggal)->where('jenis', Logbook::HARIAN)->exists()) {
            return back()->with('error', 'Logbook harian tanggal tersebut sudah pernah dikirim.');
        }

        LogbookAccessOverride::query()->updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => $tanggal->toDateString()],
            ['opened_by' => $request->user()->id],
        );

        return back()->with('success', "Akses logbook {$user->name} untuk {$tanggal->format('d/m/Y')} berhasil dibuka.");
    }

    /** Perbarui waktu pada tap fingerprint asli yang dipetakan sebagai masuk/pulang. */
    public function resetWaktu(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'check_in' => ['nullable', 'date_format:H:i:s'],
            'check_out' => ['nullable', 'date_format:H:i:s'],
        ]);

        $user = User::query()->findOrFail($data['user_id']);
        if (! $user->fingerprint_id) {
            return back()->with('error', 'Pegawai belum memiliki ID sidik jari yang terdaftar.');
        }

        $tanggal = Carbon::parse($data['tanggal'], FingerprintLog::TZ_TAMPIL);
        $mulaiTap = $tanggal->copy()->subDay()->startOfDay()->utc();
        // Sertakan tap dini hari berikutnya yang dipasangkan sebagai checkout tanggal kerja ini.
        $akhirTap = $tanggal->copy()->addDay()->endOfDay()->utc();
        $tapHarian = WorkSchedule::kelompokkanTapPerHari(
            FingerprintLog::query()
                ->where('fingerprint_id', $user->fingerprint_id)
                ->whereIn('punch_state', [0, 1])
                ->whereBetween('punched_at', [$mulaiTap, $akhirTap])
                ->orderBy('punched_at')
                ->get(),
            $user
        )->get($tanggal->toDateString(), collect());

        $pemetaan = WorkSchedule::petakanCheckInCheckOut($user, $tapHarian);
        $checkInLog = $pemetaan['masuk'];
        $checkOutLog = $pemetaan['pulang'];
        if (! $checkInLog && ! $checkOutLog) {
            return back()->with('error', 'Tap masuk atau pulang untuk tanggal tersebut tidak ditemukan.');
        }

        if (filled($data['check_in'] ?? null) && ! $checkInLog) {
            return back()->with('error', 'Tap check-in tidak ditemukan untuk diperbarui.');
        }
        if (filled($data['check_out'] ?? null) && ! $checkOutLog) {
            return back()->with('error', 'Tap check-out tidak ditemukan untuk diperbarui.');
        }

        DB::transaction(function () use ($data, $tanggal, $checkInLog, $checkOutLog, $user) {
            if (filled($data['check_in'] ?? null)) {
                $waktuMasuk = Carbon::createFromFormat('Y-m-d H:i:s', $tanggal->format('Y-m-d').' '.$data['check_in'], FingerprintLog::TZ_TAMPIL);
                $checkInLog->forceFill(['punched_at' => $waktuMasuk->copy()->utc()])->save();
            }

            if (filled($data['check_out'] ?? null)) {
                $tanggalCheckout = $tanggal->copy();
                $waktuMasukForm = $data['check_in'] ?? ($checkInLog?->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i:s'));
                $waktuCheckoutForm = $data['check_out'];
                $checkoutAsliBesok = $checkOutLog->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->toDateString() !== $tanggal->toDateString();
                if ($checkoutAsliBesok || (filled($waktuMasukForm) && $waktuCheckoutForm < $waktuMasukForm)) {
                    $tanggalCheckout->addDay();
                }
                $waktuPulang = Carbon::createFromFormat('Y-m-d H:i:s', $tanggalCheckout->format('Y-m-d').' '.$waktuCheckoutForm, FingerprintLog::TZ_TAMPIL);
                $checkOutLog->forceFill(['punched_at' => $waktuPulang->copy()->utc()])->save();
            }

            // Reset waktu meminta status logbook dihitung ulang dari waktu tap
            // terbaru, jadi izin buka lama untuk user/tanggal ini tidak dipakai lagi.
            if (filled($data['check_in'] ?? null) || filled($data['check_out'] ?? null)) {
                LogbookAccessOverride::query()
                    ->where('user_id', $user->id)
                    ->whereDate('tanggal', $tanggal->toDateString())
                    ->delete();
            }

        });

        return back()->with('success', "Waktu check-in/check-out {$user->name} untuk {$tanggal->format('d/m/Y')} berhasil diperbarui pada data fingerprint.");
    }

    /**
     * Balik status satu tap Masuk <-> Pulang. Pengelompokan hari, check-in/check-out, dan
     * keterlambatan dihitung ulang dari status baru, termasuk untuk shift yang melewati tengah malam.
     */
    public function ubahStatus(Request $request)
    {
        $data = $request->validate([
            'log_id' => ['required', 'integer'],
        ]);

        $log = FingerprintLog::query()->with('user')->findOrFail($data['log_id']);
        $user = $log->user;
        $statusLama = (int) $log->punch_state;

        if (! $user) {
            return back()->with('error', 'Pegawai untuk tap ini belum terdaftar.');
        }
        if (! in_array($statusLama, [0, 1], true)) {
            return back()->with('error', 'Hanya tap Masuk atau Pulang yang dapat diubah statusnya.');
        }

        $sebelum = $this->petaMasukUtama($user, $log);

        DB::transaction(function () use ($log, $statusLama, $user, $sebelum) {
            $log->forceFill(['punch_state' => $statusLama === 0 ? 1 : 0])->save();

            // Izin buka logbook hanya berlaku untuk keterlambatan check-in lama. Jika check-in
            // utama suatu hari berubah, izin untuk hari itu dihitung ulang dan dihapus.
            $sesudah = $this->petaMasukUtama($user, $log);
            $tanggalBerubah = collect(array_keys($sebelum + $sesudah))
                ->filter(fn ($tanggal) => ($sebelum[$tanggal] ?? null) !== ($sesudah[$tanggal] ?? null))
                ->values()
                ->all();

            if ($tanggalBerubah) {
                LogbookAccessOverride::query()
                    ->where('user_id', $user->id)
                    ->whereIn('tanggal', $tanggalBerubah)
                    ->delete();
            }
        });

        $waktu = $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i');
        $dari = $statusLama === 0 ? 'Masuk' : 'Pulang';
        $menjadi = $statusLama === 0 ? 'Pulang' : 'Masuk';

        return back()->with('success', "Tap {$waktu} {$user->name} diubah dari {$dari} menjadi {$menjadi}.");
    }

    /** Peta tanggal kerja => id tap Masuk utama, dengan konteks dua hari di kiri-kanan tap. */
    private function petaMasukUtama(User $user, FingerprintLog $log): array
    {
        $tanggal = $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
        $logs = FingerprintLog::query()
            ->where('fingerprint_id', $log->fingerprint_id)
            ->whereIn('punch_state', [0, 1])
            ->whereBetween('punched_at', [
                $tanggal->copy()->subDays(2)->startOfDay()->utc(),
                $tanggal->copy()->addDays(2)->endOfDay()->utc(),
            ])
            ->orderBy('punched_at')
            ->get();

        return WorkSchedule::kelompokkanTapPerHari($logs, $user)
            ->map(fn ($tapHarian) => WorkSchedule::petakanCheckInCheckOut($user, $tapHarian)['masuk']?->id)
            ->all();
    }

    /**
     * Bentuk data satu tap untuk ditampilkan (waktu dikonversi ke WIB).
     */
    private function barisKumpulan(EloquentCollection $logs): array
    {
        $tanggalPerBaris = $logs->mapWithKeys(function (FingerprintLog $log) {
            $tanggal = $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->toDateString();

            return [$log->id => $tanggal];
        });
        $userIds = $logs->pluck('user.id')->filter()->unique()->values();
        $tanggal = $tanggalPerBaris->unique()->values();
        $aksesTerbuka = LogbookAccessOverride::query()
            ->whereIn('user_id', $userIds)
            ->whereIn('tanggal', $tanggal)
            ->get(['user_id', 'tanggal'])
            ->mapWithKeys(fn (LogbookAccessOverride $akses) => [$akses->user_id.'|'.$akses->tanggal->toDateString() => true])
            ->all();
        $logbookTerkirim = Logbook::query()
            ->whereIn('user_id', $userIds)
            ->whereIn('tanggal', $tanggal)
            ->where('jenis', Logbook::HARIAN)
            ->get(['user_id', 'tanggal'])
            ->mapWithKeys(fn (Logbook $logbook) => [$logbook->user_id.'|'.$logbook->tanggal->toDateString() => true])
            ->all();
        $shiftHarianTersimpan = Logbook::query()
            ->with('shift')
            ->whereIn('user_id', $userIds)
            ->whereIn('tanggal', $tanggal)
            ->where('jenis', Logbook::HARIAN)
            ->get()
            ->filter(fn (Logbook $logbook) => ! $logbook->is_cuti && ! $logbook->is_izin_sakit && $logbook->shift?->is_kerja)
            ->mapWithKeys(fn (Logbook $logbook) => [$logbook->user_id.'|'.$logbook->tanggal->toDateString() => $logbook->shift])
            ->all();

        $jadwalPerUser = [];
        $aksiReset = [];
        $shiftPerTap = [];
        $masukUtama = [];
        foreach ($logs->filter(fn (FingerprintLog $log) => $log->user !== null)->groupBy(fn (FingerprintLog $log) => $log->user->id) as $userId => $tapPegawai) {
            $user = $tapPegawai->first()->user;
            $jadwalPerUser[$userId] = WorkSchedule::jadwalKerja($user);
            foreach (WorkSchedule::kelompokkanTapPerHari($tapPegawai, $user) as $tanggalHarian => $tapHarian) {
                $shiftTersimpan = $shiftHarianTersimpan[$userId.'|'.$tanggalHarian] ?? null;
                $pemetaan = WorkSchedule::petakanCheckInCheckOut($user, $tapHarian, $shiftTersimpan, $jadwalPerUser[$userId]);
                $masukUtamaId = $pemetaan['masuk']?->id;
                $tapAbsensi = $tapHarian->filter(fn (FingerprintLog $tap) => in_array((int) $tap->punch_state, [0, 1], true));
                $dataReset = [
                    'user_id' => $userId,
                    'tanggal' => $tanggalHarian,
                    'nama' => $user->name,
                    'check_in' => $pemetaan['masuk']?->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i:s'),
                    'check_out' => $pemetaan['pulang']?->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i:s'),
                ];
                foreach ($tapAbsensi as $tap) {
                    $aksiReset[$tap->id] = $dataReset;
                    $shiftPerTap[$tap->id] = $pemetaan['shift'];
                    $masukUtama[$tap->id] = $tap->id === $masukUtamaId;
                }
            }
        }

        return $logs->map(function (FingerprintLog $log) use ($aksesTerbuka, $logbookTerkirim, $shiftPerTap, $aksiReset, $masukUtama) {
            return $this->baris(
                $log,
                $aksesTerbuka,
                $logbookTerkirim,
                $shiftPerTap[$log->id] ?? null,
                $aksiReset[$log->id] ?? null,
                $masukUtama[$log->id] ?? false,
            );
        })->all();
    }

    private function baris(FingerprintLog $log, array $aksesTerbuka = [], array $logbookTerkirim = [], ?Shift $shiftTap = null, ?array $aksiReset = null, bool $masukUtama = false): array
    {
        $waktu = $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
        $disimpanPada = $log->created_at?->copy()->setTimezone(FingerprintLog::TZ_TAMPIL) ?? $waktu;
        $user = $log->user;
        $absensi = $log->labelAbsensi();
        $isMasuk = (int) $log->punch_state === 0;
        // Hanya tap Masuk pertama pada hari kerja itu yang dihitung sebagai check-in. Tap Masuk
        // berikutnya (mis. pegawai lupa menekan Pulang) tidak boleh terlambat atau mengunci logbook.
        $isCheckIn = $isMasuk && $masukUtama;
        $masukGanda = $isMasuk && ! $masukUtama && $user !== null && $aksiReset !== null;
        $shift = $isCheckIn ? $shiftTap : null;
        $menitTerlambat = $isCheckIn ? WorkSchedule::menitTerlambat($waktu, $shift) : 0;
        $tingkatTerlambat = WorkSchedule::tingkatTerlambat($menitTerlambat);
        $tanggal = $waktu->toDateString();
        $waktuDiubahHC = $log->created_at && $log->updated_at && $log->updated_at->gt($log->created_at);
        $keyPegawaiTanggal = $user?->id.'|'.$tanggal;
        $logbookSudahDikirim = isset($logbookTerkirim[$keyPegawaiTanggal]);
        $aksesDibuka = $user && isset($aksesTerbuka[$keyPegawaiTanggal]) && ! $logbookSudahDikirim;
        $logbookTerkunci = $isCheckIn && ! $logbookSudahDikirim && $tingkatTerlambat >= (int) config('tardiness.tingkat_kunci_logbook_min', 3) && ! $aksesDibuka;

        return [
            'id'             => $log->id,
            'waktu'          => $waktu->format('H:i:s'),
            'waktu_dikoreksi' => (bool) $waktuDiubahHC,
            'tanggal'        => $waktu->format('d/m/Y'),
            'baru_sampai'    => $disimpanPada->copy()->addSeconds(30)->timestamp,
            'fingerprint_id' => $log->fingerprint_id,
            'nama'           => $user?->name,
            'unit'           => $user?->employee_unit,
            'verifikasi'     => $log->labelVerifikasi(),
            'absensi'        => $absensi,
            'user_id'        => $user?->id,
            'tanggal_iso'    => $tanggal,
            'tingkat_terlambat' => $tingkatTerlambat,
            'menit_terlambat' => $menitTerlambat,
            'logbook_terkunci' => $logbookTerkunci,
            'akses_logbook_dibuka' => (bool) ($isCheckIn && $aksesDibuka),
            'reset_absensi' => $aksiReset,
            'masuk_ganda' => $masukGanda,
            'dapat_toggle' => $user !== null && in_array((int) $log->punch_state, [0, 1], true),
            'logbook_status' => ! $isCheckIn ? '—' : ($logbookSudahDikirim
                ? 'Sudah dikirim'
                : ($logbookTerkunci
                    ? 'Terkunci · Tingkat '.$tingkatTerlambat
                    : ($aksesDibuka ? 'Akses dibuka' : '—'))),
        ];
    }

    /**
     * Bridge dianggap online kalau sinyal terakhirnya belum lewat 45 detik
     * (bridge mengirim sinyal tiap ~15 detik).
     */
    private function status(): array
    {
        $terakhir = Cache::get('fingerprint.bridge_last_seen');
        $detik = $terakhir ? max(0, now()->timestamp - (int) $terakhir) : null;

        return [
            'online' => $detik !== null && $detik <= 45,
            'detik'  => $detik,
        ];
    }

    /**
     * Jumlah tap dan jumlah pegawai unik hari ini (batas hari mengikuti WIB, bukan UTC).
     */
    private function ringkasanHariIni(): array
    {
        $mulai   = now(FingerprintLog::TZ_TAMPIL)->startOfDay()->utc();
        $selesai = $mulai->copy()->addDay();

        $query = FingerprintLog::where('punched_at', '>=', $mulai)
            ->where('punched_at', '<', $selesai);

        return [
            'total' => (clone $query)->count(),
            'unik'  => (clone $query)->distinct()->count('fingerprint_id'),
        ];
    }
}
