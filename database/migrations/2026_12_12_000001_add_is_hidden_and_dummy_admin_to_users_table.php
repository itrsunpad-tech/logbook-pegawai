<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const EMAIL_DUMMY = 'dumdums130@gmail.com';

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // true = akun teknis (dummy IT): tidak tampil di data pegawai dan tanpa akses logbook
            $table->boolean('is_hidden')->default(false)->after('role');
        });

        // role & is_hidden tidak ada di $fillable, jadi dibuat lewat query langsung
        DB::table('users')->updateOrInsert(
            ['email' => self::EMAIL_DUMMY],
            [
                'name' => 'dumdum',
                'role' => 'admin',
                'is_hidden' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );
    }

    public function down(): void
    {
        DB::table('users')->where('email', self::EMAIL_DUMMY)->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_hidden');
        });
    }
};