<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role->nama_role;

        $jam = now()->hour;
        $salam = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default   => 'Selamat malam',
        };

        $selesai = fn () => DB::table('penjualan')->where('status', 'selesai');

        $data = match ($role) {
            'admin' => [
                'anggota'  => DB::table('anggota')->where('status', 'aktif')->count(),
                'barang'   => DB::table('barang')->count(),
                'pemasok'  => DB::table('pemasok')->count(),
                'pengguna' => DB::table('pengguna')->where('status', 'aktif')->count(),
            ],
            'kasir' => [
                'trxHariIni'   => $selesai()->whereDate('tanggal', today())->count(),
                'omzetHariIni' => $selesai()->whereDate('tanggal', today())->sum('total'),
            ],
            'manajer' => [
                'omzetBulanIni' => $selesai()->whereYear('tanggal', now()->year)->whereMonth('tanggal', now()->month)->sum('total'),
                'trxBulanIni'   => $selesai()->whereYear('tanggal', now()->year)->whereMonth('tanggal', now()->month)->count(),
                'stokKritis'    => DB::table('v_stok_kritis')->count(),
            ],
            'staf_gudang' => [
                'stokKritis' => DB::table('v_stok_kritis')->orderBy('stok')->get(),
            ],
            default => [],
        };

        return view('beranda', compact('role', 'salam', 'data'));
    }
}