<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $role = DB::table('role')->pluck('id_role', 'nama_role');

        // [username, nama, role, id_anggota]
        $akun = [
            ['admin', 'Admin Koperasi', 'admin', null],
            ['kasir', 'Rina (Kasir)', 'kasir', null],
            ['manajer', 'Budi Santoso (Ketua)', 'manajer', 'AGT-0003'],
            ['stafsp', 'Fajar (Staf Simpan Pinjam)', 'staf_sp', null],
            ['gudang', 'Hendra (Staf Gudang)', 'staf_gudang', null],
            ['sekretaris', 'Siti Aisyah (Sekretaris)', 'sekretaris', 'AGT-0004'],
        ];

        foreach ($akun as $a) {
            DB::table('pengguna')->insert([
                'username'      => $a[0],
                'nama'          => $a[1],
                'id_role'       => $role[$a[2]],
                'id_anggota'    => $a[3],
                'password_hash' => Hash::make('password123'),
                'status'        => 'aktif',
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
        }
    }
}