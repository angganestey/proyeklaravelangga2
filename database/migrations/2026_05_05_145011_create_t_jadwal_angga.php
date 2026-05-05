<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_jadwal_angga', function (Blueprint $table) {
            $table->id();
            $table->string('hari_angga');           // Contoh: Senin
            $table->string('mata_pelajaran_angga'); // Contoh: Matematika
            $table->time('jam_mulai_angga');        // Jam Mulai
            $table->time('jam_selesai_angga');      // Jam Selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_jadwal_angga');
    }
};