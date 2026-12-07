# SIKOMA — Sistem Informasi Manajemen Koperasi Mahasiswa Terintegrasi

SIKOMA adalah sistem informasi manajemen untuk koperasi mahasiswa dengan dua unit usaha: **toko alat tulis kantor (ATK)** dan **simpan pinjam anggota**. Sistem ini mengintegrasikan empat jenis sistem informasi, yaitu **TPS, OAS, KMS, dan MIS**, sehingga data transaksi harian dapat diolah menjadi informasi untuk pengambilan keputusan pengurus koperasi.

Proyek ini dikembangkan sebagai tugas **Project Based Learning (PBL) mata kuliah Praktik Manajemen Sistem Informasi**, Program Studi Teknologi Informasi, Fakultas Teknik, Universitas Negeri Yogyakarta.

> **Status:** Tahap 2 — progres pengembangan ±50% (inti TPS penjualan dan MIS dashboard sudah berjalan).

---

## Daftar Isi

- [Latar Belakang](#latar-belakang)
- [Subsistem yang Diintegrasikan](#subsistem-yang-diintegrasikan)
- [Pengguna dan Hak Akses](#pengguna-dan-hak-akses)
- [Fitur yang Sudah Berjalan](#fitur-yang-sudah-berjalan)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Teknologi](#teknologi)
- [Struktur Folder](#struktur-folder)
- [Rancangan Database](#rancangan-database)
- [Alur TPS Penjualan](#alur-tps-penjualan)
- [Desain Antarmuka](#desain-antarmuka)
- [Akun Demo](#akun-demo)
- [Progres dan Rencana Lanjutan](#progres-dan-rencana-lanjutan)
- [Tim Pengembang](#tim-pengembang)

---

## Latar Belakang

Koperasi mahasiswa menjalankan banyak kegiatan sekaligus: melayani penjualan di toko, mencatat simpanan dan pinjaman anggota, mengarsipkan dokumen kepengurusan, serta menyusun laporan untuk Rapat Anggota Tahunan. Pencatatan yang terpisah-pisah menyebabkan data stok tidak sinkron, pengetahuan pengurus hilang saat pergantian periode, dan manajer kesulitan membaca kondisi koperasi secara cepat.

SIKOMA menyatukan seluruh proses tersebut dalam satu alur data: **setiap transaksi yang dicatat kasir langsung memperbarui stok, tersimpan sebagai jejak audit, dan terlihat di dashboard manajer.**

---

## Subsistem yang Diintegrasikan

| Subsistem | Peran di SIKOMA | Contoh |
|---|---|---|
| **TPS** — Transaction Processing System | Mencatat transaksi rutin harian | Penjualan, simpanan, pinjaman, pembelian stok |
| **OAS** — Office Automation System | Mengelola dokumen dan administrasi | Notulen, surat, perjanjian, jadwal rapat |
| **KMS** — Knowledge Management System | Menyimpan pengetahuan organisasi | SOP kasir, panduan simpan pinjam, *lesson learned* |
| **MIS** — Management Information System | Menyajikan laporan untuk keputusan | Tren omzet, kategori terlaris, stok kritis |

```mermaid
flowchart LR
    TPS["TPS<br/>Transaksi harian"] -->|data transaksi| MIS["MIS<br/>Dashboard manajer"]
    MIS -->|laporan bulanan| OAS["OAS<br/>Arsip dokumen"]
    MIS -->|temuan analisis| KMS["KMS<br/>Basis pengetahuan"]
    KMS -->|SOP| TPS
    TPS -->|perjanjian pinjaman| OAS
```

---

## Pengguna dan Hak Akses

Sistem menggunakan login berbasis peran (*role-based access control*). Setiap peran memiliki beranda dan menu yang berbeda.

| Peran | Tanggung jawab | Akses saat ini |
|---|---|---|
| **Admin** | Mengelola data master dan akun pengguna | Beranda ringkasan data master |
| **Kasir** | Mencatat transaksi penjualan | POS penjualan, struk, riwayat & pembatalan |
| **Manajer (Ketua)** | Mengambil keputusan berdasarkan laporan | Dashboard MIS, riwayat penjualan |
| **Staf Gudang** | Menjaga ketersediaan stok | Daftar stok kritis (notifikasi dari penjualan) |
| **Staf Simpan Pinjam** | Mengelola simpanan dan pinjaman | Kerangka modul (tahap final) |
| **Sekretaris** | Mengelola arsip dan jadwal | Kerangka modul (tahap final) |
| Anggota / Pembeli | Pelanggan koperasi (entitas eksternal) | Tidak login; menerima struk |
| Pemasok | Penyedia barang (entitas eksternal) | Tidak login; data dikelola Admin |

---

## Fitur yang Sudah Berjalan

**Autentikasi & keamanan**
- Login dengan username dan password (hash bcrypt), hanya untuk akun berstatus aktif
- Middleware `role` untuk membatasi halaman sesuai peran (akses tanpa izin ditolak dengan 403)
- Proteksi CSRF, regenerasi session setelah login, logout aman

**TPS — Penjualan**
- POS kasir: pencarian barang, keranjang, ubah jumlah, hapus item
- Harga otomatis menyesuaikan jenis pembeli (harga anggota / harga umum)
- Validasi stok saat barang dimasukkan dan dicek ulang saat pembayaran
- Pembayaran tunai (dengan perhitungan kembalian) dan transfer
- Penyimpanan transaksi dalam satu *database transaction* dengan penguncian baris stok
- Struk penjualan yang dapat dicetak
- Peringatan stok kritis setelah transaksi (diteruskan ke Staf Gudang)
- Riwayat penjualan dengan filter tanggal, nomor transaksi, dan status
- **Pembatalan transaksi** dengan alasan wajib: stok dikembalikan dan tercatat di `log_transaksi`

**MIS — Dashboard Manajer**
- KPI: omzet bulan ini (dibanding periode yang sama bulan lalu), jumlah transaksi, rata-rata per transaksi, porsi pembeli anggota
- Grafik tren omzet 6 bulan dan penjualan per kategori (Chart.js)
- Catatan keputusan yang dihasilkan otomatis dari data
- Tabel barang terlaris dan stok kritis

---

## Arsitektur Sistem

SIKOMA dibangun dengan pola **MVC (Model–View–Controller)** dari Laravel, ditambah **Service Layer** untuk memisahkan logika bisnis dari controller.

```mermaid
flowchart TB
    U["Pengguna (browser)"] --> R["Routes<br/>web.php + middleware auth/role"]
    R --> C["Controller<br/>Auth, Beranda, Penjualan, Dashboard"]
    C --> S["Service<br/>PenjualanService (logika TPS)"]
    C --> V["View<br/>Blade + AdminLTE"]
    S --> M["Model<br/>Eloquent ORM"]
    C --> M
    M --> DB[("MySQL / MariaDB<br/>18 tabel + 2 view")]
    V --> U
```

| Lapisan | Tanggung jawab |
|---|---|
| **Route + Middleware** | Menentukan URL dan siapa yang boleh mengaksesnya |
| **Controller** | Menerima request, memvalidasi input, memanggil service, mengembalikan view |
| **Service** | Aturan bisnis TPS: cek stok, harga anggota/umum, validasi pembayaran, pembatalan |
| **Model** | Representasi tabel dan relasi antar tabel |
| **View** | Tampilan antarmuka berbasis Blade + AdminLTE |

---

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12 (PHP 8.2) |
| Frontend | Blade, AdminLTE 3 (Bootstrap 4), Font Awesome 5 |
| Grafik | Chart.js 4 |
| Database | MySQL / MariaDB (XAMPP) |
| Tipografi | Plus Jakarta Sans, JetBrains Mono (angka) |
| Tools | VS Code, MySQL Workbench, Composer, Git & GitHub |
| Desain diagram | draw.io (BPMN, DFD, flowchart), MySQL Workbench (ERD) |

---

## Struktur Folder

```
sikoma/
├── app/
│   ├── Exceptions/
│   │   └── TransaksiException.php     # pelanggaran aturan bisnis TPS
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php      # login & logout
│   │   │   ├── BerandaController.php   # beranda per peran
│   │   │   ├── PenjualanController.php # TPS penjualan
│   │   │   └── DashboardController.php # MIS manajer
│   │   └── Middleware/
│   │       └── RoleMiddleware.php      # pembatasan akses per peran
│   ├── Models/                         # Pengguna, Role, Anggota, Barang, Penjualan, ...
│   ├── Services/
│   │   └── PenjualanService.php        # logika bisnis TPS
│   └── helpers.php                     # format Rupiah
├── database/
│   ├── migrations/                     # 18 tabel sesuai ERD + view MIS
│   └── seeders/                        # role, akun demo, master data, penjualan 6 bulan
├── public/css/sikoma.css               # tema SIKOMA Dark
├── resources/views/
│   ├── layouts/                        # kerangka halaman
│   ├── partials/                       # sidebar per peran, pesan notifikasi
│   ├── components/                     # komponen kartu statistik
│   ├── auth/                           # halaman login
│   ├── penjualan/                      # POS, struk, riwayat
│   ├── beranda.blade.php
│   └── dashboard.blade.php
└── routes/web.php
```

---

## Rancangan Database

Database terdiri dari **18 tabel** yang dikelompokkan sesuai subsistem, ditambah **2 view** untuk kebutuhan MIS. Semua tabel dibuat melalui Laravel migration, sehingga struktur database selalu sama di setiap komputer.

| Kelompok | Tabel |
|---|---|
| Master | `role`, `pengguna`, `anggota`, `pengurus`, `kategori_barang`, `barang`, `pemasok` |
| TPS | `penjualan`, `detail_penjualan`, `simpanan`, `pinjaman`, `angsuran`, `pembelian`, `detail_pembelian` |
| OAS | `dokumen`, `jadwal_rapat` |
| KMS | `pengetahuan` |
| Audit | `log_transaksi` |
| View MIS | `v_stok_kritis`, `v_penjualan_bulanan` |

Keputusan desain utama:
- **Normalisasi hingga 3NF** — relasi banyak-ke-banyak antara transaksi dan barang dipecah melalui tabel detail.
- **`harga_satuan` disimpan di detail transaksi** agar nota lama tetap mencatat harga saat transaksi terjadi.
- **Saldo simpanan tidak disimpan**, melainkan dihitung dari riwayat setoran dan penarikan.
- **MIS tidak memiliki tabel sendiri** — dashboard membaca langsung data TPS melalui query dan view.
- **`log_transaksi`** mencatat setiap transaksi baru dan pembatalan beserta alasannya.

---

## Alur TPS Penjualan

Implementasi mengikuti BPMN proses penjualan yang dirancang pada Tahap 1.

| Langkah BPMN | Implementasi |
|---|---|
| Pembeli memilih barang | Tabel barang dengan pencarian di halaman POS |
| Input barang & jumlah | Keranjang disimpan di *session* |
| ◆ Stok cukup? | `PenjualanService::tambahItem()` menolak jika jumlah melebihi stok |
| Harga anggota / umum | Ditentukan dari pilihan pembeli |
| ◆ Pembayaran sah? | `PenjualanService::bayar()` menolak jika uang kurang dari total |
| Catat transaksi & kurangi stok | Satu `DB::transaction()` dengan `lockForUpdate()` |
| Cetak struk | Halaman struk dengan tampilan cetak |
| ◆ Stok ≤ batas? | Peringatan stok kritis dari view `v_stok_kritis` |

---

## Desain Antarmuka

Antarmuka menggunakan tema **SIKOMA Dark** dengan pendekatan editorial:
- Latar gelap dengan **satu warna aksen biru** (`#2563EB`) untuk aksi utama
- Tipografi **Plus Jakarta Sans**, dan **JetBrains Mono** untuk nominal Rupiah, nomor transaksi, dan stok agar angka sejajar dan mudah dibaca
- Sudut membulat dan tombol berbentuk *pill*
- Warna status yang konsisten: hijau (selesai/aman), kuning (menipis), merah (habis/dibatalkan)
- Tanpa gradien dan dekorasi berlebih; setiap elemen memiliki fungsi

---

## Akun Demo

Semua akun menggunakan password **`password123`**.

| Username | Peran |
|---|---|
| `admin` | Admin |
| `kasir` | Kasir |
| `manajer` | Manajer (Ketua) |
| `gudang` | Staf Gudang |
| `stafsp` | Staf Simpan Pinjam |
| `sekretaris` | Sekretaris |

Data demo berisi 12 barang, 12 anggota, 3 pemasok, dan riwayat penjualan selama 6 bulan terakhir untuk mengisi grafik dashboard.

<details>
<summary>Menjalankan secara lokal</summary>

```bash
composer install
cp .env.example .env          # atur DB_CONNECTION=mysql dan DB_DATABASE=sikoma_app
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

</details>

---

## Progres dan Rencana Lanjutan

| Modul | Subsistem | Status |
|---|---|---|
| Analisis & desain (BPMN, DFD, flowchart, ERD, mockup) | — | ✅ Selesai (Tahap 1) |
| Database (migration + seeder) | — | ✅ Selesai |
| Login multi-peran & hak akses | — | ✅ Selesai |
| Penjualan: POS, struk, riwayat, pembatalan | TPS | ✅ Selesai |
| Dashboard manajer | MIS | ✅ Selesai |
| CRUD data barang, anggota, pemasok, pengguna | Master | 🔜 Tahap final |
| Simpanan anggota | TPS | 🔜 Tahap final |
| Pinjaman, angsuran, persetujuan manajer | TPS | 🔜 Tahap final |
| Pembelian stok dari pemasok | TPS | 🔜 Tahap final |
| Arsip dokumen & jadwal rapat | OAS | 🔜 Tahap final |
| Basis pengetahuan (SOP, FAQ, *lesson learned*) | KMS | 🔜 Tahap final |
| Ekspor laporan PDF | MIS | 🔜 Tahap final |

---

## Tim Pengembang

| Nama | Peran |
|---|---|
| Afzaal | Arsitektur sistem dan pengembangan source code |
| Muhammad Dzaki Pranaja | Dokumentasi dan video presentasi |

Program Studi Teknologi Informasi · Fakultas Teknik · Universitas Negeri Yogyakarta · 2026
