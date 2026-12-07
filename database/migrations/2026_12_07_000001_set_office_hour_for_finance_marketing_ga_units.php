<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $units = [
        'Keuangan',
        'Marketing/Humas/PKRS/Bussdev',
        'GA dan Aset',
    ];

    public function up(): void
    {
        DB::table('users')
            ->whereIn('employee_unit', $this->units)
            ->update([
                'work_hour_type' => 'Office Hour',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Tidak mengembalikan tipe jam kerja lama yang diketahui keliru.
    }
};
