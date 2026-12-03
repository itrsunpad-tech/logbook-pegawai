<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Data pegawai keperawatan yang ditambahkan setelah sinkronisasi master sebelumnya.
     * fingerprint_id dipakai sebagai kunci utama agar tidak bergantung pada variasi nama.
     */
    private array $pegawai = [
        [
            'name' => 'Wawan Setiyawan Amd,Kes',
            'fingerprint_id' => '332',
            'email' => 'wawansetiyawan192@gmail.com',
            'employee_unit' => 'Perawat',
            'employee_instalasi' => 'Instalasi Rawat Jalan',
        ],
        [
            'name' => 'Fashhan Firyal Fahrezy, S.Kep., Ners',
            'fingerprint_id' => '331',
            'email' => 'llzxmarco@gmail.com',
            'employee_unit' => 'Perawat',
            'employee_instalasi' => 'Instalasi Gawat Darurat',
        ],
        [
            'name' => 'Mohamad Faisal Nurjaman, S.Kep., Ners',
            'fingerprint_id' => '330',
            'email' => 'mohamadfaisalnurjaman@gmail.com',
            'employee_unit' => 'Perawat',
            'employee_instalasi' => 'Instalasi Rawat Inap',
        ],
        [
            'name' => 'Hesti Afriani',
            'fingerprint_id' => '301',
            'email' => 'hestiafriani@gmail.com',
            'employee_unit' => 'Perawat',
            'employee_instalasi' => 'Instalasi Rawat Jalan',
        ],
        [
            'name' => 'Nurazizah Hanifah',
            'fingerprint_id' => '329',
            'email' => 'nurazizahhanifah2763@gmail.com',
            'employee_unit' => 'Perawat',
            'employee_instalasi' => 'Instalasi Rawat Inap',
        ],
    ];

    public function up(): void
    {
        DB::transaction(function (): void {
            foreach ($this->pegawai as $data) {
                $user = DB::table('users')
                    ->where('fingerprint_id', $data['fingerprint_id'])
                    ->first();

                if (! $user) {
                    $user = DB::table('users')
                        ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower(trim($data['name']))])
                        ->first();
                }

                $emailOwner = DB::table('users')->where('email', $data['email'])->first();
                if ($emailOwner && $user && (int) $emailOwner->id !== (int) $user->id) {
                    throw new RuntimeException("Email {$data['email']} sudah dipakai akun pegawai lain.");
                }

                $now = now();
                $attributes = [
                    'email' => $data['email'],
                    'fingerprint_id' => $data['fingerprint_id'],
                    'employee_unit' => $data['employee_unit'],
                    'employee_instalasi' => $data['employee_instalasi'],
                    'updated_at' => $now,
                ];

                if ($user) {
                    if ($emailOwner && (int) $emailOwner->id !== (int) $user->id) {
                        throw new RuntimeException("Email {$data['email']} sudah dipakai akun pegawai lain.");
                    }

                    DB::table('users')->where('id', $user->id)->update($attributes);
                    continue;
                }

                if ($emailOwner) {
                    throw new RuntimeException("Email {$data['email']} sudah dipakai akun pegawai lain.");
                }

                DB::table('users')->insert($attributes + [
                    'name' => $data['name'],
                    'password' => null,
                    'role' => 'pegawai',
                    'created_at' => $now,
                ]);
            }
        });
    }

    public function down(): void
    {
        // Data master pegawai dipertahankan agar rollback tidak menghapus akun atau data terkait.
    }
};
