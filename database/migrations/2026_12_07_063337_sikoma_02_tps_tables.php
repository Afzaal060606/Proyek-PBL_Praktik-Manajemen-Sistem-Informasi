<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->string('id_penjualan', 20)->primary();
            $table->string('id_anggota', 10)->nullable();
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_kasir')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('tanggal');
            $table->enum('jenis_pembeli', ['anggota', 'umum']);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('uang_diterima', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->enum('metode_bayar', ['tunai', 'transfer']);
            $table->enum('status', ['selesai', 'dibatalkan'])->default('selesai');
            $table->timestamps();
        });

        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->string('id_penjualan', 20);
            $table->foreign('id_penjualan')->references('id_penjualan')->on('penjualan')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('id_barang', 10);
            $table->foreign('id_barang')->references('id_barang')->on('barang')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('qty');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
        });

        Schema::create('simpanan', function (Blueprint $table) {
            $table->id('id_simpanan');
            $table->string('id_anggota', 10);
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_petugas')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('tanggal');
            $table->enum('jenis', ['pokok', 'wajib', 'sukarela']);
            $table->enum('tipe', ['setoran', 'penarikan']);
            $table->decimal('nominal', 12, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('pinjaman', function (Blueprint $table) {
            $table->string('id_pinjaman', 10)->primary();
            $table->string('id_anggota', 10);
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_petugas')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_penyetuju')->nullable()->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->nullOnDelete();
            $table->date('tgl_pengajuan');
            $table->decimal('jumlah', 12, 2);
            $table->integer('tenor');
            $table->decimal('bunga_persen', 4, 2)->default(1.00);
            $table->decimal('angsuran_per_bulan', 12, 2);
            $table->string('tujuan')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'berjalan', 'lunas'])->default('menunggu');
            $table->date('tgl_persetujuan')->nullable();
            $table->string('catatan_persetujuan')->nullable();
            $table->timestamps();
        });

        Schema::create('angsuran', function (Blueprint $table) {
            $table->id('id_angsuran');
            $table->string('id_pinjaman', 10);
            $table->foreign('id_pinjaman')->references('id_pinjaman')->on('pinjaman')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('id_petugas')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('angsuran_ke');
            $table->date('tgl_jatuh_tempo');
            $table->date('tgl_bayar')->nullable();
            $table->decimal('nominal', 12, 2);
            $table->decimal('denda', 12, 2)->default(0);
            $table->unique(['id_pinjaman', 'angsuran_ke']);
        });

        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('id_pembelian', 20)->primary();
            $table->string('id_pemasok', 10);
            $table->foreign('id_pemasok')->references('id_pemasok')->on('pemasok')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('id_petugas')->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('no_faktur', 50)->nullable();
            $table->date('tgl_pesan');
            $table->date('tgl_terima')->nullable();
            $table->decimal('total', 12, 2)->default(0);
            $table->enum('status', ['dipesan', 'diterima', 'dibatalkan'])->default('dipesan');
            $table->timestamps();
        });

        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id('id_detail');
            $table->string('id_pembelian', 20);
            $table->foreign('id_pembelian')->references('id_pembelian')->on('pembelian')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('id_barang', 10);
            $table->foreign('id_barang')->references('id_barang')->on('barang')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->integer('qty');
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('subtotal', 12, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pembelian');
        Schema::dropIfExists('pembelian');
        Schema::dropIfExists('angsuran');
        Schema::dropIfExists('pinjaman');
        Schema::dropIfExists('simpanan');
        Schema::dropIfExists('detail_penjualan');
        Schema::dropIfExists('penjualan');
    }
};