<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionItemModel extends Model
{
    protected $table            = 'transaction_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'transaction_id', 'product_id', 'quantity', 
        'cost_price', 'selling_price', 'subtotal'
    ];

    // Dates
    protected $useTimestamps = false;
}
