<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';
    protected $primaryKey = 'id_anggota';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_anggota', 'nim', 'nama', 'prodi', 'angkatan',
        'no_hp', 'email', 'alamat', 'tgl_daftar', 'status',
    ];
}