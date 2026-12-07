# Panduan Menjalankan SIKOMA di Laptop Lain

Panduan ini untuk menjalankan proyek **SIKOMA** dari repository GitHub di laptop Windows. Waktu yang dibutuhkan sekitar 15–20 menit.

---

## 1. Persiapan (cukup sekali)

| Aplikasi | Versi | Cek di terminal | Unduh |
|---|---|---|---|
| XAMPP | PHP **8.2 ke atas** | `php -v` | apachefriends.org |
| Composer | 2.x | `composer -V` | getcomposer.org |
| Git | terbaru | `git --version` | git-scm.com |
| MySQL Workbench | opsional | — | dev.mysql.com |

Kalau `php -v` tidak dikenali, tambahkan `C:\xampp\php` ke **Environment Variables → Path**, lalu tutup dan buka lagi terminal.

Pastikan **internet menyala** saat menjalankan aplikasi, karena tampilan (AdminLTE, font, ikon, Chart.js) dimuat dari CDN.

---

## 2. Nyalakan MySQL

Buka **XAMPP Control Panel**, lalu klik **Start** pada **MySQL**. Apache tidak perlu dinyalakan.

---

## 3. Clone repository

Buka terminal (CMD/PowerShell) di folder tujuan, misalnya `C:\xampp\htdocs`:

```bash
git clone https://github.com/USERNAME/sikoma.git
cd sikoma
```

Ganti `USERNAME` dengan akun GitHub pemilik repo. Kalau repo **private**, pastikan sudah diundang sebagai *collaborator* dan sudah menerima undangannya.

---

## 4. Install dependency

```bash
composer install
```

Folder `vendor/` akan terbentuk. Proses ini butuh internet dan bisa memakan waktu 2–5 menit.

---

## 5. Buat file `.env`

**CMD:**
```bash
copy .env.example .env
```

**PowerShell:**
```powershell
Copy-Item .env.example .env
```

Lalu buat application key:

```bash
php artisan key:generate
```

---

## 6. Buat database

Buka **MySQL Workbench** (atau phpMyAdmin), lalu jalankan:

```sql
CREATE DATABASE sikoma_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## 7. Atur koneksi database di `.env`

Buka file `.env` di VS Code. Laravel 12 secara bawaan memakai SQLite, jadi ubah bagian database menjadi seperti ini (hapus tanda `#` di depan baris DB):

```env
APP_NAME=SIKOMA
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sikoma_app
DB_USERNAME=root
DB_PASSWORD=
```

`DB_PASSWORD` dikosongkan kalau MySQL XAMPP belum pernah diberi password.

---

## 8. Buat tabel dan isi data demo

```bash
php artisan migrate:fresh --seed
```

Perintah ini membuat **18 tabel + 2 view** sesuai ERD, lalu mengisi data demo: 6 akun, 12 barang, 12 anggota, 3 pemasok, dan riwayat penjualan 6 bulan.

---

## 9. Jalankan aplikasi

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser.

---

## 10. Akun demo

Semua akun memakai password **`password123`**.

| Username | Peran | Yang bisa dicoba |
|---|---|---|
| `kasir` | Kasir | POS penjualan, struk, riwayat, pembatalan |
| `manajer` | Manajer | Dashboard MIS, riwayat penjualan |
| `gudang` | Staf Gudang | Daftar stok kritis |
| `admin` | Admin | Ringkasan data master |
| `stafsp` | Staf Simpan Pinjam | Kerangka modul tahap final |
| `sekretaris` | Sekretaris | Kerangka modul tahap final |

### Skenario demo singkat (untuk video)

1. Login **kasir** → **Penjualan (POS)**.
2. Pilih pembeli **AGT-0001**, tambah **Buku Tulis ×3** dan **Pulpen ×2** → total **Rp 17.000**.
3. Coba bayar **Rp 15.000** → ditolak ("Pembayaran tidak sah").
4. Bayar **Rp 20.000** → struk muncul, kembalian **Rp 3.000**, ada peringatan **stok pulpen menipis**.
5. Buka **Riwayat** → **Batalkan** transaksi tadi dengan alasan → stok kembali.
6. Logout, login **manajer** → **Dashboard** → omzet dan transaksi bulan ini ikut berubah (bukti integrasi TPS → MIS).
7. Login **gudang** → beranda menampilkan stok kritis.

---

## 11. Mengambil pembaruan kode terbaru

Kalau pemilik repo sudah push perubahan baru:

```bash
git pull
composer install
php artisan migrate:fresh --seed
php artisan optimize:clear
```

`migrate:fresh --seed` **menghapus semua data** dan membuat ulang data demo. Jalankan hanya kalau ada perubahan database, atau kalau ingin mengembalikan data ke kondisi awal sebelum merekam demo.

---

## 12. Masalah yang sering muncul

| Masalah | Penyebab | Solusi |
|---|---|---|
| `php` / `composer` tidak dikenali | Belum masuk PATH | Tambahkan `C:\xampp\php` ke PATH, buka ulang terminal |
| Composer error soal `zip` / `ext-...` | Ekstensi PHP nonaktif | Buka `C:\xampp\php\php.ini`, hapus `;` di depan `extension=zip` (dan ekstensi yang disebut di error), simpan, buka ulang terminal |
| `No application encryption key` | Lupa membuat key | `php artisan key:generate` |
| `SQLSTATE[HY000] [2002]` / connection refused | MySQL belum menyala | Start MySQL di XAMPP |
| `Unknown database 'sikoma_app'` | Database belum dibuat | Jalankan langkah 6 |
| `Table 'sikoma_app.sessions' doesn't exist` | Migration belum dijalankan | `php artisan migrate:fresh --seed` |
| `php artisan db:show` error `performance_schema` | Fitur MariaDB XAMPP yang dimatikan, **bukan masalah koneksi** | Abaikan; aplikasi tetap berjalan |
| Halaman **419 Page Expired** saat submit | Session lama kedaluwarsa | Muat ulang halaman (`F5`) lalu ulangi |
| Halaman **403** | Membuka menu yang bukan hak akses peran tersebut | Normal; login dengan akun yang sesuai |
| Tampilan berantakan / tanpa gaya | CSS lama tersimpan atau tidak ada internet | `Ctrl + F5`, pastikan internet menyala |
| Port 8000 sudah dipakai | Server lain masih berjalan | `php artisan serve --port=8001` |
| Perubahan tidak muncul setelah `git pull` | Cache Laravel | `php artisan optimize:clear` |

---

## Ringkasan perintah

```bash
git clone https://github.com/USERNAME/sikoma.git
cd sikoma
composer install
copy .env.example .env
php artisan key:generate
# buat database sikoma_app, lalu atur DB di .env
php artisan migrate:fresh --seed
php artisan serve
```
