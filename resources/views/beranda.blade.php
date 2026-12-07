@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="page-head">
    <p class="eyebrow">Beranda · {{ auth()->user()->labelRole() }}</p>
    <h1 class="page-title">{{ $salam }}, {{ \Illuminate\Support\Str::before(auth()->user()->nama, ' ') }}.</h1>
    <p class="page-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
</div>

@switch($role)

    @case('kasir')
        <div class="row">
            <div class="col-md-4 mb-3"><x-stat label="Transaksi hari ini" :value="$data['trxHariIni']" /></div>
            <div class="col-md-4 mb-3"><x-stat label="Omzet hari ini" :value="rupiah($data['omzetHariIni'])" /></div>
        </div>
        <div class="card mt-2">
            <div class="card-body cta-card">
                <div>
                    <p class="eyebrow">TPS · Penjualan</p>
                    <p class="cta-title">Layani pembeli berikutnya.</p>
                </div>
                @if (Route::has('penjualan.create'))
                    <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-cash-register mr-2"></i>Transaksi baru
                    </a>
                @endif
            </div>
        </div>
        @break

    @case('manajer')
        <div class="row">
            <div class="col-md-4 mb-3"><x-stat label="Omzet bulan ini" :value="rupiah($data['omzetBulanIni'])" /></div>
            <div class="col-md-4 mb-3"><x-stat label="Transaksi bulan ini" :value="$data['trxBulanIni']" /></div>
            <div class="col-md-4 mb-3"><x-stat label="Barang stok kritis" :value="$data['stokKritis']" hint="Stok di bawah batas minimum" /></div>
        </div>
        @if (Route::has('dashboard'))
            <div class="card mt-2">
                <div class="card-body cta-card">
                    <div>
                        <p class="eyebrow">MIS · Laporan manajerial</p>
                        <p class="cta-title">Lihat tren dan ambil keputusan.</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-chart-line mr-2"></i>Buka dashboard
                    </a>
                </div>
            </div>
        @endif
        @break

    @case('admin')
        <div class="row">
            <div class="col-md-3 mb-3"><x-stat label="Anggota aktif" :value="$data['anggota']" /></div>
            <div class="col-md-3 mb-3"><x-stat label="Jenis barang" :value="$data['barang']" /></div>
            <div class="col-md-3 mb-3"><x-stat label="Pemasok" :value="$data['pemasok']" /></div>
            <div class="col-md-3 mb-3"><x-stat label="Akun pengguna" :value="$data['pengguna']" /></div>
        </div>
        @break

    @case('staf_gudang')
        <div class="row">
            <div class="col-md-4 mb-3">
                <x-stat label="Barang perlu restock" :value="$data['stokKritis']->count()" hint="Notifikasi dari proses penjualan" />
            </div>
        </div>
        <div class="card mt-2">
            <div class="card-header"><span class="section-title mb-0">Stok kritis</span></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr><th class="pl-4">Kode</th><th>Barang</th><th class="text-right">Stok</th><th class="text-right">Minimum</th><th class="pr-4">Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($data['stokKritis'] as $b)
                            <tr>
                                <td class="pl-4 num">{{ $b->id_barang }}</td>
                                <td>{{ $b->nama_barang }}</td>
                                <td class="text-right num">{{ $b->stok }}</td>
                                <td class="text-right num">{{ $b->stok_minimum }}</td>
                                <td class="pr-4">
                                    <span class="badge {{ $b->status_stok === 'habis' ? 'badge-danger' : 'badge-warning' }}">
                                        {{ ucfirst($b->status_stok) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted-sk py-4">Semua stok aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @break

    @default
        @php
            $modul = $role === 'staf_sp'
                ? [['fa-piggy-bank', 'Simpanan', 'Setoran dan penarikan simpanan pokok, wajib, dan sukarela.'],
                   ['fa-hand-holding-usd', 'Pinjaman', 'Pengajuan, persetujuan, dan angsuran pinjaman anggota.']]
                : [['fa-folder-open', 'Arsip Dokumen', 'Notulen, surat, perjanjian, dan laporan bulanan.'],
                   ['fa-calendar-alt', 'Jadwal Rapat', 'Rapat pengurus dan Rapat Anggota Tahunan.']];
        @endphp
        <div class="row">
            @foreach ($modul as [$ikon, $judul, $desk])
                <div class="col-md-6 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <i class="fas {{ $ikon }} fa-lg mb-3" style="color: var(--sk-primary)"></i>
                            <p class="section-title mb-1">{{ $judul }}</p>
                            <p class="text-muted-sk mb-3">{{ $desk }}</p>
                            <span class="badge badge-soon">Tahap final</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
@endswitch
@endsection