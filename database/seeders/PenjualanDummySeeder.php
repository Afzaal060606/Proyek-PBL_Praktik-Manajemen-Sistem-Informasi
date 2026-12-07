<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanDummySeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026); // supaya data sama setiap kali di-seed

        $kasirId = DB::table('pengguna')->where('username', 'kasir')->value('id_pengguna');
        $barang  = DB::table('barang')->where('stok', '>', 0)->get(['id_barang', 'harga_umum', 'harga_anggota']);
        $anggota = DB::table('anggota')->where('status', 'aktif')->pluck('id_anggota')->all();

        $penjualan = [];
        $detail    = [];

        $mulai   = now()->subMonths(5)->startOfMonth();
        $selesai = now()->subDay();

        for ($tgl = $mulai->copy(); $tgl->lte($selesai); $tgl->addDay()) {
            $jumlahTrx = mt_rand(2, 6);

            for ($n = 1; $n <= $jumlahTrx; $n++) {
                $id        = 'TRX-' . $tgl->format('Ymd') . '-' . str_pad($n, 3, '0', STR_PAD_LEFT);
                $isAnggota = mt_rand(1, 100) <= 60;
                $waktu     = $tgl->copy()->setTime(mt_rand(8, 16), mt_rand(0, 59));

                // pilih 1-3 barang berbeda
                $pilih = [];
                $jumlahItem = mt_rand(1, 3);
                while (count($pilih) < $jumlahItem) {
                    $pilih[mt_rand(0, $barang->count() - 1)] = true;
                }

                $total = 0;
                foreach (array_keys($pilih) as $idx) {
                    $b     = $barang[$idx];
                    $qty   = mt_rand(1, 4);
                    $harga = $isAnggota ? $b->harga_anggota : $b->harga_umum;
                    $total += $harga * $qty;

                    $detail[] = [
                        'id_penjualan' => $id,
                        'id_barang'    => $b->id_barang,
                        'qty'          => $qty,
                        'harga_satuan' => $harga,
                        'subtotal'     => $harga * $qty,
                    ];
                }

                $metode = mt_rand(1, 100) <= 70 ? 'tunai' : 'transfer';
                $uang   = $metode === 'tunai' ? ceil($total / 5000) * 5000 : $total;

                $penjualan[] = [
                    'id_penjualan'  => $id,
                    'id_anggota'    => $isAnggota ? $anggota[mt_rand(0, count($anggota) - 1)] : null,
                    'id_kasir'      => $kasirId,
                    'tanggal'       => $waktu,
                    'jenis_pembeli' => $isAnggota ? 'anggota' : 'umum',
                    'total'         => $total,
                    'uang_diterima' => $uang,
                    'kembalian'     => $uang - $total,
                    'metode_bayar'  => $metode,
                    'status'        => mt_rand(1, 100) <= 3 ? 'dibatalkan' : 'selesai',
                    'created_at'    => $waktu,
                    'updated_at'    => $waktu,
                ];
            }
        }

        foreach (array_chunk($penjualan, 500) as $chunk) {
            DB::table('penjualan')->insert($chunk);
        }
        foreach (array_chunk($detail, 500) as $chunk) {
            DB::table('detail_penjualan')->insert($chunk);
        }
    }
}