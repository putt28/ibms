<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $ownerRole = $db->table('roles')
            ->where('role_name', 'Owner')
            ->get()
            ->getRowArray();

        if (!$ownerRole) {
            throw new \RuntimeException(
                'Role Owner belum tersedia. Jalankan RolesSeeder terlebih dahulu.'
            );
        }

        $exists = $db->table('users')
            ->where('username', 'owner')
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $db->table('users')->insert([
            'role_id' => $ownerRole['id'],
            'full_name' => 'Administrator Perusahaan',
            'username' => 'owner',
            'email' => 'owner@ibms.local',
            'password_hash' => password_hash(
                'Owner@12345',
                PASSWORD_DEFAULT
            ),
            'status' => 'active',
        ]);
    }
}
