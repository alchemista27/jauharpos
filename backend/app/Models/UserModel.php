<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false; // We handle this manually via is_active
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'password_hash', 'full_name', 'role', 'is_active'];

    // Dates
    protected $useTimestamps = false; // Handled by DB triggers
}
