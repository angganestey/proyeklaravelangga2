<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_kelas_angga', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas_angga');   // Contoh: Kelas 10-A
            $table->string('wali_kelas_angga');  // Nama Wali Kelas
            $table->string('ruangan_angga');     // Contoh: Gedung A.1
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_kelas_angga');
    }
};