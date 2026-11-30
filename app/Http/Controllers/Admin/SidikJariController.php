<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FingerprintLog;
use App\Models\FingerprintAttendanceOverride;
use App\Models\Logbook;
use App\Models\LogbookAccessOverride;
use App\Models\User;
use App\Support\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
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

        if (! $shift || ! $tingkatTerlambat || $tingkatTerlambat < 2) {
            return back()->with('error', 'Akses hanya dapat dibuka untuk keterlambatan Tingkat 2 atau 3.');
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

    /** Simpan koreksi HC untuk waktu check-in/check-out tanpa mengubah tap asli mesin. */
    public function resetWaktu(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'check_in' => ['nullable', 'date_format:H:i'],
            'check_out' => ['nullable', 'date_format:H:i'],
        ]);

        $user = User::query()->findOrFail($data['user_id']);
        if (! $user->fingerprint_id) {
            return back()->with('error', 'Pegawai belum memiliki ID sidik jari yang terdaftar.');
        }

        $tanggal = Carbon::parse($data['tanggal'], FingerprintLog::TZ_TAMPIL);
        $checkInAt = filled($data['check_in'] ?? null)
            ? Carbon::createFromFormat('Y-m-d H:i', $tanggal->format('Y-m-d').' '.$data['check_in'], FingerprintLog::TZ_TAMPIL)->utc()
            : null;
        $checkOutAt = null;
        if (filled($data['check_out'] ?? null)) {
            $tanggalCheckout = $tanggal->copy();
            if ($checkInAt && $data['check_out'] < $data['check_in']) {
                $tanggalCheckout->addDay();
            }
            $checkOutAt = Carbon::createFromFormat('Y-m-d H:i', $tanggalCheckout->format('Y-m-d').' '.$data['check_out'], FingerprintLog::TZ_TAMPIL)->utc();
        }

        FingerprintAttendanceOverride::query()->updateOrCreate(
            ['user_id' => $user->id, 'tanggal' => $tanggal->toDateString()],
            [
                'check_in_at' => $checkInAt,
                'check_out_at' => $checkOutAt,
                'reason' => 'Koreksi waktu absensi oleh HC.',
                'updated_by' => $request->user()->id,
            ],
        );

        return back()->with('success', "Koreksi waktu absensi {$user->name} untuk {$tanggal->format('d/m/Y')} berhasil disimpan.");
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
        $koreksiAbsensi = FingerprintAttendanceOverride::query()
            ->whereIn('user_id', $userIds)
            ->whereIn('tanggal', $tanggal)
            ->get()
            ->mapWithKeys(fn (FingerprintAttendanceOverride $koreksi) => [$koreksi->user_id.'|'.$koreksi->tanggal->toDateString() => $koreksi])
            ->all();
        $logbookTerkirim = Logbook::query()
            ->whereIn('user_id', $userIds)
            ->whereIn('tanggal', $tanggal)
            ->where('jenis', Logbook::HARIAN)
            ->get(['user_id', 'tanggal'])
            ->mapWithKeys(fn (Logbook $logbook) => [$logbook->user_id.'|'.$logbook->tanggal->toDateString() => true])
            ->all();

        $jadwalPerUser = [];
        $absensiTerkoreksi = [];
        $aksiReset = [];
        foreach ($logs->filter(fn (FingerprintLog $log) => $log->user !== null)->groupBy(fn (FingerprintLog $log) => $log->user->id) as $userId => $tapPegawai) {
            $user = $tapPegawai->first()->user;
            $jadwalPerUser[$userId] = WorkSchedule::jadwalKerja($user);
            foreach (WorkSchedule::kelompokkanTapPerHari($tapPegawai) as $tanggalHarian => $tapHarian) {
                $pemetaan = WorkSchedule::petakanCheckInCheckOut($user, $tapHarian, null, $jadwalPerUser[$userId]);
                if ($pemetaan['masuk']) $absensiTerkoreksi[$pemetaan['masuk']->id] = 'Masuk';
                if ($pemetaan['pulang']) $absensiTerkoreksi[$pemetaan['pulang']->id] = 'Pulang';

                $tanggalKey = $userId.'|'.$tanggalHarian;
                $koreksi = $koreksiAbsensi[$tanggalKey] ?? null;
                $resetLog = $pemetaan['masuk'] ?? $tapHarian->first();
                if ($resetLog) {
                    $aksiReset[$resetLog->id] = [
                        'user_id' => $userId,
                        'tanggal' => $tanggalHarian,
                        'nama' => $user->name,
                        'check_in' => $koreksi?->check_in_at?->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i')
                            ?? ($koreksi ? '' : $pemetaan['masuk']?->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i')),
                        'check_out' => $koreksi?->check_out_at?->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i')
                            ?? ($koreksi ? '' : $pemetaan['pulang']?->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i')),
                        'sudah_dikoreksi' => (bool) $koreksi,
                    ];
                }
            }
        }

        return $logs->map(function (FingerprintLog $log) use ($aksesTerbuka, $logbookTerkirim, &$jadwalPerUser, $absensiTerkoreksi, $aksiReset) {
            $userId = $log->user?->id;
            if ($userId && ! array_key_exists($userId, $jadwalPerUser)) {
                $jadwalPerUser[$userId] = WorkSchedule::jadwalKerja($log->user);
            }

            return $this->baris(
                $log,
                $aksesTerbuka,
                $logbookTerkirim,
                $jadwalPerUser[$userId] ?? null,
                $absensiTerkoreksi[$log->id] ?? null,
                $aksiReset[$log->id] ?? null,
            );
        })->all();
    }

    private function baris(FingerprintLog $log, array $aksesTerbuka = [], array $logbookTerkirim = [], ?Collection $jadwalPegawai = null, ?string $absensiTerkoreksi = null, ?array $aksiReset = null): array
    {
        $waktu = $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
        $disimpanPada = $log->created_at?->copy()->setTimezone(FingerprintLog::TZ_TAMPIL) ?? $waktu;
        $user = $log->user;
        $absensi = $absensiTerkoreksi ?? $log->labelAbsensi();
        $isCheckIn = $absensi === 'Masuk';
        $shift = $isCheckIn && $user ? WorkSchedule::cocokkanDariTap($user, $waktu, $jadwalPegawai) : null;
        $menitTerlambat = $isCheckIn ? WorkSchedule::menitTerlambat($waktu, $shift) : 0;
        $tingkatTerlambat = WorkSchedule::tingkatTerlambat($menitTerlambat);
        $tanggal = $waktu->toDateString();
        if ($isCheckIn && ($aksiReset['sudah_dikoreksi'] ?? false)) {
            $waktuKoreksi = filled($aksiReset['check_in'] ?? null)
                ? Carbon::createFromFormat('Y-m-d H:i', $tanggal.' '.$aksiReset['check_in'], FingerprintLog::TZ_TAMPIL)
                : null;
            $menitTerlambat = WorkSchedule::menitTerlambat($waktuKoreksi, $shift);
            $tingkatTerlambat = WorkSchedule::tingkatTerlambat($menitTerlambat);
        }
        $keyPegawaiTanggal = $user?->id.'|'.$tanggal;
        $logbookSudahDikirim = isset($logbookTerkirim[$keyPegawaiTanggal]);
        $aksesDibuka = $user && isset($aksesTerbuka[$keyPegawaiTanggal]) && ! $logbookSudahDikirim;
        $logbookTerkunci = $isCheckIn && ! $logbookSudahDikirim && $tingkatTerlambat >= 2 && ! $aksesDibuka;

        return [
            'id'             => $log->id,
            'waktu'          => $waktu->format('H:i:s'),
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
