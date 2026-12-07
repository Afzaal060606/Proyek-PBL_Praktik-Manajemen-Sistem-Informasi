<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · SIKOMA</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/sikoma.css') }}">
</head>
<body class="dark-mode login-body">
<div class="login-split">

    {{-- Panel kiri: identitas sistem --}}
    <section class="login-hero"
        @if (file_exists(public_path('images/login-hero.jpg')))
            style="background-image: url('{{ asset('images/login-hero.jpg') }}')"
        @endif>
        <div class="login-hero-inner">
            <div class="brand-row">
                @if (file_exists(public_path('images/logo-mark.svg')))
                    <img src="{{ asset('images/logo-mark.svg') }}" alt="Logo SIKOMA" height="32">
                @else
                    <span class="brand-mark"><i class="fas fa-store"></i></span>
                @endif
                SIKOMA
            </div>

            <div>
                <p class="eyebrow mb-3">Sistem Informasi Manajemen Koperasi Mahasiswa</p>
                <h1 class="hero-title">Satu sistem untuk toko,<br>simpanan, dan keputusan.</h1>
                <p class="hero-sub">Transaksi kasir, arsip pengurus, pengetahuan koperasi, dan laporan manajer terhubung dalam satu alur data.</p>
            </div>

            <ul class="hero-points">
                <li><span class="num">TPS</span>Transaksi harian</li>
                <li><span class="num">OAS</span>Arsip &amp; jadwal</li>
                <li><span class="num">KMS</span>SOP &amp; pengetahuan</li>
                <li><span class="num">MIS</span>Laporan manajer</li>
            </ul>
        </div>
    </section>

    {{-- Panel kanan: form login --}}
    <section class="login-panel">
        <div class="login-card">
            <h2 class="login-title">Masuk</h2>
            <p class="text-muted-sk mb-4">Gunakan akun pengurus yang diberikan Admin.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}" novalidate>
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           autocomplete="username" autofocus>
                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-password">
                        <input id="password" name="password" type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               autocomplete="current-password">
                        <button type="button" class="btn-reveal" id="togglePassword" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="custom-control custom-checkbox mb-4">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
            </form>

            <p class="login-foot">
                Akun demo: admin · kasir · manajer · stafsp · gudang · sekretaris<br>
                Password: <span class="num">password123</span>
            </p>
        </div>
    </section>

</div>

<script>
    // Tombol mata: tampilkan / sembunyikan password
    document.getElementById('togglePassword').addEventListener('click', function () {
        const input = document.getElementById('password');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        this.querySelector('i').className = tampil ? 'fas fa-eye-slash' : 'fas fa-eye';
        this.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
    });
</script>
</body>
</html>