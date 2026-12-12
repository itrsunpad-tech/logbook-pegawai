<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('employee_jabatan', 'Koordinator Diktiklat')
            ->update(['employee_jabatan' => 'Koordinator Diklitlat']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('employee_jabatan', 'Koordinator Diklitlat')
            ->update(['employee_jabatan' => 'Koordinator Diktiklat']);
    }
};
