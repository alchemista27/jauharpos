<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class ReportServiceController extends ResourceController
{
    protected $format = 'json';

    public function daily()
    {
        $date = $this->request->getVar('date') ?: date('Y-m-d');
        $cashierId = $this->request->getVar('cashier_id');
        $user = $this->request->user;
        if (($user->role ?? 'cashier') !== 'admin') $cashierId = $user->id;
        $db = \Config\Database::connect();

        $summary = $db->table('transactions t')->select("COUNT(*) FILTER (WHERE t.status = 'completed') AS total_transactions, COUNT(*) FILTER (WHERE t.status = 'voided') AS voided_count, COALESCE(SUM(t.total_amount) FILTER (WHERE t.status = 'completed'), 0) AS gross_revenue, COALESCE(SUM(t.total_cogs) FILTER (WHERE t.status = 'completed'), 0) AS total_cogs, COALESCE(SUM(t.total_profit) FILTER (WHERE t.status = 'completed'), 0) AS gross_profit")
            ->where('DATE(t.created_at)', $date);
        if ($cashierId) $summary->where('t.user_id', $cashierId);
        $summary = $summary->get()->getRowArray();

        $transactions = $db->table('transactions t')->select('t.*, u.full_name AS cashier_name, pay.payment_method, pay.amount_paid, pay.change_due')->join('users u', 'u.id = t.user_id', 'left')->join('payments pay', 'pay.transaction_id = t.id', 'left')->where('DATE(t.created_at)', $date);
        if ($cashierId) $transactions->where('t.user_id', $cashierId);
        return $this->respond(['date' => $date, 'summary' => ['total_transactions' => (int) $summary['total_transactions'], 'voided_count' => (int) $summary['voided_count'], 'gross_revenue' => (float) $summary['gross_revenue'], 'total_cogs' => (float) $summary['total_cogs'], 'gross_profit' => (float) $summary['gross_profit']], 'transactions' => $transactions->orderBy('t.created_at', 'DESC')->get()->getResult()]);
    }

    public function financial()
    {
        $from = $this->request->getVar('date_from') ?: date('Y-m-01');
        $to = $this->request->getVar('date_to') ?: date('Y-m-t');
        $db = \Config\Database::connect();
        $summary = $db->table('transactions t')->select('COUNT(*) AS total_transactions, COALESCE(SUM(t.total_amount), 0) AS revenue, COALESCE(SUM(t.total_cogs), 0) AS cogs, COALESCE(SUM(t.total_profit), 0) AS profit')->where('DATE(t.created_at) >=', $from)->where('DATE(t.created_at) <=', $to)->where('t.status', 'completed')->get()->getRowArray();
        $daily = $db->table('transactions t')->select('DATE(t.created_at) AS date, COUNT(*) AS transaction_count, SUM(t.total_amount) AS revenue, SUM(t.total_cogs) AS cogs, SUM(t.total_profit) AS profit')->where('DATE(t.created_at) >=', $from)->where('DATE(t.created_at) <=', $to)->where('t.status', 'completed')->groupBy('DATE(t.created_at)')->orderBy('DATE(t.created_at)', 'ASC')->get()->getResultArray();
        $revenue = (float) $summary['revenue'];
        return $this->respond(['date_range' => ['from' => $from, 'to' => $to], 'summary' => ['total_transactions' => (int) $summary['total_transactions'], 'revenue' => $revenue, 'cogs' => (float) $summary['cogs'], 'profit' => (float) $summary['profit'], 'margin_percentage' => $revenue > 0 ? round(((float) $summary['profit'] / $revenue) * 100, 2) : 0], 'daily_breakdown' => array_map(static function ($row) { return ['date' => $row['date'], 'transaction_count' => (int) $row['transaction_count'], 'revenue' => (float) $row['revenue'], 'cogs' => (float) $row['cogs'], 'profit' => (float) $row['profit']]; }, $daily)]);
    }
}
