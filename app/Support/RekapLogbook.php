<?php

namespace App\Support;

use App\Models\FingerprintLog;
use App\Models\Logbook;
use App\Models\User;
use Carbon\Carbon;

/**
 * Hitungan rekap logbook + absensi sidik jari satu pegawai.
 * Tanpa $mulai/$akhir = seluruh data; dengan keduanya = hanya rentang tanggal tersebut (Y-m-d).
 */
class RekapLogbook
{
    public static function hitung(User $user, ?string $mulai = null, ?string $akhir = null): array
    {
        $periode = $mulai !== null && $akhir !== null;
        $zona = FingerprintLog::TZ_TAMPIL;
        $hariIni = now($zona)->toDateString();
        $bulanInsentif = (int) config('tardiness.periode_insentif_bulan', 3);
        // Akumulasi insentif 3 bulan dihitung mundur dari akhir periode (maksimal hari ini).
        $refAkhir = $periode ? min($akhir, $hariIni) : $hariIni;
        $awalInsentif = Carbon::parse($refAkhir, $zona)->subMonths($bulanInsentif - 1)->startOfMonth()->toDateString();
        $awalData = $periode ? min($mulai, $awalInsentif) : null;
        $dalamPeriode = static fn (string $tanggal) => ! $periode || ($tanggal >= $mulai && $tanggal <= $akhir);

        // Logbook dimuat sampai awal jendela insentif agar pemetaan shift tap konsisten; ringkasan hanya memakai isi periode.
        $semuaLogbook = Logbook::query()
            ->where('user_id', $user->id)
            ->when($periode, fn ($query) => $query->whereDate('tanggal', '>=', $awalData)->whereDate('tanggal', '<=', $akhir))
            ->with('shift')->orderBy('tanggal')->orderBy('id')->get();
        $logbooks = $semuaLogbook->filter(fn (Logbook $item) => $dalamPeriode($item->tanggal->toDateString()))->values();
        // Monitoring menghitung semua entri harian, termasuk Dinas Luar, Izin/Sakit,
        // dan Cuti. Gunakan cakupan yang sama untuk jumlah dan status approved.
        $logbookHarian = $logbooks->where('jenis', Logbook::HARIAN);
        $logbookHarianApproved = $logbookHarian->where('status', Logbook::STATUS_DISETUJUI);

        // Entri khusus tidak dipakai untuk menentukan shift/tap absensi.
        $adalahHariKerja = fn (Logbook $item) => $item->jenis === Logbook::HARIAN && !$item->is_cuti && !$item->is_izin_sakit;
        $hariKerjaSemuaPeriode = $semuaLogbook->filter($adalahHariKerja);
        $approvedDates = $logbookHarianApproved->map(fn (Logbook $item) => $item->tanggal->toDateString())->unique()->flip();
        $shiftHarianPerTanggal = $hariKerjaSemuaPeriode->keyBy(fn (Logbook $item) => $item->tanggal->toDateString());
        $jadwalKerjaPegawai = WorkSchedule::jadwalKerja($user);

        $absensiPerHari = collect();
        if ($user->fingerprint_id) {
            $absensiPerHari = FingerprintLog::query()
                ->where('fingerprint_id', $user->fingerprint_id)
                ->whereIn('punch_state', [0, 1])
                // Buffer sehari di kedua sisi supaya pasangan tap lintas tengah malam tetap terbaca.
                ->when($periode, fn ($query) => $query
                    ->where('punched_at', '>=', Carbon::parse($awalData, $zona)->subDay()->startOfDay()->utc())
                    ->where('punched_at', '<', Carbon::parse($akhir, $zona)->addDays(2)->startOfDay()->utc()))
                ->orderBy('punched_at')
                ->get();
            $absensiPerHari = WorkSchedule::kelompokkanTapPerHari($absensiPerHari)
                ->map(function ($logs, $tanggal) use ($user, $shiftHarianPerTanggal, $jadwalKerjaPegawai, $zona) {
                    $pemetaanTap = WorkSchedule::petakanCheckInCheckOut(
                        $user,
                        $logs,
                        $shiftHarianPerTanggal->get($tanggal)?->shift,
                        $jadwalKerjaPegawai
                    );
                    $masuk = $pemetaanTap['masuk'];
                    $pulang = $pemetaanTap['pulang'];
                    $waktuMasuk = $masuk?->punched_at;
                    $waktuPulang = $pulang?->punched_at;
                    $shiftTap = $pemetaanTap['shift'];
                    $menitTerlambat = WorkSchedule::menitTerlambat($waktuMasuk, $shiftTap);
                    $durasi = WorkSchedule::durasiDariTap(
                        $user,
                        $logs,
                        $shiftHarianPerTanggal->get($tanggal)?->shift,
                        $jadwalKerjaPegawai
                    );

                    return [
                        'tanggal' => $tanggal,
                        'jenis_jam_kerja' => WorkSchedule::jenis($user) ?? 'Belum diatur',
                        'jenis_absensi' => $logs->map(fn ($tap) => $tap->labelVerifikasi())->unique()->implode(', '),
                        'jadwal' => $shiftTap?->nama ?? 'Tidak diketahui',
                        'jam_masuk' => $shiftTap?->jam_mulai ? Carbon::parse($shiftTap->jam_mulai)->format('H:i') : '—',
                        'jam_pulang' => $shiftTap?->jam_selesai ? Carbon::parse($shiftTap->jam_selesai)->format('H:i') : '—',
                        'waktu_masuk' => $waktuMasuk?->copy()->setTimezone($zona)->format('H:i'),
                        'waktu_pulang' => $waktuPulang?->copy()->setTimezone($zona)->format('H:i'),
                        'durasi_kehadiran_menit' => $waktuMasuk && $waktuPulang
                            ? (int) $waktuMasuk->diffInMinutes($waktuPulang)
                            : null,
                        'menit' => $durasi,
                        'menit_terlambat' => $menitTerlambat,
                        'tingkat_terlambat' => WorkSchedule::tingkatTerlambat($menitTerlambat),
                    ];
                });
        }

        $absensiInsentif = $absensiPerHari; // jendela 3 bulan, tidak dibatasi periode
        $absensiPerHari = $absensiPerHari->filter(fn (array $hari) => $dalamPeriode($hari['tanggal']));

        $jamKerjaMenit = (int) $absensiPerHari->sum('menit');
        $jamKerjaApprovedMenit = (int) $absensiPerHari
            ->filter(fn (array $hari) => $approvedDates->has($hari['tanggal']))
            ->sum('menit');
        $dataTerlambat = $absensiPerHari->filter(fn (array $hari) => $hari['tingkat_terlambat'] !== null);
        $totalTerlambat = $dataTerlambat->count();
        $tingkat1 = $dataTerlambat->where('tingkat_terlambat', 1);
        $tingkat2 = $dataTerlambat->where('tingkat_terlambat', 2);
        $tingkat3 = $dataTerlambat->where('tingkat_terlambat', 3);
        $detailTerlambat = static fn ($hari) => $hari->map(fn (array $item) => [
            'tanggal' => Carbon::parse($item['tanggal'], $zona)->format('d/m/Y'),
            'waktu' => $item['waktu_masuk'],
            'menit' => $item['menit_terlambat'],
        ])->values()->all();
        $menitInsentifTigaBulan = (int) $absensiInsentif
            ->filter(fn (array $hari) => $hari['tingkat_terlambat'] === 1
                && $hari['tanggal'] >= $awalInsentif && $hari['tanggal'] <= $refAkhir)
            ->sum('menit_terlambat');
        $ringkasanKeterlambatan = [
            'total_menit' => (int) $dataTerlambat->sum('menit_terlambat'),
            'tingkat1_hari' => $tingkat1->count(),
            'tingkat1_menit' => (int) $tingkat1->sum('menit_terlambat'),
            'tingkat1_detail' => $detailTerlambat($tingkat1),
            'tingkat2_hari' => $tingkat2->count(),
            'tingkat2_menit' => (int) $tingkat2->sum('menit_terlambat'),
            'tingkat2_detail' => $detailTerlambat($tingkat2),
            'potongan_uang_makan' => $tingkat2->count() * (int) config('tardiness.potongan_uang_makan_tingkat_2_per_hari', 20000),
            'tingkat3_hari' => $tingkat3->count(),
            'tingkat3_menit' => (int) $tingkat3->sum('menit_terlambat'),
            'tingkat3_detail' => $detailTerlambat($tingkat3),
            'insentif_menit_3_bulan' => $menitInsentifTigaBulan,
            'insentif_persen_3_bulan' => $menitInsentifTigaBulan * (int) config('tardiness.insentif_persen_per_menit', 1),
        ];
        foreach (['total', 'tingkat1', 'tingkat2', 'tingkat3'] as $durasiKey) {
            $ringkasanKeterlambatan[$durasiKey . '_durasi'] = self::formatDurasi($ringkasanKeterlambatan[$durasiKey . '_menit']);
        }

        $lembur = $logbooks->where('jenis', Logbook::LEMBUR);
        $lemburApproved = $lembur->where('status', Logbook::STATUS_DISETUJUI);
        $oncall = $logbooks->where('jenis', Logbook::ONCALL);
        $oncallApproved = $oncall->where('status', Logbook::STATUS_DISETUJUI);
        $durasi = fn ($items) => (int) $items->sum(function (Logbook $item) {
            if (!$item->jam_mulai || !$item->jam_selesai) return 0;
            $mulaiJam = Carbon::parse($item->jam_mulai);
            $selesaiJam = Carbon::parse($item->jam_selesai);

            return $selesaiJam->gt($mulaiJam) ? (int) $mulaiJam->diffInMinutes($selesaiJam) : 0;
        });

        $ringkasan = [
            ['nama' => 'Logbook Harian', 'diisi' => $logbookHarian->pluck('tanggal')->unique()->count(), 'approved' => $logbookHarianApproved->pluck('tanggal')->unique()->count(), 'menit' => $jamKerjaMenit, 'approved_menit' => $jamKerjaApprovedMenit, 'satuan' => 'hari'],
            ['nama' => 'Lembur', 'diisi' => $lembur->count(), 'approved' => $lemburApproved->count(), 'menit' => $durasi($lembur), 'approved_menit' => $durasi($lemburApproved), 'satuan' => 'hari'],
            ['nama' => 'On Call', 'diisi' => $oncall->count(), 'approved' => $oncallApproved->count(), 'menit' => $durasi($oncall), 'approved_menit' => $durasi($oncallApproved), 'satuan' => 'kali'],
        ];

        return compact('ringkasan', 'totalTerlambat', 'ringkasanKeterlambatan', 'absensiPerHari');
    }

    public static function formatDurasi(int $menit): string
    {
        return intdiv($menit, 60) . ' jam ' . str_pad((string) ($menit % 60), 2, '0', STR_PAD_LEFT) . ' menit';
    }
}
