@extends('layouts.app')
@section('title', 'Riwayat Penjualan')

@section('content')
<div class="page-head">
    <p class="eyebrow">TPS · Penjualan</p>
    <h1 class="page-title">Riwayat penjualan</h1>
</div>

<form method="GET" class="card mb-3">
    <div class="card-body">
        <div class="form-row align-items-end">
            <div class="col-md-3 mb-2">
                <label for="cari">No. transaksi</label>
                <input id="cari" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="TRX-…">
            </div>
            <div class="col-md-2 mb-2">
                <label for="dari">Dari</label>
                <input id="dari" type="date" name="dari" value="{{ request('dari') }}" class="form-control">
            </div>
            <div class="col-md-2 mb-2">
                <label for="sampai">Sampai</label>
                <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
            </div>
            <div class="col-md-2 mb-2">
                <label for="status">Status</label>
                <select id="status" name="status" class="custom-select">
                    <option value="">Semua</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3 mb-2 d-flex" style="gap:.5rem">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-outline-light">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="pl-4">No. transaksi</th>
                    <th>Waktu</th>
                    <th>Pembeli</th>
                    <th>Metode</th>
                    <th class="text-right">Total</th>
                    <th>Status</th>
                    <th class="pr-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($penjualan as $p)
                <tr>
                    <td class="pl-4 num">{{ $p->id_penjualan }}</td>
                    <td class="num small">{{ $p->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $p->anggota?->nama ?? 'Umum' }}</td>
                    <td>{{ ucfirst($p->metode_bayar) }}</td>
                    <td class="text-right num">{{ rupiah($p->total) }}</td>
                    <td>
                        <span class="badge {{ $p->status === 'selesai' ? 'badge-success' : 'badge-danger' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="pr-4 text-right text-nowrap">
                        <a href="{{ route('penjualan.show', $p) }}" class="btn btn-outline-light btn-sm">Struk</a>
                        @if ($p->status === 'selesai')
                            <button type="button" class="btn btn-outline-light btn-sm btn-batal"
                                    data-id="{{ $p->id_penjualan }}" data-action="{{ route('penjualan.batal', $p) }}">
                                Batalkan
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted-sk py-4">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $penjualan->links() }}</div>

{{-- Modal konfirmasi pembatalan --}}
<div class="modal fade" id="modalBatal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formBatal">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Batalkan <span class="num" id="batalId"></span>?</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">&times;</button>
                </div>
                <div class="modal-body">
                    <p class="text-muted-sk">Stok barang akan dikembalikan dan pembatalan tercatat di log transaksi.</p>
                    <label for="alasan">Alasan pembatalan</label>
                    <textarea name="alasan" id="alasan" rows="3" class="form-control" style="height:auto" required minlength="5"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-danger">Ya, batalkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('.btn-batal').on('click', function () {
        $('#formBatal').attr('action', $(this).data('action'));
        $('#batalId').text($(this).data('id'));
        $('#alasan').val('');
        $('#modalBatal').modal('show');
    });
</script>
@endpush