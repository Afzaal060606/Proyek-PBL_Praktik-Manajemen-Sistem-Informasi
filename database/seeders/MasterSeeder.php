<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Kategori barang
        foreach (['Buku', 'Alat Tulis', 'Kertas', 'Lainnya'] as $kategori) {
            DB::table('kategori_barang')->insert(['nama_kategori' => $kategori]);
        }

        // Barang: [id, kategori, nama, satuan, harga_beli, harga_umum, harga_anggota, stok, stok_minimum]
        $barang = [
            ['BRG-0001', 1, 'Buku Tulis Sidu 38 lbr', 'pcs', 3500, 4500, 4000, 120, 20],
            ['BRG-0002', 2, 'Pulpen Standard AE7', 'pcs', 2000, 3000, 2500, 8, 15],
            ['BRG-0003', 2, 'Pensil 2B Faber-Castell', 'pcs', 3000, 4000, 3500, 60, 15],
            ['BRG-0004', 4, 'Map Plastik', 'pcs', 1500, 2500, 2000, 0, 10],
            ['BRG-0005', 3, 'Kertas HVS A4 70gsm', 'rim', 45000, 52000, 48000, 25, 5],
            ['BRG-0006', 2, 'Stabilo Boss', 'pcs', 7000, 9000, 8000, 40, 10],
            ['BRG-0007', 1, 'Buku Folio Bergaris', 'pcs', 6000, 8000, 7000, 35, 10],
            ['BRG-0008', 2, 'Penghapus Joyko', 'pcs', 1000, 2000, 1500, 70, 15],
            ['BRG-0009', 2, 'Penggaris 30 cm', 'pcs', 2500, 4000, 3500, 30, 10],
            ['BRG-0010', 3, 'Kertas Folio Bergaris', 'pak', 9000, 12000, 11000, 18, 8],
            ['BRG-0011', 4, 'Lakban Bening', 'pcs', 6000, 8500, 8000, 12, 10],
            ['BRG-0012', 1, 'Binder A5 + Isi', 'pcs', 18000, 25000, 22000, 6, 5],
        ];

        foreach ($barang as $b) {
            DB::table('barang')->insert([
                'id_barang'     => $b[0],
                'id_kategori'   => $b[1],
                'nama_barang'   => $b[2],
                'satuan'        => $b[3],
                'harga_beli'    => $b[4],
                'harga_umum'    => $b[5],
                'harga_anggota' => $b[6],
                'stok'          => $b[7],
                'stok_minimum'  => $b[8],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        // Anggota
        $nama = ['Rina Putri', 'Dimas Saputra', 'Budi Santoso', 'Siti Aisyah', 'Fajar Nugroho', 'Nabila Rahma',
                 'Rizky Pratama', 'Ayu Lestari', 'Hendra Wijaya', 'Putri Maharani', 'Galih Prakoso', 'Dewi Anggraini'];
        $prodi = ['Teknologi Informasi', 'Pendidikan Teknik Informatika', 'Manajemen', 'Akuntansi'];

        foreach ($nama as $i => $n) {
            $angkatan = 2023 + ($i % 3);
            DB::table('anggota')->insert([
                'id_anggota' => 'AGT-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'nim'        => substr($angkatan, 2) . '0512340' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                'nama'       => $n,
                'prodi'      => $prodi[$i % 4],
                'angkatan'   => $angkatan,
                'no_hp'      => '08123456' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'tgl_daftar' => Carbon::create($angkatan, 9, 1 + $i),
                'status'     => $i === 11 ? 'nonaktif' : 'aktif',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Pengurus (anggota yang menjabat)
        DB::table('pengurus')->insert([
            ['id_anggota' => 'AGT-0003', 'jabatan' => 'Ketua', 'periode_mulai' => '2026-01-01', 'periode_selesai' => null],
            ['id_anggota' => 'AGT-0004', 'jabatan' => 'Sekretaris', 'periode_mulai' => '2026-01-01', 'periode_selesai' => null],
        ]);

        // Pemasok
        DB::table('pemasok')->insert([
            ['id_pemasok' => 'SPL-001', 'nama_pemasok' => 'CV Sinar ATK', 'kontak_person' => 'Pak Joko',
             'no_hp' => '081300000001', 'alamat' => 'Jl. Kaliurang Km 5, Sleman', 'created_at' => $now, 'updated_at' => $now],
            ['id_pemasok' => 'SPL-002', 'nama_pemasok' => 'Toko Grosir Kertas Jaya', 'kontak_person' => 'Bu Sari',
             'no_hp' => '081300000002', 'alamat' => 'Jl. Solo No. 12, Yogyakarta', 'created_at' => $now, 'updated_at' => $now],
            ['id_pemasok' => 'SPL-003', 'nama_pemasok' => 'UD Maju Bersama', 'kontak_person' => 'Pak Andi',
             'no_hp' => '081300000003', 'alamat' => 'Jl. Gejayan No. 8, Sleman', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}