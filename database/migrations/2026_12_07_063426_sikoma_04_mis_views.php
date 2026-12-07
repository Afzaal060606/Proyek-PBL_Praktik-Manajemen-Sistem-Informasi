<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW v_stok_kritis AS
            SELECT id_barang, nama_barang, stok, stok_minimum,
                   CASE WHEN stok = 0 THEN 'habis' ELSE 'menipis' END AS status_stok
            FROM barang
            WHERE stok <= stok_minimum
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_penjualan_bulanan AS
            SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
                   COUNT(*) AS jumlah_transaksi,
                   SUM(total) AS total_penjualan
            FROM penjualan
            WHERE status = 'selesai'
            GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_penjualan_bulanan');
        DB::statement('DROP VIEW IF EXISTS v_stok_kritis');
    }
};