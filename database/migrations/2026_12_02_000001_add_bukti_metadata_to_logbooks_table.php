<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->string('bukti_nama_asli')->nullable()->after('bukti_path');
            $table->unsignedBigInteger('bukti_ukuran')->nullable()->after('bukti_nama_asli');
        });
    }

    public function down(): void
    {
        Schema::table('logbooks', function (Blueprint $table) {
            $table->dropColumn(['bukti_nama_asli', 'bukti_ukuran']);
        });
    }
};
