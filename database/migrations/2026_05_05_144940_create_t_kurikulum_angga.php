<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_kurikulum_angga', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kurikulum_angga'); // Nama Kurikulum (contoh: Merdeka)
            $table->year('tahun_angga');            // Tahun Kurikulum
            $table->string('status_angga');         // Aktif atau Tidak Aktif
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_kurikulum_angga');
    }
};