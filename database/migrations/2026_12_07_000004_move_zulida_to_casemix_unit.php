<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private function pegawaiZulida()
    {
        return DB::table('users')->where(function ($query) {
            $query->where('email', 'zulidasuryafitri@gmail.com')
                ->orWhere(function ($query) {
                    $query->where('fingerprint_id', 277)
                        ->where('name', 'dr Zulida Suryafitri');
                });
        });
    }

    public function up(): void
    {
        $this->pegawaiZulida()->update([
            'employee_unit' => 'Casemix',
            'employee_instalasi' => 'Casemix',
            'employee_jabatan' => 'Koordinator Casemix',
            'work_hour_type' => 'Office Hour',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        $this->pegawaiZulida()
            ->where('employee_unit', 'Casemix')
            ->where('employee_jabatan', 'Koordinator Casemix')
            ->update([
                'employee_unit' => 'Keuangan',
                'updated_at' => now(),
            ]);
    }
};
