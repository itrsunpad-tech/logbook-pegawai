<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cutoff_periods', function (Blueprint $table) {
            $table->id();
            // Rentang logbook yang direkap, mis. 21 Nov s/d 20 Des.
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir');
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal_mulai', 'tanggal_akhir']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cutoff_periods');
    }
};
