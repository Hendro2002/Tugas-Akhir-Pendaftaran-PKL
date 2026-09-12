<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_sertifikat_pkl', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sertifikat');
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('nis');
            $table->string('asal_sekolah');
            $table->string('email');
            $table->string('telepon');
            $table->date('tanggal_mulai_pkl');
            $table->date('tanggal_selesai_pkl');
            $table->string('mata_pelajaran1');
            $table->string('hasil1');
            $table->string('mata_pelajaran2')->nullable();
            $table->string('hasil2')->nullable();
            $table->string('mata_pelajaran3')->nullable();
            $table->string('hasil3')->nullable();
            $table->string('mata_pelajaran4')->nullable();
            $table->string('hasil4')->nullable();
            $table->string('mata_pelajaran5')->nullable();
            $table->string('hasil5')->nullable();
            $table->date('tanggal_terbit');
            $table->date('tanggal_kirim')->nullable();
            $table->enum('status_kirim', ['belum_terkirim', 'terkirim', 'gagal'])->default('belum_terkirim');
            $table->string('token')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_sertifikat_pkl');
    }
};
