<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const NAME = 'Rifqy Kurnia Sudarman';

    private const EMAIL = 'rifqykurniasdrmn21@gmail.com';

    public function up(): void
    {
        $existing = DB::table('users')->where('email', self::EMAIL)->first();

        if ($existing) {
            if ($existing->name !== self::NAME) {
                throw new \RuntimeException('Email Rifqy Kurnia Sudarman sudah digunakan akun dengan nama berbeda.');
            }

            DB::table('users')->where('id', $existing->id)->update([
                'role' => 'admin',
                'updated_at' => now(),
            ]);

            return;
        }

        DB::table('users')->insert([
            'name' => self::NAME,
            'email' => self::EMAIL,
            'password' => Hash::make(Str::random(64)),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        // Akun admin tidak dihapus otomatis saat migration di-rollback.
    }
};
