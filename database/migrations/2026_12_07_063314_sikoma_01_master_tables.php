<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role', function (Blueprint $table) {
            $table->id('id_role');
            $table->string('nama_role', 30)->unique();
        });

        Schema::create('anggota', function (Blueprint $table) {
            $table->string('id_anggota', 10)->primary();
            $table->string('nim', 15)->unique();
            $table->string('nama', 100);
            $table->string('prodi', 60)->nullable();
            $table->year('angkatan')->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->date('tgl_daftar');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->foreignId('id_role')->constrained('role', 'id_role')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('id_anggota', 10)->nullable()->unique();
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')
                  ->cascadeOnUpdate()->nullOnDelete();
            $table->string('username', 50)->unique();
            $table->string('password_hash');
            $table->string('nama', 100);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('pengurus', function (Blueprint $table) {
            $table->id('id_pengurus');
            $table->string('id_anggota', 10);
            $table->foreign('id_anggota')->references('id_anggota')->on('anggota')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('jabatan', 30);
            $table->date('periode_mulai');
            $table->date('periode_selesai')->nullable();
        });

        Schema::create('kategori_barang', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 50)->unique();
        });

        Schema::create('barang', function (Blueprint $table) {
            $table->string('id_barang', 10)->primary();
            $table->foreignId('id_kategori')->constrained('kategori_barang', 'id_kategori')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_barang', 100);
            $table->string('satuan', 20)->default('pcs');
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_umum', 12, 2);
            $table->decimal('harga_anggota', 12, 2);
            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(10);
            $table->timestamps();
        });

        Schema::create('pemasok', function (Blueprint $table) {
            $table->string('id_pemasok', 10)->primary();
            $table->string('nama_pemasok', 100);
            $table->string('kontak_person', 100)->nullable();
            $table->string('no_hp', 15)->nullable();
            $table->text('alamat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasok');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori_barang');
        Schema::dropIfExists('pengurus');
        Schema::dropIfExists('pengguna');
        Schema::dropIfExists('anggota');
        Schema::dropIfExists('role');
    }
};