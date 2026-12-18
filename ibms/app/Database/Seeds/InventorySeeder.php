<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'Elektronik',
            'Peralatan Kantor',
            'Perlengkapan Rumah Tangga',
            'Makanan dan Minuman',
            'Lainnya'
        ];

        foreach ($categories as $name) {
            $exists = $this->db->table('categories')
                ->where('category_name', $name)
                ->countAllResults();

            if (!$exists) {
                $this->db->table('categories')->insert([
                    'category_name' => $name,
                    'description' => 'Kategori ' . $name
                ]);
            }
        }

        $units = [
            ['unit_name' => 'Pieces', 'unit_symbol' => 'pcs'],
            ['unit_name' => 'Kilogram', 'unit_symbol' => 'kg'],
            ['unit_name' => 'Liter', 'unit_symbol' => 'ltr'],
            ['unit_name' => 'Box', 'unit_symbol' => 'box'],
            ['unit_name' => 'Meter', 'unit_symbol' => 'm'],
            ['unit_name' => 'Dus', 'unit_symbol' => 'dus']
        ];

        foreach ($units as $unit) {
            $exists = $this->db->table('units')
                ->where('unit_symbol', $unit['unit_symbol'])
                ->countAllResults();

            if (!$exists) {
                $this->db->table('units')->insert($unit);
            }
        }
    }
}
