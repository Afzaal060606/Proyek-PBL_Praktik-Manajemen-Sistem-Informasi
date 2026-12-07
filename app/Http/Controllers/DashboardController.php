<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 * MIS — Dashboard manajer.
 * Mengolah data transaksi TPS menjadi informasi untuk pengambilan keputusan.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $awalBulan       = now()->startOfMonth();
        $awalBulanLalu   = now()->subMonthNoOverflow()->startOfMonth();
        $pembandingAkhir = now()->subMonthNoOverflow();   // tanggal yang sama di bulan lalu

        $selesai = fn () => DB::table('penjualan')->where('status', 'selesai');

        // ===== KPI =====
        $omzetIni   = (float) $selesai()->where('tanggal', '>=', $awalBulan)->sum('total');
        $trxIni     = $selesai()->where('tanggal', '>=', $awalBulan)->count();
        $trxAnggota = $selesai()->where('tanggal', '>=', $awalBulan)->where('jenis_pembeli', 'anggota')->count();
        $omzetLalu  = (float) $selesai()->whereBetween('tanggal', [$awalBulanLalu, $pembandingAkhir])->sum('total');

        $kpi = [
            'omzet'        => $omzetIni,
            'perubahan'    => $omzetLalu > 0 ? round(($omzetIni - $omzetLalu) / $omzetLalu * 100, 1) : null,
            'transaksi'    => $trxIni,
            'rataRata'     => $trxIni ? $omzetIni / $trxIni : 0,
            'porsiAnggota' => $trxIni ? round($trxAnggota / $trxIni * 100) : 0,
        ];

        // ===== Tren omzet 6 bulan (dari view v_penjualan_bulanan) =====
        $bulanan = DB::table('v_penjualan_bulanan')->pluck('total_penjualan', 'bulan');
        $tren = collect(range(5, 0))->map(function ($mundur) use ($bulanan) {
            $bulan = now()->startOfMonth()->subMonths($mundur);

            return [
                'label' => $bulan->translatedFormat('M Y'),
                'nilai' => (float) ($bulanan[$bulan->format('Y-m')] ?? 0),
            ];
        })->values();

        // ===== Penjualan per kategori (6 bulan) =====
        $perKategori = DB::table('detail_penjualan as d')
            ->join('penjualan as p', 'p.id_penjualan', '=', 'd.id_penjualan')
            ->join('barang as b', 'b.id_barang', '=', 'd.id_barang')
            ->join('kategori_barang as k', 'k.id_kategori', '=', 'b.id_kategori')
            ->where('p.status', 'selesai')
            ->where('p.tanggal', '>=', now()->startOfMonth()->subMonths(5))
            ->groupBy('k.nama_kategori')
            ->selectRaw('k.nama_kategori as kategori, SUM(d.subtotal) as nilai')
            ->orderByDesc('nilai')
            ->get();

        // ===== 5 barang terlaris bulan ini =====
        $terlaris = DB::table('detail_penjualan as d')
            ->join('penjualan as p', 'p.id_penjualan', '=', 'd.id_penjualan')
            ->join('barang as b', 'b.id_barang', '=', 'd.id_barang')
            ->where('p.status', 'selesai')
            ->where('p.tanggal', '>=', $awalBulan)
            ->groupBy('b.id_barang', 'b.nama_barang')
            ->selectRaw('b.id_barang, b.nama_barang, SUM(d.qty) as qty, SUM(d.subtotal) as omzet')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // ===== Stok kritis (dari view v_stok_kritis) =====
        $stokKritis = DB::table('v_stok_kritis')->orderBy('stok')->get();

        // ===== Catatan untuk keputusan (aturan sederhana dari data) =====
        $catatan = [];
        if ($kpi['perubahan'] !== null) {
            $arah = $kpi['perubahan'] >= 0 ? 'naik' : 'turun';
            $catatan[] = "Omzet bulan ini {$arah} " . number_format(abs($kpi['perubahan']), 1, ',', '.')
                . '% dibanding periode yang sama bulan lalu.';
        }
        if ($perKategori->isNotEmpty() && $perKategori->sum('nilai') > 0) {
            $teratas = $perKategori->first();
            $porsi   = round($teratas->nilai / $perKategori->sum('nilai') * 100);
            $catatan[] = "Kategori {$teratas->kategori} menyumbang {$porsi}% penjualan 6 bulan terakhir.";
        }
        if ($stokKritis->isNotEmpty()) {
            $catatan[] = $stokKritis->count() . ' barang perlu restock: ' . $stokKritis->pluck('nama_barang')->join(', ') . '.';
        }
        $catatan[] = "{$kpi['porsiAnggota']}% transaksi bulan ini dilakukan oleh anggota koperasi.";

        return view('dashboard', compact('kpi', 'tren', 'perKategori', 'terlaris', 'stokKritis', 'catatan'));
    }
}