<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class AnalyticsController extends ResourceController
{
    protected $format = 'json';

    public function topMenus()
    {
        $db = \Config\Database::connect();
        
        // Fetch for the last 31 days
        $startDate = date('Y-m-d 00:00:00', strtotime('-31 days'));

        $builder = $db->table('transaction_items ti');
        $builder->select('p.name as product_name, SUM(ti.quantity) as total_sold, SUM(ti.subtotal) as total_revenue');
        $builder->join('transactions t', 't.id = ti.transaction_id');
        $builder->join('products p', 'p.id = ti.product_id');
        $builder->where('t.created_at >=', $startDate);
        $builder->where('t.status', 'completed');
        $builder->groupBy('p.id, p.name');
        $builder->orderBy('total_sold', 'DESC');
        $builder->limit(10); // Top 10

        $topMenus = $builder->get()->getResult();

        return $this->respond($topMenus);
    }
}
