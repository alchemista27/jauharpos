<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'invoice_number', 'cashier_id', 'total_amount', 
        'payment_method', 'status', 'created_at', 'updated_at'
    ];

    // Dates
    protected $useTimestamps = false;
}
