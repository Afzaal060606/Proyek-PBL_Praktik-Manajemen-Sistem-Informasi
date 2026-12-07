<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->foreignId('id_pengunggah')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('id_pinjaman', 10)->nullable();
            $table->foreign('id_pinjaman')->references('id_pinjaman')->on('pinjaman')
                  ->cascadeOnUpdate()->nullOnDelete();
            $table->string('judul', 150);
            $table->enum('kategori', ['adart', 'notulen', 'surat', 'perjanjian_pemasok', 'perjanjian_pinjaman', 'laporan_bulanan']);
            $table->string('file_path');
            $table->date('tgl_dokumen');
            $table->timestamps();
        });

        Schema::create('jadwal_rapat', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_pembuat')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('judul_rapat', 150);
            $table->dateTime('waktu');
            $table->string('lokasi', 100)->nullable();
            $table->text('agenda')->nullable();
            $table->timestamps();
        });

        Schema::create('pengetahuan', function (Blueprint $table) {
            $table->id('id_artikel');
            $table->foreignId('id_penulis')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('judul', 150);
            $table->enum('kategori', ['sop_kasir', 'sop_gudang', 'panduan_sp', 'evaluasi_pemasok', 'lesson_learned', 'faq']);
            $table->text('isi');
            $table->string('tag', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('log_transaksi', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_tabel', 50);
            $table->string('id_record', 20);
            $table->enum('aksi', ['insert', 'update', 'batal']);
            $table->text('data_lama')->nullable();
            $table->text('data_baru')->nullable();
            $table->string('alasan')->nullable();
            $table->dateTime('waktu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_transaksi');
        Schema::dropIfExists('pengetahuan');
        Schema::dropIfExists('jadwal_rapat');
        Schema::dropIfExists('dokumen');
    }
};