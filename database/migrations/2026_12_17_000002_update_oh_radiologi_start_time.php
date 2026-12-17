<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shifts')
            ->where('nama', 'OH Radiologi')
            ->where('jam_selesai', '15:00:00')
            ->update(['jam_mulai' => '07:00:00', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('shifts')
            ->where('nama', 'OH Radiologi')
            ->where('jam_mulai', '07:00:00')
            ->where('jam_selesai', '15:00:00')
            ->update(['jam_mulai' => '08:00:00', 'updated_at' => now()]);
    }
};
