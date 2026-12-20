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
        'invoice_number', 'user_id', 'total_amount', 'total_cogs',
        'total_profit', 'status', 'notes', 'created_at'
    ];

    // Dates
    protected $useTimestamps = false;
}
