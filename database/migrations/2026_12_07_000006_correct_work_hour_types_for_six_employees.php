<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Pemetaan jam kerja yang dikonfirmasi HC; pencocokan nama menghindari asumsi ID. */
    private array $employees = [
        'Hendi Ahmad Juliansyah' => ['Shift Reguler', 'Office Hour'],
        'Yohana Novrida' => ['Middle', 'Shift Reguler'],
        'Muhammad Rivaldzan Alzin' => ['Shift Gizi & Linen', 'Shift Reguler'],
        'Ardan' => ['NA dan Ambulans', 'Shift Reguler'],
        'Shofura Kamil Pasya' => ['Shift Rajal', 'Shift Reguler'],
        'Dani Nurhidayat' => ['Shift Hemodialisa', 'Shift Reguler'],
    ];

    public function up(): void
    {
        foreach ($this->employees as $name => [$workHourType]) {
            DB::table('users')
                ->where('name', $name)
                ->update([
                    'work_hour_type' => $workHourType,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        foreach ($this->employees as $name => [$workHourType, $previousType]) {
            DB::table('users')
                ->where('name', $name)
                ->where('work_hour_type', $workHourType)
                ->update([
                    'work_hour_type' => $previousType,
                    'updated_at' => now(),
                ]);
        }
    }
};
