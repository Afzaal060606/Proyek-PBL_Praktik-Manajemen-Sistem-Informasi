@extends('layouts.app')
@section('title', 'Struk ' . $penjualan->id_penjualan)

@section('content')
<div class="page-head no-print">
    <p class="eyebrow">TPS · Struk penjualan</p>
    <h1 class="page-title num" style="font-size:1.8rem">{{ $penjualan->id_penjualan }}</h1>
</div>

@if ($stokKritis->isNotEmpty())
    <div class="alert alert-warning no-print">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        Stok menipis, perlu restock oleh Staf Gudang:
        @foreach ($stokKritis as $k)
            <strong>{{ $k->nama_barang }}</strong> (sisa <span class="num">{{ $k->stok }}</span>){{ $loop->last ? '.' : ',' }}
        @endforeach
    </div>
@endif

<div class="card struk">
    <div class="card-body">
        <div class="text-center mb-3">
            @if (file_exists(public_path('images/logo-struk.png')))
                <img src="{{ asset('images/logo-struk.png') }}" alt="" height="48" class="mb-2 d-none d-print-inline">
            @endif
            <div class="font-weight-bold" style="font-size:1.2rem">Koperasi Mahasiswa</div>
            <div class="small text-muted-sk">Toko ATK · SIKOMA</div>
        </div>

        <div class="struk-row small"><span>No.</span><span class="num">{{ $penjualan->id_penjualan }}</span></div>
        <div class="struk-row small"><span>Waktu</span><span class="num">{{ $penjualan->tanggal->format('d/m/Y H:i') }}</span></div>
        <div class="struk-row small"><span>Kasir</span><span>{{ $penjualan->kasir->nama }}</span></div>
        <div class="struk-row small">
            <span>Pembeli</span>
            <span>{{ $penjualan->anggota ? $penjualan->anggota->nama . ' (' . $penjualan->id_anggota . ')' : 'Umum' }}</span>
        </div>
        @if ($penjualan->status === 'dibatalkan')
            <div class="text-center mt-2"><span class="badge badge-danger">Dibatalkan</span></div>
        @endif

        <div class="struk-sep"></div>

        @foreach ($penjualan->detail as $d)
            <div class="mb-2">
                <div>{{ $d->barang->nama_barang }}</div>
                <div class="struk-row small text-muted-sk py-0">
                    <span class="num">{{ $d->qty }} × {{ rupiah($d->harga_satuan) }}</span>
                    <span class="num">{{ rupiah($d->subtotal) }}</span>
                </div>
            </div>
        @endforeach

        <div class="struk-sep"></div>

        <div class="struk-row font-weight-bold"><span>Total</span><span class="num">{{ rupiah($penjualan->total) }}</span></div>
        <div class="struk-row small"><span>Bayar ({{ $penjualan->metode_bayar }})</span><span class="num">{{ rupiah($penjualan->uang_diterima) }}</span></div>
        <div class="struk-row small"><span>Kembalian</span><span class="num">{{ rupiah($penjualan->kembalian) }}</span></div>

        <div class="struk-sep"></div>
        <p class="text-center small text-muted-sk mb-0">Terima kasih telah berbelanja di koperasi.</p>
    </div>
</div>

<div class="d-flex flex-wrap no-print mt-3" style="gap:.75rem">
    <button type="button" onclick="window.print()" class="btn btn-primary"><i class="fas fa-print mr-2"></i>Cetak struk</button>
    @if (auth()->user()->hasRole('kasir'))
        <a href="{{ route('penjualan.create') }}" class="btn btn-outline-light">Transaksi baru</a>
    @endif
    <a href="{{ route('penjualan.index') }}" class="btn btn-outline-light">Riwayat penjualan</a>
</div>
@endsection