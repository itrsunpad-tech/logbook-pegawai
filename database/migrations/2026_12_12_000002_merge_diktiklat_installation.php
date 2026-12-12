<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Satukan pegawai pada ejaan instalasi lama ke instalasi baku.
        DB::table('users')
            ->where('employee_instalasi', 'Diktiklat')
            ->update(['employee_instalasi' => 'Diklitlat']);
    }

    public function down(): void
    {
        // Batasi rollback pada pegawai yang sebelumnya tercatat di instalasi Diktiklat.
        DB::table('users')
            ->whereIn('fingerprint_id', [296, 297])
            ->where('employee_instalasi', 'Diklitlat')
            ->update(['employee_instalasi' => 'Diktiklat']);
    }
};
