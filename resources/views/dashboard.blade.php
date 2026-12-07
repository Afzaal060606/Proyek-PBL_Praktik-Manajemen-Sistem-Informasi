@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <p class="eyebrow">MIS · Laporan manajerial</p>
    <h1 class="page-title">Dashboard</h1>
    <p class="page-sub">Data per {{ now()->translatedFormat('d F Y') }} · sumber: transaksi TPS penjualan</p>
</div>

{{-- KPI --}}
<div class="row">
    <div class="col-md-6 col-xl-3 mb-3">
        <x-stat label="Omzet bulan ini" :value="rupiah($kpi['omzet'])"
                :hint="$kpi['perubahan'] === null ? 'Belum ada pembanding' : ($kpi['perubahan'] >= 0 ? '+' : '') . number_format($kpi['perubahan'], 1, ',', '.') . '% vs periode sama bulan lalu'" />
    </div>
    <div class="col-md-6 col-xl-3 mb-3">
        <x-stat label="Transaksi bulan ini" :value="$kpi['transaksi']" />
    </div>
    <div class="col-md-6 col-xl-3 mb-3">
        <x-stat label="Rata-rata per transaksi" :value="rupiah($kpi['rataRata'])" />
    </div>
    <div class="col-md-6 col-xl-3 mb-3">
        <x-stat label="Porsi pembeli anggota" :value="$kpi['porsiAnggota'] . '%'" hint="Dari seluruh transaksi bulan ini" />
    </div>
</div>

{{-- Grafik --}}
<div class="row">
    <div class="col-lg-8 mb-3">
        <div class="card h-100">
            <div class="card-header"><span class="section-title mb-0">Tren omzet 6 bulan</span></div>
            <div class="card-body"><div style="height:300px"><canvas id="chartTren" aria-label="Grafik tren omzet 6 bulan" role="img"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-header"><span class="section-title mb-0">Penjualan per kategori</span></div>
            <div class="card-body"><div style="height:300px"><canvas id="chartKategori" aria-label="Grafik penjualan per kategori" role="img"></canvas></div></div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Catatan keputusan + terlaris --}}
    <div class="col-lg-6 mb-3">
        <div class="card mb-3">
            <div class="card-header"><span class="section-title mb-0">Catatan untuk keputusan</span></div>
            <div class="card-body">
                <ul class="catatan mb-0">
                    @foreach ($catatan as $c)
                        <li>{{ $c }}</li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="section-title mb-0">Barang terlaris bulan ini</span></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="pl-4">Barang</th><th class="text-right">Terjual</th><th class="text-right pr-4">Omzet</th></tr></thead>
                    <tbody>
                    @forelse ($terlaris as $t)
                        <tr>
                            <td class="pl-4">{{ $t->nama_barang }}</td>
                            <td class="text-right num">{{ $t->qty }}</td>
                            <td class="text-right num pr-4">{{ rupiah($t->omzet) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted-sk py-4">Belum ada penjualan bulan ini.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Stok kritis --}}
    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header"><span class="section-title mb-0">Stok kritis</span></div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th class="pl-4">Barang</th><th class="text-right">Stok</th><th class="text-right">Minimum</th><th class="pr-4">Status</th></tr></thead>
                    <tbody>
                    @forelse ($stokKritis as $s)
                        <tr>
                            <td class="pl-4">{{ $s->nama_barang }}</td>
                            <td class="text-right num">{{ $s->stok }}</td>
                            <td class="text-right num">{{ $s->stok_minimum }}</td>
                            <td class="pr-4">
                                <span class="badge {{ $s->status_stok === 'habis' ? 'badge-danger' : 'badge-warning' }}">{{ ucfirst($s->status_stok) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted-sk py-4">Semua stok aman.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Tema grafik mengikuti SIKOMA Dark
    Chart.defaults.color       = '#8E8E95';
    Chart.defaults.borderColor = '#26262B';
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    const rupiah      = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
    const tren        = @json($tren);
    const perKategori = @json($perKategori);

    // Grafik garis: tren omzet 6 bulan
    new Chart(document.getElementById('chartTren'), {
        type: 'line',
        data: {
            labels: tren.map(t => t.label),
            datasets: [{
                label: 'Omzet',
                data: tren.map(t => t.nilai),
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37, 99, 235, .12)',
                fill: true,
                tension: .35,
                pointRadius: 4,
                pointBackgroundColor: '#2563EB',
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: c => rupiah(c.parsed.y) } },
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v / 1000).toLocaleString('id-ID') + 'rb' } },
                x: { grid: { display: false } },
            },
        },
    });

    // Grafik donat: penjualan per kategori (gradasi satu warna biru)
    new Chart(document.getElementById('chartKategori'), {
        type: 'doughnut',
        data: {
            labels: perKategori.map(k => k.kategori),
            datasets: [{
                data: perKategori.map(k => Number(k.nilai)),
                backgroundColor: ['#2563EB', '#60A5FA', '#BFDBFE', '#3F3F46'],
                borderColor: '#131315',
                borderWidth: 3,
            }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14 } },
                tooltip: { callbacks: { label: c => c.label + ': ' + rupiah(c.parsed) } },
            },
        },
    });
</script>
@endpush