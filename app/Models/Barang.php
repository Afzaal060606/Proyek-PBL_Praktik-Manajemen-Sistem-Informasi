<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_barang', 'id_kategori', 'nama_barang', 'satuan',
        'harga_beli', 'harga_umum', 'harga_anggota', 'stok', 'stok_minimum',
    ];
}