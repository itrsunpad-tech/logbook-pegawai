<?php

namespace App\Support;

use App\Models\Shift;
use App\Models\User;
use App\Models\FingerprintLog;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class WorkSchedule
{
    /**
     * Pasangkan checkout mesin yang terjadi dini hari ke check-in sebelumnya.
     */
    public static function kelompokkanTapPerHari(Collection $logs, ?User $user = null): Collection
    {
        $perHari = $logs
            ->sortBy(fn ($log) => $log->punched_at->timestamp)
            ->groupBy(fn ($log) => $log->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->toDateString());
        $jadwalPegawai = $user ? self::jadwalKerja($user) : collect();

        foreach ($perHari as $tanggal => $tapHariIni) {
            $tanggalSebelumnya = Carbon::parse($tanggal, FingerprintLog::TZ_TAMPIL)->subDay()->toDateString();
            $tapHariSebelumnya = $perHari->get($tanggalSebelumnya);

            if (! $tapHariSebelumnya) {
                continue;
            }

            $tapAttendanceSebelumnya = $tapHariSebelumnya->filter(fn ($log) => in_array((int) $log->punch_state, [0, 1], true));

            if ($tapAttendanceSebelumnya->isEmpty()) {
                continue;
            }

            $pemetaanSebelumnya = $user ? self::petakanCheckInCheckOut($user, $tapAttendanceSebelumnya, null, $jadwalPegawai) : null;
            $jadwalSebelumnya = $pemetaanSebelumnya['shift'] ?? null;
            $jadwalLintasHari = $jadwalSebelumnya?->jam_mulai && $jadwalSebelumnya?->jam_selesai
                && self::menit($jadwalSebelumnya->jam_selesai) <= self::menit($jadwalSebelumnya->jam_mulai);

            $mulaiShift = $jadwalLintasHari ? self::menit($jadwalSebelumnya->jam_mulai) : null;
            $selesaiShift = $jadwalLintasHari ? self::menit($jadwalSebelumnya->jam_selesai) + 1440 : null;
            $batasCheckout = $selesaiShift === null ? null : $selesaiShift + (int) config('work_schedules.toleransi_menit', 60);
            $tapSebelumnyaTerakhir = $tapAttendanceSebelumnya->last();

            foreach ($tapHariIni->filter(fn ($log) =>
                (int) $log->punch_state === 1
            ) as $tapDiniHari) {
                $tapAttendanceHariIniLebihDulu = $tapHariIni->contains(fn ($log) =>
                    in_array((int) $log->punch_state, [0, 1], true) && $log->punched_at->lt($tapDiniHari->punched_at)
                );

                if ($tapAttendanceHariIniLebihDulu) {
                    continue;
                }

                $waktuLokal = $tapDiniHari->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
                $menitTap = 1440 + ($waktuLokal->hour * 60) + $waktuLokal->minute;
                $jarakDetik = $tapSebelumnyaTerakhir->punched_at->diffInSeconds($tapDiniHari->punched_at, false);
                $checkoutDiniHari = $waktuLokal->hour < 5
                    && $jarakDetik >= 0
                    && $jarakDetik <= 24 * 60 * 60;
                $checkoutSetelahSubuh = $jadwalLintasHari
                    && ($pemetaanSebelumnya['masuk'] ?? null)
                    && $menitTap >= $mulaiShift
                    && $menitTap <= $batasCheckout;

                if (! $checkoutDiniHari && ! $checkoutSetelahSubuh) {
                    continue;
                }

                $tapHariSebelumnya->push($tapDiniHari);
                $keyTapDiniHari = $tapHariIni->search(fn ($log) => $log->is($tapDiniHari));
                if ($keyTapDiniHari !== false) {
                    $tapHariIni->forget($keyTapDiniHari);
                }
                break;
            }

            if ($tapHariIni->isEmpty()) {
                $perHari->forget($tanggal);
            }
        }

        return $perHari->map(fn (Collection $tap) => $tap->sortBy(fn ($log) => $log->punched_at->timestamp)->values());
    }

    /** Petakan check-in/check-out persis menurut punch_state dari mesin. */
    public static function petakanCheckInCheckOut(?User $user, Collection $logs, ?Shift $shiftTersimpan = null, ?Collection $jadwalPegawai = null): array
    {
        $taps = $logs
            ->filter(fn ($log) => in_array((int) $log->punch_state, [0, 1], true))
            ->sortBy(fn ($log) => $log->punched_at->timestamp)
            ->values();

        if ($taps->isEmpty()) {
            return ['masuk' => null, 'pulang' => null, 'shift' => null];
        }

        // Jam tap menentukan jadwal kerja, tetapi tidak pernah mengubah
        // status Masuk/Pulang yang dicatat mesin.
        $tapMasuk = $taps->first(fn ($tap) => (int) $tap->punch_state === 0);
        $tapPulang = $taps->filter(fn ($tap) => (int) $tap->punch_state === 1)->last();
        $shift = $tapMasuk
            ? (self::shiftUntukWaktuTap($user, $tapMasuk->punched_at, $shiftTersimpan, $jadwalPegawai)
                ?? self::jadwalDariTap($user, $taps, $shiftTersimpan, $jadwalPegawai))
            : self::jadwalDariTap($user, $taps, $shiftTersimpan, $jadwalPegawai);

        return [
            'masuk' => $tapMasuk,
            'pulang' => $tapPulang,
            'shift' => $shift,
        ];
    }

    /** Pilih jadwal yang benar-benar mencakup waktu tap dari jadwal unit pegawai. */
    private static function shiftUntukWaktuTap(?User $user, Carbon $waktuTap, ?Shift $shiftTersimpan = null, ?Collection $jadwalPegawai = null): ?Shift
    {
        $jadwal = ($jadwalPegawai ?? self::jadwalKerja($user))
            ->filter(fn (Shift $shift) => $shift->jam_mulai && $shift->jam_selesai);
        if ($shiftTersimpan?->is_kerja && $shiftTersimpan->jam_mulai && $shiftTersimpan->jam_selesai) {
            return $shiftTersimpan;
        }

        $waktu = $waktuTap->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
        // Gunakan satu aturan pemilihan untuk semua jadwal yang sudah dipetakan
        // ke pegawai. Jika tap berada di akhir shift sebelumnya sekaligus masuk
        // toleransi shift berikutnya, pilih jadwal dengan jam mulai terdekat.
        return self::cocokkanDariTap($user, $waktu, $jadwal);
    }

    /** Jenis jam kerja efektif: pilihan HC, lalu default pegawai, unit, dan instalasi. */
    public static function jenis(?User $user): ?string
    {
        // Pilihan eksplisit HC selalu menjadi acuan, termasuk ketika jenis/unit sebelumnya punya default.
        $jenis = trim((string) $user?->work_hour_type);

        if (array_key_exists($jenis, config('work_schedules.jenis_jam_kerja', []))) {
            return $jenis;
        }

        $nama = trim((string) $user?->name);
        $jenisDariPegawai = config('work_schedules.pegawai_jam_kerja', [])[$nama] ?? null;

        if ($jenisDariPegawai && array_key_exists($jenisDariPegawai, config('work_schedules.jenis_jam_kerja', []))) {
            return $jenisDariPegawai;
        }

        $unit = trim((string) $user?->employee_unit);
        $jenisDariUnit = config('work_schedules.unit_jam_kerja', [])[$unit] ?? null;

        if ($jenisDariUnit && array_key_exists($jenisDariUnit, config('work_schedules.jenis_jam_kerja', []))) {
            return $jenisDariUnit;
        }

        $instalasi = trim((string) $user?->employee_instalasi);
        $jenisDariInstalasi = config('work_schedules.instalasi_jam_kerja', [])[$instalasi] ?? null;

        return $jenisDariInstalasi && array_key_exists($jenisDariInstalasi, config('work_schedules.jenis_jam_kerja', []))
            ? $jenisDariInstalasi
            : null;
    }

    /**
     * Jadwal pegawai, dikelompokkan untuk tampilan dropdown.
     * 'Office Hour' => oh, 'Middle' => middle, jenis shift lainnya => shift.
     */
    public static function groups(?User $user): array
    {
        $jenis = self::jenis($user);

        if ($jenis === null) {
            return ['oh' => [], 'shift' => [], 'middle' => []];
        }

        $jadwal = config('work_schedules.jenis_jam_kerja', [])[$jenis];

        return match ($jenis) {
            'Office Hour', 'Office Hour (Radiologi)' => ['oh' => $jadwal, 'shift' => [], 'middle' => []],
            'Middle' => ['oh' => [], 'shift' => [], 'middle' => $jadwal],
            default => ['oh' => [], 'shift' => $jadwal, 'middle' => []],
        };
    }

    /** Semua pilihan yang boleh digunakan: jadwal kerja, lalu status umum. Kosong jika Jenis Jam Kerja belum diatur. */
    public static function shiftNames(?User $user): array
    {
        if (self::jenis($user) === null) {
            return [];
        }

        $groups = self::groups($user);

        return array_values(array_unique(array_merge(
            $groups['oh'],
            $groups['shift'],
            $groups['middle'],
            config('work_schedules.common', [])
        )));
    }

    /** Satu jadwal kerja otomatis dipilih jika hanya ada satu opsi (Office Hour atau Middle). */
    public static function defaultShiftName(?User $user): ?string
    {
        $groups = self::groups($user);
        $jadwalKerja = array_merge($groups['oh'], $groups['shift'], $groups['middle']);

        return count($jadwalKerja) === 1 ? $jadwalKerja[0] : null;
    }

    /** Jadwal berjam tetap pegawai untuk pemetaan tap dan perhitungan keterlambatan. */
    public static function jadwalKerja(?User $user): Collection
    {
        $groups = self::groups($user);
        $nama = array_values(array_unique(array_merge($groups['oh'], $groups['shift'], $groups['middle'])));

        if ($nama === []) {
            return collect();
        }

        return Shift::query()
            ->whereIn('nama', $nama)
            ->where('is_kerja', true)
            ->get()
            ->sortBy(fn (Shift $shift) => array_search($shift->nama, $nama, true))
            ->values();
    }

    /**
     * Apakah jadwal pegawai ini diisi otomatis dari fingerprint?
     * Syarat: punya ID mesin, dan semua jadwal kerjanya sudah punya jam mulai dan selesai.
     * Pegawai Middle atau yang jadwalnya belum punya jam memilih jadwal manual lewat dropdown.
     */
    public static function autoFingerprint(?User $user): bool
    {
        if (! $user || ! $user->fingerprint_id) {
            return false;
        }

        // Middle tetap dipilih manual pada form, tetapi jadwalnya tetap dipakai
        // oleh perhitungan keterlambatan dari tap fingerprint.
        if (self::groups($user)['middle'] !== []) {
            return false;
        }

        $jadwal = self::jadwalKerja($user);

        return $jadwal->isNotEmpty()
            && $jadwal->every(fn (Shift $shift) => $shift->jam_mulai && $shift->jam_selesai);
    }

    /**
     * Cocokkan jam tap masuk dengan rentang jam shift pegawai.
     * Tap dianggap masuk sebuah shift jika jatuh dalam [jam mulai - toleransi, jam selesai).
     * Jika masuk ke beberapa shift, dipilih yang jam mulainya paling dekat;
     * jika tidak masuk ke shift mana pun, dipilih shift dengan jam mulai terdekat.
     */
    public static function cocokkanDariTap(?User $user, Carbon $waktuTap, ?Collection $jadwalPegawai = null): ?Shift
    {
        $jadwal = ($jadwalPegawai ?? self::jadwalKerja($user))
            ->filter(fn (Shift $shift) => $shift->jam_mulai && $shift->jam_selesai);

        if ($jadwal->isEmpty()) {
            return null;
        }

        $toleransi = (int) config('work_schedules.toleransi_menit', 60);
        $menitTap = $waktuTap->hour * 60 + $waktuTap->minute;

        $terdekatDalamRentang = null;
        $jarakDalamRentang = PHP_INT_MAX;
        $terdekat = null;
        $jarakTerdekat = PHP_INT_MAX;

        foreach ($jadwal as $shift) {
            $mulai = self::menit($shift->jam_mulai);
            $selesai = self::menit($shift->jam_selesai);

            if ($selesai <= $mulai) {
                $selesai += 1440; // shift malam melewati tengah malam
            }

            $jarak = abs($menitTap - $mulai);
            $jarak = min($jarak, 1440 - $jarak);

            $dalamRentang = ($menitTap >= $mulai - $toleransi && $menitTap < $selesai)
                || ($menitTap + 1440 >= $mulai - $toleransi && $menitTap + 1440 < $selesai);

            if ($dalamRentang && $jarak < $jarakDalamRentang) {
                $jarakDalamRentang = $jarak;
                $terdekatDalamRentang = $shift;
            }

            if ($jarak < $jarakTerdekat) {
                $jarakTerdekat = $jarak;
                $terdekat = $shift;
            }
        }

        return $terdekatDalamRentang ?? $terdekat;
    }

    /**
     * Durasi kerja terjadwal untuk hari yang memiliki minimal satu tap masuk/pulang.
     * Jika logbook harian menyimpan shift, shift itu menjadi sumber utama. Jika tidak,
     * jadwal dipilih dari jenis jam kerja pegawai dan waktu tap yang tersedia.
     */
    public static function durasiDariTap(?User $user, Collection $logs, ?Shift $shiftTersimpan = null, ?Collection $jadwalPegawai = null): int
    {
        $jadwalShift = self::petakanCheckInCheckOut($user, $logs, $shiftTersimpan, $jadwalPegawai)['shift'];

        if (! $jadwalShift) return 0;

        $mulai = self::menit($jadwalShift->jam_mulai);
        $selesai = self::menit($jadwalShift->jam_selesai);

        if ($selesai <= $mulai) {
            $selesai += 1440;
        }

        return $selesai - $mulai;
    }

    /** Tentukan shift yang relevan dari shift logbook atau waktu tap masuk/pulang. */
    public static function jadwalDariTap(?User $user, Collection $logs, ?Shift $shiftTersimpan = null, ?Collection $jadwalPegawai = null): ?Shift
    {
        $taps = $logs->filter(fn ($log) => in_array((int) $log->punch_state, [0, 1], true));
        if ($taps->isEmpty()) return null;

        $jadwal = ($jadwalPegawai ?? self::jadwalKerja($user))
            ->filter(fn (Shift $shift) => $shift->jam_mulai && $shift->jam_selesai);
        $jadwalShift = $shiftTersimpan && $shiftTersimpan->is_kerja && $shiftTersimpan->jam_mulai && $shiftTersimpan->jam_selesai
            ? $jadwal->firstWhere('id', $shiftTersimpan->id)
            : null;

        // A saved manual shift is the only available schedule if HC has not configured one.
        if (! $jadwalShift && $jadwal->isEmpty() && $shiftTersimpan && $shiftTersimpan->is_kerja && $shiftTersimpan->jam_mulai && $shiftTersimpan->jam_selesai) {
            return $shiftTersimpan;
        }
        if ($jadwalShift) return $jadwalShift;
        if ($jadwal->isEmpty()) return null;

        $masuk = $taps->first(fn ($log) => (int) $log->punch_state === 0);
        $pulang = $taps->filter(fn ($log) => (int) $log->punch_state === 1)->last();

        return $jadwal->sortBy(function (Shift $shift) use ($masuk, $pulang) {
            $mulai = self::menit($shift->jam_mulai);
            $selesai = self::menit($shift->jam_selesai);

            return ($masuk ? self::jarakJam(self::menit($masuk->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i')), $mulai) : 0)
                + ($pulang ? self::jarakJam(self::menit($pulang->punched_at->copy()->setTimezone(FingerprintLog::TZ_TAMPIL)->format('H:i')), $selesai) : 0);
        })->first();
    }

    /** Hitung menit terlambat dari jam mulai shift; detik tap diabaikan agar cocok dengan tampilan HH:mm. */
    public static function menitTerlambat(?Carbon $waktuMasuk, ?Shift $shift): int
    {
        if (! $waktuMasuk || ! $shift?->jam_mulai || ! $shift?->jam_selesai) return 0;

        $waktu = $waktuMasuk->copy()->setTimezone(FingerprintLog::TZ_TAMPIL);
        $mulai = self::menit($shift->jam_mulai) * 60;
        $selesai = self::menit($shift->jam_selesai) * 60;
        $aktual = ($waktu->hour * 60) + $waktu->minute;
        $mulaiMenit = intdiv($mulai, 60);
        $selesaiMenit = intdiv($selesai, 60);
        if ($selesaiMenit <= $mulaiMenit && $aktual < $selesaiMenit) $aktual += 1440;

        $selisihMenit = $aktual - $mulaiMenit;

        return max(0, $selisihMenit);
    }

    /** Tingkat keterlambatan menurut ambang yang diberikan HC. */
    public static function tingkatTerlambat(int $menit): ?int
    {
        $batasRingan = (int) config('tardiness.tingkat_1_maks_menit', 10);
        $batasSedang = (int) config('tardiness.tingkat_2_maks_menit', 30);

        return match (true) {
            $menit <= 0 => null,
            $menit <= $batasRingan => 1,
            $menit <= $batasSedang => 2,
            default => 3,
        };
    }

    private static function jarakJam(int $a, int $b): int
    {
        $jarak = abs($a - $b);

        return min($jarak, 1440 - $jarak);
    }

    /** Ubah 'HH:MM[:SS]' menjadi menit sejak 00:00. */
    private static function menit(string $jam): int
    {
        [$h, $m] = array_map('intval', explode(':', $jam));

        return $h * 60 + $m;
    }

    /** Label jadwal untuk tampilan dropdown tanpa mengubah nama yang tersimpan. */
    public static function label(?Shift $shift): string
    {
        if (! $shift) {
            return '';
        }

        if ($shift->nama === 'LIBUR') {
            return 'Libur';
        }

        if ($shift->nama === 'OH IT,Gizi') {
            return 'OH (IT,Gizi)';
        }

        if ($shift->nama === 'Pagi Gizi & Linen') {
            return 'Shift Pagi (Gizi & Linen)';
        }

        if ($shift->nama === 'OH Rajal Kemnaker') {
            return 'OH Rajal Kemnaker';
        }

        if (preg_match('/^OH\s+(.+)$/u', $shift->nama, $matches)) {
            $unit = preg_replace('/\s*,\s*/u', ', ', $matches[1]);

            return 'Office Hour (' . $unit . ')';
        }

        return $shift->nama;
    }

    /** kerja | libur | sakit | izin | null */
    public static function tipe(?Shift $shift): ?string
    {
        if (! $shift) {
            return null;
        }

        return $shift->is_kerja ? 'kerja' : mb_strtolower($shift->nama);
    }
}
