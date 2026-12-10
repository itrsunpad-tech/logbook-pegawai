<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $middleId = DB::table('shifts')->where('nama', 'Middle')->value('id');
        if (! $middleId) {
            $middleId = DB::table('shifts')->insertGetId([
                'nama' => 'Middle',
                'jenis' => 'Shift 4',
                'jam_mulai' => '10:00:00',
                'jam_selesai' => '17:00:00',
                'is_kerja' => 1,
                'urutan' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('shifts')->where('id', $middleId)->update([
            'jenis' => 'Shift 4',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '17:00:00',
            'is_kerja' => 1,
            'urutan' => 9,
            'updated_at' => now(),
        ]);

        $oldMiddleIds = DB::table('shifts')->whereIn('nama', ['Middle 1', 'Middle 2'])->pluck('id');
        if ($oldMiddleIds->isNotEmpty()) {
            DB::table('logbooks')->whereIn('shift_id', $oldMiddleIds)->update(['shift_id' => $middleId]);
            DB::table('shifts')->whereIn('id', $oldMiddleIds)->delete();
        }

        DB::table('users')->whereIn('work_hour_type', ['Middle 1', 'Middle 2'])->update([
            'work_hour_type' => 'Middle',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Jadwal lama Middle 1/2 dan pembagian pegawainya tidak dapat dipulihkan secara akurat.
    }
};
