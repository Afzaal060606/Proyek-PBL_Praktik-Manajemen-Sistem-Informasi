<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogTransaksi extends Model
{
    protected $table = 'log_transaksi';
    protected $primaryKey = 'id_log';
    public $timestamps = false;

    protected $fillable = [
        'id_pengguna', 'nama_tabel', 'id_record', 'aksi',
        'data_lama', 'data_baru', 'alasan', 'waktu',
    ];

    protected $casts = ['waktu' => 'datetime'];
}