<?php

namespace App\Services;

use App\Exceptions\TransaksiException;
use App\Models\Anggota;
use App\Models\Barang;
use App\Models\LogTransaksi;
use App\Models\Penjualan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Logika bisnis TPS penjualan (mengikuti BPMN proses penjualan):
 * keranjang disimpan di session, transaksi baru ditulis ke database
 * setelah pembayaran dinyatakan sah.
 */
class PenjualanService
{
    private const SESSION_KERANJANG = 'pos.keranjang';   // [id_barang => qty]
    private const SESSION_ANGGOTA   = 'pos.id_anggota';

    /* ================= KERANJANG (session) ================= */

    public function tambahItem(string $idBarang, int $qty = 1): void
    {
        $barang = Barang::find($idBarang);
        if (! $barang) {
            throw new TransaksiException('Barang tidak ditemukan.');
        }

        $keranjang = $this->keranjang();
        $qtyBaru = ($keranjang[$idBarang] ?? 0) + $qty;

        // Gateway BPMN: "Stok cukup?"
        if ($qtyBaru > $barang->stok) {
            throw new TransaksiException("Stok {$barang->nama_barang} tidak mencukupi (sisa {$barang->stok}).");
        }

        $keranjang[$idBarang] = $qtyBaru;
        session([self::SESSION_KERANJANG => $keranjang]);
    }

    public function ubahQty(string $idBarang, int $qty): void
    {
        if ($qty < 1) {
            $this->hapusItem($idBarang);
            return;
        }

        $barang = Barang::find($idBarang);
        if (! $barang) {
            throw new TransaksiException('Barang tidak ditemukan.');
        }
        if ($qty > $barang->stok) {
            throw new TransaksiException("Stok {$barang->nama_barang} tidak mencukupi (sisa {$barang->stok}).");
        }

        $keranjang = $this->keranjang();
        $keranjang[$idBarang] = $qty;
        session([self::SESSION_KERANJANG => $keranjang]);
    }

    public function hapusItem(string $idBarang): void
    {
        $keranjang = $this->keranjang();
        unset($keranjang[$idBarang]);
        session([self::SESSION_KERANJANG => $keranjang]);
    }

    public function setPembeli(?string $idAnggota): void
    {
        if ($idAnggota === null) {
            session()->forget(self::SESSION_ANGGOTA);
            return;
        }

        $anggota = Anggota::where('id_anggota', $idAnggota)->where('status', 'aktif')->first();
        if (! $anggota) {
            throw new TransaksiException('Anggota tidak ditemukan atau tidak aktif.');
        }

        session([self::SESSION_ANGGOTA => $anggota->id_anggota]);
    }

    public function kosongkan(): void
    {
        session()->forget([self::SESSION_KERANJANG, self::SESSION_ANGGOTA]);
    }

    public function keranjang(): array
    {
        return session(self::SESSION_KERANJANG, []);
    }

    /** Isi keranjang + total, harga dipilih sesuai jenis pembeli */
    public function ringkasan(): array
    {
        $keranjang = $this->keranjang();
        $idAnggota = session(self::SESSION_ANGGOTA);
        $anggota   = $idAnggota ? Anggota::find($idAnggota) : null;
        $barang    = Barang::whereIn('id_barang', array_keys($keranjang))->get()->keyBy('id_barang');

        $items = collect($keranjang)
            ->filter(fn ($qty, $id) => isset($barang[$id]))
            ->map(function ($qty, $id) use ($barang, $anggota) {
                $b = $barang[$id];
                $harga = (float) ($anggota ? $b->harga_anggota : $b->harga_umum);

                return (object) [
                    'id_barang' => $id,
                    'nama'      => $b->nama_barang,
                    'qty'       => $qty,
                    'harga'     => $harga,
                    'subtotal'  => $harga * $qty,
                    'stok'      => $b->stok,
                ];
            })
            ->values();

        return [
            'items'   => $items,
            'anggota' => $anggota,
            'total'   => $items->sum('subtotal'),
        ];
    }

    /* ================= TRANSAKSI (database) ================= */

