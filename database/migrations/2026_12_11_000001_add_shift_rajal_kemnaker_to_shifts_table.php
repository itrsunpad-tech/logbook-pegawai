<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan jadwal Shift Rajal Kemnaker ke tabel shifts.
     *
     * @var array<int, array<string, mixed>>
     */
    private array $shifts = [
        [
            'nama' => 'OH Rajal Kemnaker',
            'jenis' => 'Shift 7',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '16:00:00',
            'is_kerja' => 1,
            'urutan' => 16,
        ],
        [
            'nama' => 'Pagi Rajal Kemnaker',
            'jenis' => 'Shift 7',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '14:00:00',
            'is_kerja' => 1,
            'urutan' => 17,
        ],
        [
            'nama' => 'Siang Rajal Kemnaker',
            'jenis' => 'Shift 7',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '20:00:00',
            'is_kerja' => 1,
            'urutan' => 18,
        ],
    ];

    public function up(): void
    {
        foreach ($this->shifts as $shift) {
            $exists = DB::table('shifts')->where('nama', $shift['nama'])->exists();

            if ($exists) {
                DB::table('shifts')
                    ->where('nama', $shift['nama'])
                    ->update($shift + ['updated_at' => now()]);
                continue;
            }

            DB::table('shifts')->insert($shift + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('shifts')
            ->whereIn('nama', array_column($this->shifts, 'nama'))
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('logbooks')
                    ->whereColumn('logbooks.shift_id', 'shifts.id');
            })
            ->delete();
    }
};
