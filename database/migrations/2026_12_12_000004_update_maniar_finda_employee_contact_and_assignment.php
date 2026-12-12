<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const FINGERPRINT_ID = '333';

    private const NAME = 'Maniar Finda Kurnianingr';

    private const EMAIL = 'fi.finda2109@gmail.com';

    public function up(): void
    {
        $pegawai = DB::table('users')
            ->where('fingerprint_id', self::FINGERPRINT_ID)
            ->where('name', self::NAME)
            ->first();

        if (! $pegawai) {
            throw new \RuntimeException('Pegawai Maniar Finda Kurnianingr dengan ID mesin 333 tidak ditemukan.');
        }

        $emailDipakai = DB::table('users')
            ->where('email', self::EMAIL)
            ->where('id', '!=', $pegawai->id)
            ->exists();

        if ($emailDipakai) {
            throw new \RuntimeException('Email fi.finda2109@gmail.com sudah digunakan pegawai lain.');
        }

        DB::table('users')->where('id', $pegawai->id)->update([
            'email' => self::EMAIL,
            'employee_unit' => 'Human Capital',
            'employee_instalasi' => 'Diklitlat',
            'employee_jabatan' => 'Staff Diklitlat',
            'updated_at' => now(),
        ]);

        $profil = DB::table('employee_profiles')->where('user_id', $pegawai->id);
        if ($profil->exists()) {
            $profil->update(['phone' => '082147782780', 'updated_at' => now()]);
        } else {
            DB::table('employee_profiles')->insert([
                'user_id' => $pegawai->id,
                'phone' => '082147782780',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $pegawai = DB::table('users')
            ->where('fingerprint_id', self::FINGERPRINT_ID)
            ->where('name', self::NAME)
            ->first();

        if (! $pegawai) {
            return;
        }

        DB::table('users')->where('id', $pegawai->id)->update([
            'email' => null,
            'employee_unit' => null,
            'employee_instalasi' => null,
            'employee_jabatan' => null,
            'updated_at' => now(),
        ]);

        DB::table('employee_profiles')->where('user_id', $pegawai->id)->update([
            'phone' => null,
            'updated_at' => now(),
        ]);
    }
};
