<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin', 'kasir', 'manajer', 'staf_sp', 'staf_gudang', 'sekretaris'];

        foreach ($roles as $role) {
            DB::table('role')->insert(['nama_role' => $role]);
        }
    }
}