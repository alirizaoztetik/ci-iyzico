<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $this->db->table('products')->insert([
            'product_code'        => 'PR53335',
            'product_name'        => 'Test Ürün',
            'product_amount'      => 1500,
            'product_description' => 'Bu bir test ürünüdür.',
        ]);
    }
}
