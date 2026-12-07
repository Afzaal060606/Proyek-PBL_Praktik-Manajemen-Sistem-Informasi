@extends('layouts.app')
@section('title', 'Penjualan')

@section('content')
<div class="page-head">
    <p class="eyebrow">TPS · Penjualan</p>
    <h1 class="page-title">Transaksi baru</h1>
</div>

<div class="row">
    {{-- KIRI: daftar barang --}}
    <div class="col-lg-7 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between" style="gap:1rem">
                <span class="section-title mb-0">Pilih barang</span>
                <input type="search" id="cariBarang" class="form-control" style="max-width:260px" placeholder="Cari nama atau kode…">
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0" id="tabelBarang">
                    <thead>
                        <tr>
                            <th class="pl-4">Barang</th>
                            <th class="text-right">Harga umum</th>
                            <th class="text-right">Harga anggota</th>
                            <th class="text-right">Stok</th>
                            <th class="pr-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($barang as $b)
                        <tr data-cari="{{ strtolower($b->id_barang . ' ' . $b->nama_barang) }}">
                            <td class="pl-4">
                                <div class="font-weight-bold">{{ $b->nama_barang }}</div>
                                <div class="num small text-muted-sk">{{ $b->id_barang }}</div>
                            </td>
                            <td class="text-right num">{{ rupiah($b->harga_umum) }}</td>
                            <td class="text-right num">{{ rupiah($b->harga_anggota) }}</td>
                            <td class="text-right">
                                @if ($b->stok == 0)
                                    <span class="badge badge-danger">Habis</span>
                                @elseif ($b->stok <= $b->stok_minimum)
                                    <span class="badge badge-warning num">{{ $b->stok }}</span>
                                @else
                                    <span class="num">{{ $b->stok }}</span>
                                @endif
                            </td>
                            <td class="pr-4 text-right">
                                <form method="POST" action="{{ route('penjualan.keranjang.tambah') }}">
                                    @csrf
                                    <input type="hidden" name="id_barang" value="{{ $b->id_barang }}">
                                    <button type="submit" class="btn btn-primary btn-sm" @disabled($b->stok == 0)
                                            aria-label="Tambah {{ $b->nama_barang }}">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- KANAN: pembeli, keranjang, pembayaran --}}
    <div class="col-lg-5 mb-4">
        <div class="card mb-3">
            <div class="card-body">
                <p class="section-title mb-2">Pembeli</p>
                <form method="POST" action="{{ route('penjualan.pembeli') }}">
                    @csrf
                    <select name="id_anggota" class="custom-select" onchange="this.form.submit()">
                        <option value="">Umum (bukan anggota)</option>
                        @foreach ($anggota as $a)
                            <option value="{{ $a->id_anggota }}" @selected($ringkasan['anggota']?->id_anggota === $a->id_anggota)>
                                {{ $a->id_anggota }} — {{ $a->nama }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <p class="small text-muted-sk mt-2 mb-0">
                    {{ $ringkasan['anggota'] ? 'Harga anggota diterapkan.' : 'Harga umum diterapkan.' }}
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span class="section-title mb-0">Keranjang</span>
                @if ($ringkasan['items']->isNotEmpty())
                    <form method="POST" action="{{ route('penjualan.keranjang.kosongkan') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Kosongkan</button>
                    </form>
                @endif
            </div>
            <div class="card-body">
                @forelse ($ringkasan['items'] as $item)
                    <div class="cart-row">
                        <div>
                            <div class="font-weight-bold">{{ $item->nama }}</div>
                            <div class="num small text-muted-sk">{{ rupiah($item->harga) }}</div>
                        </div>
                        <form method="POST" action="{{ route('penjualan.keranjang.ubah', $item->id_barang) }}">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" value="{{ $item->qty }}" min="0" max="{{ $item->stok }}"
                                   class="form-control num qty-input" onchange="this.form.submit()" aria-label="Jumlah {{ $item->nama }}">
                        </form>
                        <div class="num text-right">{{ rupiah($item->subtotal) }}</div>
                        <form method="POST" action="{{ route('penjualan.keranjang.hapus', $item->id_barang) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-icon" aria-label="Hapus {{ $item->nama }}"><i class="fas fa-times"></i></button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted-sk mb-0">Keranjang kosong. Pilih barang di sebelah kiri.</p>
                @endforelse

                <div class="cart-total">
                    <span>Total</span>
                    <span class="num" id="total" data-total="{{ $ringkasan['total'] }}">{{ rupiah($ringkasan['total']) }}</span>
                </div>

                <form method="POST" action="{{ route('penjualan.store') }}" class="mt-3">
                    @csrf
                    <label class="d-block">Metode bayar</label>
                    <div class="d-flex mb-3" style="gap:1.5rem">
                        <div class="custom-control custom-radio">
                            <input type="radio" id="tunai" name="metode_bayar" value="tunai" class="custom-control-input"
                                   @checked(old('metode_bayar', 'tunai') === 'tunai')>
                            <label class="custom-control-label" for="tunai">Tunai</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input type="radio" id="transfer" name="metode_bayar" value="transfer" class="custom-control-input"
                                   @checked(old('metode_bayar') === 'transfer')>
                            <label class="custom-control-label" for="transfer">Transfer</label>
                        </div>
                    </div>

                    <div class="form-group" id="grupUang">
                        <label for="uang_diterima">Uang diterima</label>
                        <input type="number" name="uang_diterima" id="uang_diterima" class="form-control num"
                               min="0" step="500" value="{{ old('uang_diterima') }}" placeholder="0">
                        <p class="small text-muted-sk mt-2 mb-0">Kembalian: <span class="num" id="kembalian">Rp 0</span></p>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg" @disabled($ringkasan['items']->isEmpty())>
                        <i class="fas fa-receipt mr-2"></i>Simpan &amp; cetak struk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Cari barang di tabel (filter di browser)
    document.getElementById('cariBarang').addEventListener('input', function () {
        const kata = this.value.toLowerCase();
        document.querySelectorAll('#tabelBarang tbody tr').forEach(function (tr) {
            tr.style.display = tr.dataset.cari.includes(kata) ? '' : 'none';
        });
    });

    // Pratinjau kembalian & sembunyikan input uang saat transfer
    const total     = Number(document.getElementById('total').dataset.total);
    const uang      = document.getElementById('uang_diterima');
    const kembalian = document.getElementById('kembalian');
    const grupUang  = document.getElementById('grupUang');
    const rupiah    = n => 'Rp ' + n.toLocaleString('id-ID');

    function hitungKembalian() {
        const selisih = Number(uang.value || 0) - total;
        kembalian.textContent = selisih < 0 ? 'kurang ' + rupiah(-selisih) : rupiah(selisih);
        kembalian.classList.toggle('text-danger', selisih < 0);
    }

    function aturMetode() {
        grupUang.style.display = document.getElementById('transfer').checked ? 'none' : '';
    }

    uang.addEventListener('input', hitungKembalian);
    document.querySelectorAll('input[name="metode_bayar"]').forEach(r => r.addEventListener('change', aturMetode));
    hitungKembalian();
    aturMetode();
</script>
@endpush