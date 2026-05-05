<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_nilai_angga', function (Blueprint $table) {
            $table->id();
            $table->string('nama_siswa_angga'); // Nama Siswa
            $table->integer('uts_angga');       // Nilai UTS
            $table->integer('uas_angga');       // Nilai UAS
            $table->string('grade_angga');      // Contoh: A, B, atau C
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_nilai_angga');
    }
};