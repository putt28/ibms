<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                'role_name' => 'Owner',
                'description' => 'Mengelola operasional perusahaan',
            ],
            [
                'role_name' => 'Admin Gudang',
                'description' => 'Mengelola persediaan barang',
            ],
            [
                'role_name' => 'Admin Keuangan',
                'description' => 'Mengelola keuangan perusahaan',
            ],
            [
                'role_name' => 'Admin HRD',
                'description' => 'Mengelola karyawan dan payroll',
            ],
            [
                'role_name' => 'Karyawan',
                'description' => 'Mengakses absensi dan slip gaji',
            ],
        ];

        foreach ($roles as $role) {
            $exists = $this->db->table('roles')
                ->where('role_name', $role['role_name'])
                ->countAllResults();

            if ($exists == 0) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}