    /** Bayar: validasi, simpan transaksi, kurangi stok, catat log — semua dalam satu DB transaction */
    public function bayar(string $metode, ?float $uangDiterima, int $idKasir): Penjualan
    {
        $keranjang = $this->keranjang();
        if (empty($keranjang)) {
            throw new TransaksiException('Keranjang masih kosong.');
        }

        $idAnggota = session(self::SESSION_ANGGOTA);

        $penjualan = DB::transaction(function () use ($keranjang, $metode, $uangDiterima, $idKasir, $idAnggota) {
            // Kunci baris barang supaya stok tidak diubah transaksi lain di saat bersamaan
            $barang = Barang::whereIn('id_barang', array_keys($keranjang))
                ->lockForUpdate()->get()->keyBy('id_barang');

            $total  = 0;
            $detail = [];

            foreach ($keranjang as $id => $qty) {
                $b = $barang[$id] ?? null;
                if (! $b) {
                    throw new TransaksiException("Barang {$id} tidak ditemukan.");
                }
                // Cek ulang stok saat bayar (bisa berubah sejak masuk keranjang)
                if ($qty > $b->stok) {
                    throw new TransaksiException("Stok {$b->nama_barang} berubah, sisa {$b->stok}.");
                }

                $harga   = (float) ($idAnggota ? $b->harga_anggota : $b->harga_umum);
                $total  += $harga * $qty;
                $detail[] = [
                    'id_barang'    => $id,
                    'qty'          => $qty,
                    'harga_satuan' => $harga,
                    'subtotal'     => $harga * $qty,
                ];
            }

            // Gateway BPMN: "Pembayaran sah?"
            $uang = $metode === 'transfer' ? $total : (float) $uangDiterima;
            if ($uang < $total) {
                throw new TransaksiException('Pembayaran tidak sah: uang diterima kurang dari total ' . rupiah($total) . '.');
            }

            // Catat transaksi (header + detail)
            $penjualan = Penjualan::create([
                'id_penjualan'  => $this->nomorBaru(),
                'id_anggota'    => $idAnggota,
                'id_kasir'      => $idKasir,
                'tanggal'       => now(),
                'jenis_pembeli' => $idAnggota ? 'anggota' : 'umum',
                'total'         => $total,
                'uang_diterima' => $uang,
                'kembalian'     => $uang - $total,
                'metode_bayar'  => $metode,
                'status'        => 'selesai',
            ]);
            $penjualan->detail()->createMany($detail);

            // Kurangi stok
            foreach ($detail as $d) {
                $barang[$d['id_barang']]->decrement('stok', $d['qty']);
            }

            // Jejak audit
            LogTransaksi::create([
                'id_pengguna' => $idKasir,
                'nama_tabel'  => 'penjualan',
                'id_record'   => $penjualan->id_penjualan,
                'aksi'        => 'insert',
                'data_baru'   => "total={$total}; bayar={$uang}",
                'waktu'       => now(),
            ]);

            return $penjualan;
        });

        $this->kosongkan();

        return $penjualan;
    }

    /** Update TPS: batalkan transaksi, stok dikembalikan, alasan dicatat di log */
    public function batal(Penjualan $penjualan, int $idPengguna, string $alasan): void
    {
        if ($penjualan->status === 'dibatalkan') {
            throw new TransaksiException('Transaksi sudah dibatalkan sebelumnya.');
        }

        DB::transaction(function () use ($penjualan, $idPengguna, $alasan) {
            foreach ($penjualan->detail as $d) {
                Barang::where('id_barang', $d->id_barang)->increment('stok', $d->qty);
            }

            $penjualan->update(['status' => 'dibatalkan']);

            LogTransaksi::create([
                'id_pengguna' => $idPengguna,
                'nama_tabel'  => 'penjualan',
                'id_record'   => $penjualan->id_penjualan,
                'aksi'        => 'batal',
                'data_lama'   => "status=selesai; total={$penjualan->total}",
                'data_baru'   => 'status=dibatalkan',
                'alasan'      => $alasan,
                'waktu'       => now(),
            ]);
        });
    }

    /** Gateway BPMN "Stok <= batas?": barang di transaksi ini yang perlu restock */
    public function stokKritisDari(Penjualan $penjualan): Collection
    {
        return DB::table('v_stok_kritis')
            ->whereIn('id_barang', $penjualan->detail->pluck('id_barang'))
            ->get();
    }

    /** Nomor transaksi: TRX-YYYYMMDD-NNN */
    private function nomorBaru(): string
    {
        $prefix   = 'TRX-' . now()->format('Ymd') . '-';
        $terakhir = Penjualan::where('id_penjualan', 'like', $prefix . '%')->max('id_penjualan');
        $urut     = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $prefix . str_pad($urut, 3, '0', STR_PAD_LEFT);
    }
}