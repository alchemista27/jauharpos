<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false; // We use is_active manually
    protected $protectFields    = true;
    protected $allowedFields    = ['sku', 'barcode', 'name', 'category_id', 'cost_price', 'selling_price', 'unit', 'is_active'];

    // Dates
    protected $useTimestamps = false;
}
