@php
    $role = auth()->user()->role->nama_role;

    // route = null  -> modul tahap final (ditampilkan nonaktif "Segera")
    $menu = [
        ['group' => 'Utama',       'label' => 'Beranda',           'icon' => 'fa-home',             'route' => 'beranda',          'roles' => ['*']],
        ['group' => 'MIS',         'label' => 'Dashboard',         'icon' => 'fa-chart-line',       'route' => 'dashboard',        'roles' => ['manajer']],
        ['group' => 'TPS',         'label' => 'Penjualan (POS)',   'icon' => 'fa-cash-register',    'route' => 'penjualan.create', 'roles' => ['kasir']],
        ['group' => 'TPS',         'label' => 'Riwayat Penjualan', 'icon' => 'fa-receipt',          'route' => 'penjualan.index',  'roles' => ['kasir', 'manajer']],
        ['group' => 'TPS',         'label' => 'Simpanan',          'icon' => 'fa-piggy-bank',       'route' => null,               'roles' => ['staf_sp']],
        ['group' => 'TPS',         'label' => 'Pinjaman',          'icon' => 'fa-hand-holding-usd', 'route' => null,               'roles' => ['staf_sp', 'manajer']],
        ['group' => 'TPS',         'label' => 'Pembelian Stok',    'icon' => 'fa-truck-loading',    'route' => null,               'roles' => ['staf_gudang']],
        ['group' => 'Master Data', 'label' => 'Data Barang',       'icon' => 'fa-box',              'route' => 'barang.index',     'roles' => ['admin', 'staf_gudang']],
        ['group' => 'Master Data', 'label' => 'Data Anggota',      'icon' => 'fa-users',            'route' => 'anggota.index',    'roles' => ['admin']],
        ['group' => 'OAS & KMS',   'label' => 'Arsip Dokumen',     'icon' => 'fa-folder-open',      'route' => null,               'roles' => ['sekretaris', 'manajer']],
        ['group' => 'OAS & KMS',   'label' => 'Basis Pengetahuan', 'icon' => 'fa-book-open',        'route' => null,               'roles' => ['*']],
    ];

    $tampil = collect($menu)
        ->filter(fn ($m) => in_array('*', $m['roles']) || in_array($role, $m['roles']))
        ->filter(fn ($m) => $m['route'] === null || \Illuminate\Support\Facades\Route::has($m['route']))
        ->groupBy('group');
@endphp

<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
        @foreach ($tampil as $group => $items)
            <li class="nav-header">{{ $group }}</li>
            @foreach ($items as $m)
                <li class="nav-item">
                    @if ($m['route'])
                        <a href="{{ route($m['route']) }}" class="nav-link {{ request()->routeIs($m['route']) ? 'active' : '' }}">
                            <i class="nav-icon fas {{ $m['icon'] }}"></i>
                            <p>{{ $m['label'] }}</p>
                        </a>
                    @else
                        <a href="#" class="nav-link nav-link-soon" tabindex="-1" aria-disabled="true">
                            <i class="nav-icon fas {{ $m['icon'] }}"></i>
                            <p>{{ $m['label'] }} <span class="badge badge-soon right">Segera</span></p>
                        </a>
                    @endif
                </li>
            @endforeach
        @endforeach
    </ul>
</nav>