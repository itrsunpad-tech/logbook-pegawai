<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $units = [
        'Keuangan',
        'Marketing/Humas/PKRS/Bussdev',
        'GA dan Aset',
        'Human Capital',
    ];

    private array $employees = [
        'Sovia Ranti',
        'Ridwan Zulpan',
        'Rizki Meilina',
        'Novie Fitriani Ishak',
    ];

    public function up(): void
    {
        DB::table('users')
            ->whereIn('employee_unit', $this->units)
            ->update([
                'work_hour_type' => 'Office Hour',
                'updated_at' => now(),
            ]);

        DB::table('users')
            ->whereIn('name', $this->employees)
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
