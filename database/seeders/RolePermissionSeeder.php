<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // RolePermissionSeeder.php
    public function run(): void
    {
        $roles = ['admin', 'kasir', 'dokter', 'petugas'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $admin = User::firstWhere('email', 'admin@gmail.com');
        if ($admin) {
            $admin->assignRole('admin');
        }
        $petugas = User::firstWhere('email', 'petugas@gmail.com');
        if ($petugas) {
            $petugas->assignRole('petugas');
        }
        $kasir = User::firstWhere('email', 'kasir@gmail.com');
        if ($kasir) {
            $kasir->assignRole('kasir');
        }
        $dokter = User::firstWhere('email', 'dokter@gmail.com');
        if ($dokter) {
            $dokter->assignRole('dokter');
        }

    }
}
