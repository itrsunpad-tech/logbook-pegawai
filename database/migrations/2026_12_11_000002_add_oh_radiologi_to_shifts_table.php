<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan jadwal Office Hour khusus Radiologi ke tabel shifts.
     */
    private array $shift = [
        'nama' => 'OH Radiologi',
        'jenis' => 'Office Hour',
        'jam_mulai' => '08:00:00',
        'jam_selesai' => '15:00:00',
        'is_kerja' => 1,
        'urutan' => 19,
    ];

    public function up(): void
    {
        $exists = DB::table('shifts')->where('nama', $this->shift['nama'])->exists();

        if ($exists) {
            DB::table('shifts')
                ->where('nama', $this->shift['nama'])
                ->update($this->shift + ['updated_at' => now()]);

            return;
        }

        DB::table('shifts')->insert($this->shift + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('shifts')
            ->where('nama', $this->shift['nama'])
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('logbooks')
                    ->whereColumn('logbooks.shift_id', 'shifts.id');
            })
            ->delete();
    }
};
