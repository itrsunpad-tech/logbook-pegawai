<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const EMAILS = [
        'itrsunpad@gmail.com',
        'smix2572@gmail.com',
    ];

    public function up(): void
    {
        // TRUNCATE menghapus seluruh logbook dan mereset AUTO_INCREMENT ke 1.
        DB::statement('TRUNCATE TABLE logbooks');
        DB::statement('ANALYZE TABLE logbooks');

        // Cari ID akun menggunakan alamat email yang diminta.
        $users = DB::table('users')
            ->whereIn('email', self::EMAILS)
            ->get(['id', 'email']);

        if ($users->isEmpty()) {
            return;
        }

        $userIds = $users->pluck('id')->all();

        // Hapus data turunan yang tidak memiliki foreign key cascade.
        if (Schema::hasTable('notifications')) {
            DB::table('notifications')
                ->where('notifiable_type', App\Models\User::class)
                ->whereIn('notifiable_id', $userIds)
                ->delete();
        }

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->whereIn('user_id', $userIds)->delete();
        }

        if (Schema::hasTable('password_reset_tokens')) {
            DB::table('password_reset_tokens')
                ->whereIn('email', $users->pluck('email')->all())
                ->delete();
        }

        // Profil dan override terkait akan terhapus melalui cascade; relasi pembuat
        // cut-off yang nullable otomatis menjadi NULL.
        DB::table('users')->whereIn('id', $userIds)->delete();
    }

    public function down(): void
    {
        // Pembersihan data bersifat permanen dan tidak dapat dipulihkan otomatis.
    }
};
