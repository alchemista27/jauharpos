<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        $this->db->transStart();

        // 1. Categories
        $categories = [
            ['name' => 'Makanan', 'description' => 'Produk makanan dan bahan pokok'],
            ['name' => 'Minuman', 'description' => 'Minuman kemasan dan botol'],
            ['name' => 'Snack', 'description' => 'Makanan ringan dan cemilan'],
            ['name' => 'Rokok', 'description' => 'Rokok dan produk tembakau'],
            ['name' => 'Toiletries', 'description' => 'Sabun, sampo, dan kebutuhan mandi'],
            ['name' => 'ATK', 'description' => 'Alat tulis kantor'],
            ['name' => 'Lainnya', 'description' => 'Produk lain-lain']
        ];
        foreach ($categories as $cat) {
            $this->db->table('categories')->ignore(true)->insert($cat);
        }

        // 2. Products
        $products = [
            ['sku' => 'PRD-001', 'name' => 'Indomie Goreng', 'category_id' => 1, 'cost_price' => 2500, 'selling_price' => 3500, 'unit' => 'pcs'],
            ['sku' => 'PRD-002', 'name' => 'Indomie Kuah Soto', 'category_id' => 1, 'cost_price' => 2500, 'selling_price' => 3500, 'unit' => 'pcs'],
            ['sku' => 'PRD-003', 'name' => 'Aqua 600ml', 'category_id' => 2, 'cost_price' => 2000, 'selling_price' => 3000, 'unit' => 'pcs'],
            ['sku' => 'PRD-004', 'name' => 'Teh Botol Sosro 350ml', 'category_id' => 2, 'cost_price' => 3000, 'selling_price' => 4500, 'unit' => 'pcs'],
            ['sku' => 'PRD-005', 'name' => 'Chitato 68g', 'category_id' => 3, 'cost_price' => 8000, 'selling_price' => 10000, 'unit' => 'pcs'],
            ['sku' => 'PRD-006', 'name' => 'Surya 16', 'category_id' => 4, 'cost_price' => 22000, 'selling_price' => 25000, 'unit' => 'pcs'],
            ['sku' => 'PRD-007', 'name' => 'Lifebuoy Sabun Cair', 'category_id' => 5, 'cost_price' => 12000, 'selling_price' => 15000, 'unit' => 'pcs'],
            ['sku' => 'PRD-008', 'name' => 'Pulpen Pilot', 'category_id' => 6, 'cost_price' => 3000, 'selling_price' => 5000, 'unit' => 'pcs']
        ];
        
        foreach ($products as $prod) {
            $existing = $this->db->table('products')->where('sku', $prod['sku'])->get()->getRow();
            if (!$existing) {
                $this->db->table('products')->insert($prod);
                $productId = $this->db->insertID();
                
                // Add Inventory
                $this->db->table('inventory')->insert([
                    'product_id' => $productId,
                    'stock_quantity' => 100,
                    'low_stock_threshold' => 10
                ]);
            }
        }

        $this->db->transComplete();
    }
}
