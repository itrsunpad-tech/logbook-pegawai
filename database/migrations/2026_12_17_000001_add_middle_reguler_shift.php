<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $shift = [
        'nama' => 'Middle Reguler',
        'jenis' => 'Shift 1',
        'jam_mulai' => '10:00:00',
        'jam_selesai' => '17:00:00',
        'is_kerja' => 1,
        'urutan' => 20,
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
