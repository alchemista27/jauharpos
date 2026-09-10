<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TransactionModel;

class ReportController extends ResourceController
{
    public function daily()
    {
        $date = $this->request->getVar('date') ?? date('Y-m-d');
        $cashierId = $this->request->getVar('cashier_id');

        $userRole = current_user()->role ?? 'cashier';
        $currentUserId = current_user()->id ?? 0;

        if ($userRole !== 'admin') {
            $cashierId = $currentUserId;
        }

        $db = \Config\Database::connect();
        
        $builder = $db->table('transactions t');
        $builder->select('
            COUNT(t.id) as total_transactions,
            SUM(CASE WHEN t.status = \'voided\' THEN 1 ELSE 0 END) as voided_count,
            SUM(CASE WHEN t.status = \'completed\' THEN t.total_amount ELSE 0 END) as gross_revenue
        ');
        
        $builder->where('DATE(t.created_at)', $date);
        
        if ($cashierId) {
            $builder->where('t.cashier_id', $cashierId);
        }
        
        $summary = $builder->get()->getRowArray();
        
        $cogsBuilder = $db->table('transaction_items ti');
        $cogsBuilder->select('SUM(ti.quantity * p.cost_price) as total_cogs');
        $cogsBuilder->join('transactions t', 't.id = ti.transaction_id');
        $cogsBuilder->join('products p', 'p.id = ti.product_id');
        $cogsBuilder->where('DATE(t.created_at)', $date);
        $cogsBuilder->where('t.status', 'completed');
        
        if ($cashierId) {
            $cogsBuilder->where('t.cashier_id', $cashierId);
        }
        
        $cogsRow = $cogsBuilder->get()->getRowArray();
        $totalCogs = $cogsRow['total_cogs'] ?? 0;
        
        $grossRevenue = $summary['gross_revenue'] ?? 0;
        $grossProfit = $grossRevenue - $totalCogs;

        $txBuilder = $db->table('transactions t');
        $txBuilder->select('t.*, u.full_name as cashier_name');
        $txBuilder->join('users u', 'u.id = t.cashier_id', 'left');
        $txBuilder->where('DATE(t.created_at)', $date);
        if ($cashierId) {
            $txBuilder->where('t.cashier_id', $cashierId);
        }
        $txBuilder->orderBy('t.created_at', 'DESC');
        $transactions = $txBuilder->get()->getResult();

        return $this->respond([
            'date' => $date,
            'summary' => [
                'total_transactions' => (int)($summary['total_transactions'] ?? 0),
                'voided_count'       => (int)($summary['voided_count'] ?? 0),
                'gross_revenue'      => (int)$grossRevenue,
                'total_cogs'         => (int)$totalCogs,
                'gross_profit'       => (int)$grossProfit
            ],
            'transactions' => $transactions
        ]);
    }

    public function financial()
    {
        $dateFrom = $this->request->getVar('date_from') ?? date('Y-m-01');
        $dateTo = $this->request->getVar('date_to') ?? date('Y-m-t');

        $db = \Config\Database::connect();
        
        // 1. Overall Aggregation
        $builder = $db->table('transactions t');
        $builder->select('
            COUNT(t.id) as total_transactions,
            SUM(t.total_amount) as gross_revenue
        ');
        $builder->where('DATE(t.created_at) >=', $dateFrom);
        $builder->where('DATE(t.created_at) <=', $dateTo);
        $builder->where('t.status', 'completed');
        
        $summary = $builder->get()->getRowArray();
        
        // COGS for range
        $cogsBuilder = $db->table('transaction_items ti');
        $cogsBuilder->select('SUM(ti.quantity * p.cost_price) as total_cogs');
        $cogsBuilder->join('transactions t', 't.id = ti.transaction_id');
        $cogsBuilder->join('products p', 'p.id = ti.product_id');
        $cogsBuilder->where('DATE(t.created_at) >=', $dateFrom);
        $cogsBuilder->where('DATE(t.created_at) <=', $dateTo);
        $cogsBuilder->where('t.status', 'completed');
        
        $cogsRow = $cogsBuilder->get()->getRowArray();
        $totalCogs = $cogsRow['total_cogs'] ?? 0;
        
        $grossRevenue = $summary['gross_revenue'] ?? 0;
        $grossProfit = $grossRevenue - $totalCogs;
        $margin = $grossRevenue > 0 ? round(($grossProfit / $grossRevenue) * 100, 2) : 0;

        // 2. Daily Breakdown
        $dailyBuilder = $db->table('transactions t');
        $dailyBuilder->select('
            DATE(t.created_at) as date,
            COUNT(t.id) as transaction_count,
            SUM(t.total_amount) as daily_revenue
        ');
        $dailyBuilder->where('DATE(t.created_at) >=', $dateFrom);
        $dailyBuilder->where('DATE(t.created_at) <=', $dateTo);
        $dailyBuilder->where('t.status', 'completed');
        $dailyBuilder->groupBy('DATE(t.created_at)');
        $dailyBuilder->orderBy('DATE(t.created_at)', 'ASC');
        $dailyTx = $dailyBuilder->get()->getResultArray();

        // Daily COGS
        $dailyCogsBuilder = $db->table('transaction_items ti');
        $dailyCogsBuilder->select('
            DATE(t.created_at) as date,
            SUM(ti.quantity * p.cost_price) as daily_cogs
        ');
        $dailyCogsBuilder->join('transactions t', 't.id = ti.transaction_id');
        $dailyCogsBuilder->join('products p', 'p.id = ti.product_id');
        $dailyCogsBuilder->where('DATE(t.created_at) >=', $dateFrom);
        $dailyCogsBuilder->where('DATE(t.created_at) <=', $dateTo);
        $dailyCogsBuilder->where('t.status', 'completed');
        $dailyCogsBuilder->groupBy('DATE(t.created_at)');
        $dailyCogs = $dailyCogsBuilder->get()->getResultArray();
        
        // Merge daily metrics
        $dailyBreakdown = [];
        $cogsMap = [];
        foreach ($dailyCogs as $dc) {
            $cogsMap[$dc['date']] = $dc['daily_cogs'];
        }

        foreach ($dailyTx as $dt) {
            $dRev = (int)$dt['daily_revenue'];
            $dCogs = (int)($cogsMap[$dt['date']] ?? 0);
            $dailyBreakdown[] = [
                'date' => $dt['date'],
                'transaction_count' => (int)$dt['transaction_count'],
                'revenue' => $dRev,
                'cogs' => $dCogs,
                'profit' => $dRev - $dCogs
            ];
        }

        return $this->respond([
            'date_range' => [
                'from' => $dateFrom,
                'to' => $dateTo
            ],
            'summary' => [
                'total_transactions' => (int)($summary['total_transactions'] ?? 0),
                'revenue'            => (int)$grossRevenue,
                'cogs'               => (int)$totalCogs,
                'profit'             => (int)$grossProfit,
                'margin_percentage'  => $margin
            ],
            'daily_breakdown' => $dailyBreakdown
        ]);
    }
}
