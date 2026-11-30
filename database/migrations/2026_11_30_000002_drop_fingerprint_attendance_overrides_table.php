<?php

use App\Models\FingerprintLog;
use App\Models\User;
use App\Support\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('fingerprint_attendance_overrides')) {
            return;
        }

        // Pindahkan koreksi lama ke tap asli sebelum menghapus tabel override.
        $updates = [];
        foreach (DB::table('fingerprint_attendance_overrides')->orderBy('user_id')->orderBy('tanggal')->get() as $override) {
            $user = User::query()->find($override->user_id);
            if (! $user?->fingerprint_id) {
                continue;
            }

            $tanggal = Carbon::parse($override->tanggal, FingerprintLog::TZ_TAMPIL);
            $logs = FingerprintLog::query()
                ->where('fingerprint_id', $user->fingerprint_id)
                ->whereIn('punch_state', [0, 1])
                ->whereBetween('punched_at', [
                    $tanggal->copy()->subDay()->startOfDay()->utc(),
                    $tanggal->copy()->addDay()->endOfDay()->utc(),
                ])
                ->orderBy('punched_at')
                ->get();
            $dailyLogs = WorkSchedule::kelompokkanTapPerHari($logs)->get($tanggal->toDateString(), collect());
            $mapped = WorkSchedule::petakanCheckInCheckOut($user, $dailyLogs);

            foreach ([
                'check_in_at' => $mapped['masuk'],
                'check_out_at' => $mapped['pulang'],
            ] as $column => $tap) {
                if ($override->{$column} === null) {
                    continue;
                }

                if (! $tap) {
                    throw new RuntimeException("Tidak dapat memindahkan koreksi fingerprint {$override->id}: tap {$column} tidak ditemukan.");
                }

                $updates[$tap->id] = Carbon::parse($override->{$column}, 'UTC');
            }
        }

        foreach ($updates as $logId => $punchedAt) {
            FingerprintLog::query()->whereKey($logId)->update([
                'punched_at' => $punchedAt,
                'updated_at' => now(),
            ]);
        }

        Schema::drop('fingerprint_attendance_overrides');
    }

    public function down(): void
    {
        Schema::create('fingerprint_attendance_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();
            $table->text('reason');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'tanggal']);
        });
    }
};
