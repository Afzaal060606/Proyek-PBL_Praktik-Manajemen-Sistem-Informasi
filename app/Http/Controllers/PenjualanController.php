<?php

namespace App\Http\Controllers;

use App\Exceptions\TransaksiException;
use App\Models\Anggota;
use App\Models\Barang;
use App\Models\Penjualan;
use App\Services\PenjualanService;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    // Service di-inject otomatis oleh Laravel (dependency injection)
    public function __construct(private PenjualanService $service)
    {
    }

    /** Halaman POS */
    public function create()
    {
        $barang    = Barang::orderBy('nama_barang')->get();
        $anggota   = Anggota::where('status', 'aktif')->orderBy('nama')->get();
        $ringkasan = $this->service->ringkasan();

        return view('penjualan.create', compact('barang', 'anggota', 'ringkasan'));
    }

    public function tambahItem(Request $request)
    {
        $data = $request->validate([
            'id_barang' => 'required|string',
            'qty'       => 'nullable|integer|min:1',
        ]);

        return $this->jalankan(fn () => $this->service->tambahItem($data['id_barang'], $data['qty'] ?? 1));
    }

    public function ubahQty(Request $request, string $idBarang)
    {
        $data = $request->validate(['qty' => 'required|integer|min:0']);

        return $this->jalankan(fn () => $this->service->ubahQty($idBarang, $data['qty']));
    }

    public function hapusItem(string $idBarang)
    {
        $this->service->hapusItem($idBarang);

        return back();
    }

    public function setPembeli(Request $request)
    {
        $data = $request->validate(['id_anggota' => 'nullable|string']);

        return $this->jalankan(fn () => $this->service->setPembeli($data['id_anggota'] ?? null));
    }

    public function kosongkan()
    {
        $this->service->kosongkan();

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    /** Simpan transaksi (bayar) */
    public function store(Request $request)
    {
        $data = $request->validate([
            'metode_bayar'  => 'required|in:tunai,transfer',
            'uang_diterima' => 'nullable|required_if:metode_bayar,tunai|numeric|min:0',
        ], [
            'uang_diterima.required_if' => 'Uang diterima wajib diisi untuk pembayaran tunai.',
        ]);

        try {
            $penjualan = $this->service->bayar(
                $data['metode_bayar'],
                isset($data['uang_diterima']) ? (float) $data['uang_diterima'] : null,
                auth()->id()
            );
        } catch (TransaksiException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('penjualan.show', $penjualan)->with('success', 'Transaksi berhasil disimpan.');
    }

    /** Struk */
    public function show(Penjualan $penjualan)
    {
        $penjualan->load(['detail.barang', 'anggota', 'kasir']);
        $stokKritis = $penjualan->status === 'selesai'
            ? $this->service->stokKritisDari($penjualan)
            : collect();

        return view('penjualan.show', compact('penjualan', 'stokKritis'));
    }

    /** Riwayat penjualan + filter */
    public function index(Request $request)
    {
        $query = Penjualan::with('anggota')->orderByDesc('tanggal');

        if ($request->filled('cari')) {
            $query->where('id_penjualan', 'like', '%' . $request->cari . '%');
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->sampai);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penjualan = $query->paginate(15)->withQueryString();

        return view('penjualan.index', compact('penjualan'));
    }

    /** Update TPS: batalkan transaksi */
    public function batal(Request $request, Penjualan $penjualan)
    {
        $data = $request->validate([
            'alasan' => 'required|string|min:5|max:255',
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min'      => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        return $this->jalankan(
            fn () => $this->service->batal($penjualan, auth()->id(), $data['alasan']),
            "Transaksi {$penjualan->id_penjualan} dibatalkan, stok dikembalikan."
        );
    }

    /** Jalankan aksi service; jika melanggar aturan bisnis, kembali dengan pesan error */
    private function jalankan(callable $aksi, ?string $pesanSukses = null)
    {
        try {
            $aksi();
        } catch (TransaksiException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', $pesanSukses);
    }
}