<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Fingerprint ID delapan pegawai Casemix yang sebelumnya tercatat di Keuangan. */
    private array $fingerprintIds = [19, 20, 21, 22, 68, 69, 122, 123];

    public function up(): void
    {
        DB::table('users')
            ->whereIn('fingerprint_id', $this->fingerprintIds)
            ->where('employee_instalasi', 'Casemix')
            ->where('employee_unit', 'Keuangan')
            ->update([
                'employee_unit' => 'Casemix',
                'work_hour_type' => 'Office Hour',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('users')
            ->whereIn('fingerprint_id', $this->fingerprintIds)
            ->where('employee_instalasi', 'Casemix')
            ->where('employee_unit', 'Casemix')
            ->update([
                'employee_unit' => 'Keuangan',
                'updated_at' => now(),
            ]);
    }
};
