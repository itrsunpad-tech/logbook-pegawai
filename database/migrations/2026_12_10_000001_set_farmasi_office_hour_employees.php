<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $pegawai = [
        'Iis Nuraeni',
        'Aulia Nur Latifah',
        'Mita Novilia',
        'Evelin Utami Dewi',
    ];

    public function up(): void
    {
        DB::table('users')
            ->whereIn('name', $this->pegawai)
            ->update(['work_hour_type' => 'Office Hour', 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Nilai jenis jam kerja sebelumnya berbeda per pegawai dan tidak disimpan untuk dipulihkan.
    }
};
