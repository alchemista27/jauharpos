<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NormalizeTransactionSchema extends Migration
{
    private function hasColumn(string $table, string $column): bool
    {
        return (bool) $this->db->query(
            'SELECT 1 FROM information_schema.columns WHERE table_schema = current_schema() AND table_name = ? AND column_name = ?',
            [$table, $column]
        )->getRow();
    }

    public function up()
    {
        if ($this->hasColumn('transactions', 'cashier_id') && !$this->hasColumn('transactions', 'user_id')) {
            $this->db->query('ALTER TABLE transactions RENAME COLUMN cashier_id TO user_id');
        }
        if (!$this->hasColumn('transactions', 'total_cogs')) {
            $this->db->query('ALTER TABLE transactions ADD COLUMN total_cogs DECIMAL(12,2) NOT NULL DEFAULT 0');
        }
        if (!$this->hasColumn('transactions', 'total_profit')) {
            $this->db->query('ALTER TABLE transactions ADD COLUMN total_profit DECIMAL(12,2) NOT NULL DEFAULT 0');
        }

        foreach (['product_name_snapshot' => 'VARCHAR(255)', 'sku_snapshot' => 'VARCHAR(50)', 'unit_price' => 'DECIMAL(12,2)', 'unit_cost' => 'DECIMAL(12,2)', 'subtotal_cost' => 'DECIMAL(12,2)'] as $column => $type) {
            if (!$this->hasColumn('transaction_items', $column)) $this->db->query("ALTER TABLE transaction_items ADD COLUMN {$column} {$type}");
        }
        if ($this->hasColumn('transaction_items', 'selling_price')) $this->db->query('UPDATE transaction_items SET unit_price = selling_price WHERE unit_price IS NULL');
        if ($this->hasColumn('transaction_items', 'cost_price')) $this->db->query('UPDATE transaction_items SET unit_cost = cost_price WHERE unit_cost IS NULL');
        $this->db->query('UPDATE transaction_items ti SET product_name_snapshot = p.name, sku_snapshot = p.sku, subtotal_cost = COALESCE(ti.unit_cost, 0) * ti.quantity FROM products p WHERE p.id = ti.product_id AND (ti.product_name_snapshot IS NULL OR ti.sku_snapshot IS NULL OR ti.subtotal_cost IS NULL)');
        $this->db->query('UPDATE transactions t SET total_cogs = COALESCE(x.total_cogs, 0), total_profit = t.total_amount - COALESCE(x.total_cogs, 0) FROM (SELECT transaction_id, SUM(subtotal_cost) AS total_cogs FROM transaction_items GROUP BY transaction_id) x WHERE x.transaction_id = t.id AND t.total_cogs = 0');
        $this->db->query('ALTER TABLE transaction_items ALTER COLUMN product_name_snapshot SET NOT NULL, ALTER COLUMN sku_snapshot SET NOT NULL, ALTER COLUMN unit_price SET NOT NULL, ALTER COLUMN unit_cost SET NOT NULL, ALTER COLUMN subtotal_cost SET NOT NULL');

        if ($this->hasColumn('transactions', 'payment_method')) {
            $this->db->query("INSERT INTO payments (transaction_id, payment_method, amount_paid, change_due, payment_status) SELECT t.id, CASE WHEN t.payment_method = 'card' THEN 'credit_card' ELSE t.payment_method END, t.total_amount, 0, 'paid' FROM transactions t WHERE NOT EXISTS (SELECT 1 FROM payments p WHERE p.transaction_id = t.id)");
        }
    }

    public function down()
    {
        // Data-preserving compatibility migration; no destructive rollback is performed.
    }
}
