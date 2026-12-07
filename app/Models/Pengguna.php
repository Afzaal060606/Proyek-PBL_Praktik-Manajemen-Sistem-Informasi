<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = ['id_role', 'id_anggota', 'username', 'password_hash', 'nama', 'status'];
    protected $hidden = ['password_hash', 'remember_token'];

    // Role selalu ikut dimuat (dipakai sidebar & middleware)
    protected $with = ['role'];

    // Kolom password di tabel kita bernama password_hash (sesuai ERD), bukan "password"
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role->nama_role, $roles, true);
    }

    public function labelRole(): string
    {
        return match ($this->role->nama_role) {
            'admin'       => 'Admin',
            'kasir'       => 'Kasir',
            'manajer'     => 'Manajer',
            'staf_sp'     => 'Staf Simpan Pinjam',
            'staf_gudang' => 'Staf Gudang',
            'sekretaris'  => 'Sekretaris',
            default       => ucfirst($this->role->nama_role),
        };
    }
}