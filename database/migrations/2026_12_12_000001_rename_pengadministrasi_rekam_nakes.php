<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('employee_instalasi', 'Pengadministrasi Rekam Nakes')
            ->update(['employee_instalasi' => 'Rekam Medis']);

        DB::table('users')
            ->where('employee_jabatan', 'Pengadministrasi Rekam Nakes')
            ->update(['employee_jabatan' => 'Rekam Medis']);
    }

    public function down(): void
    {
        DB::table('users')
            ->whereIn('fingerprint_id', [23, 24, 25, 26])
            ->where('employee_instalasi', 'Rekam Medis')
            ->update(['employee_instalasi' => 'Pengadministrasi Rekam Nakes']);

        DB::table('users')
            ->whereIn('fingerprint_id', [23, 24, 25, 26])
            ->where('employee_jabatan', 'Rekam Medis')
            ->update(['employee_jabatan' => 'Pengadministrasi Rekam Nakes']);
    }
};
