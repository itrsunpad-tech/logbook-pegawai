<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Tambahkan jadwal Middle tanpa mengubah baris shift yang sudah ada. */
    private array $shifts = [
        [
            'nama' => 'Middle 1',
            'jenis' => 'Shift 4',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '16:00:00',
            'is_kerja' => 1,
            'urutan' => 16,
        ],
        [
            'nama' => 'Middle 2',
            'jenis' => 'Shift 4',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '17:00:00',
            'is_kerja' => 1,
            'urutan' => 17,
        ],
    ];

    public function up(): void
    {
        foreach ($this->shifts as $shift) {
            $exists = DB::table('shifts')->where('nama', $shift['nama'])->exists();

            if (! $exists) {
                DB::table('shifts')->insert($shift + [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Jangan gunakan jadwal Middle generik untuk pengisian baru.
        // Barisnya tetap disimpan agar relasi logbook historis tidak rusak.
        DB::table('shifts')
            ->where('nama', 'Middle')
            ->update(['is_kerja' => 0, 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('shifts')
            ->whereIn('nama', ['Middle 1', 'Middle 2'])
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('logbooks')
                    ->whereColumn('logbooks.shift_id', 'shifts.id');
            })
            ->delete();

        DB::table('shifts')
            ->where('nama', 'Middle')
            ->update(['is_kerja' => 1, 'updated_at' => now()]);
    }
};
