<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('shifts')->where('nama', 'Pagi Hemodialisa')->update([
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '14:00:00',
            'updated_at' => now(),
        ]);

        DB::table('shifts')->where('nama', 'Siang Hemodialisa')->update([
            'jam_mulai' => '12:00:00',
            'jam_selesai' => '19:00:00',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('shifts')->where('nama', 'Pagi Hemodialisa')->update([
            'jam_mulai' => '05:00:00',
            'jam_selesai' => '12:00:00',
            'updated_at' => now(),
        ]);

        DB::table('shifts')->where('nama', 'Siang Hemodialisa')->update([
            'jam_mulai' => '12:00:00',
            'jam_selesai' => '19:00:00',
            'updated_at' => now(),
        ]);
    }
};
