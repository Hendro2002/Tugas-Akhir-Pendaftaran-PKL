<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_peserta_pkl', function (Blueprint $table) {
            $table->id('id_peserta_pkl');
            $table->string('nik', 16);
            $table->string('nis', 20);
            $table->string('nama');
            $table->string('foto');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('agama');
            $table->text('alamat');
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('kode_pos', 10);
            $table->string('telepon', 20);
            $table->string('email');
            $table->string('nama_ayah');
            $table->string('nama_ibu');
            $table->string('asal_sekolah');
            $table->string('jurusan');
            $table->date('tanggal_mulai_pkl')->nullable();
            $table->date('tanggal_selesai_pkl')->nullable();
            $table->enum('status_pendaftaran', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->enum('status_pkl', ['belum_mulai', 'berlangsung', 'selesai'])->default('belum_mulai');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_peserta_pkl');
    }
};
