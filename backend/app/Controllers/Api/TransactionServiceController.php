<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class TransactionServiceController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transactions t')
            ->select('t.*, u.full_name AS cashier_name, pay.payment_method, pay.amount_paid, pay.change_due')
            ->join('users u', 'u.id = t.user_id', 'left')
            ->join('payments pay', 'pay.transaction_id = t.id', 'left');
        foreach (['date_from' => '>=', 'date_to' => '<='] as $key => $operator) {
            if ($date = $this->request->getVar($key)) {
                $builder->where("DATE(t.created_at) {$operator}", $date);
            }
        }
        if ($cashierId = $this->request->getVar('cashier_id')) $builder->where('t.user_id', $cashierId);
        if ($status = $this->request->getVar('status')) $builder->where('t.status', $status);
        return $this->respond($builder->orderBy('t.created_at', 'DESC')->get()->getResult());
    }

    public function create()
    {
        $payload = $this->request->getJSON(true) ?? [];
        $items = $payload['items'] ?? [];
        $method = $payload['payment_method'] ?? 'cash';
        if (!is_array($items) || !$items) return $this->failValidationErrors(['items' => 'Cart tidak boleh kosong.']);
        if (!in_array($method, ['cash', 'qris', 'card'], true)) return $this->failValidationErrors(['payment_method' => 'Metode pembayaran tidak valid.']);

        $quantities = [];
        foreach ($items as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 0);
            if ($productId < 1 || $quantity < 1) return $this->failValidationErrors(['items' => 'Produk dan quantity harus valid.']);
            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
        }

        $db = \Config\Database::connect();
        $db->transStart();
        $date = date('Ymd');
        $db->query('SELECT pg_advisory_xact_lock(hashtext(?))', ["jauharpos-invoice-{$date}"]);
        $products = [];
        foreach ($quantities as $productId => $quantity) {
            $product = $db->query(
                'SELECT p.*, i.id AS inventory_id, i.stock_quantity FROM products p JOIN inventory i ON i.product_id = p.id WHERE p.id = ? AND p.is_active = TRUE FOR UPDATE',
                [$productId]
            )->getRow();
            if (!$product) { $db->transRollback(); return $this->failNotFound("Produk {$productId} tidak ditemukan atau tidak aktif."); }
            if ($product->inventory_id === null || (int) $product->stock_quantity < $quantity) {
                $db->transRollback(); return $this->fail("Stok tidak mencukupi untuk produk {$product->name}.");
            }
            $products[$productId] = $product;
        }

        $total = 0.0; $cogs = 0.0;
        foreach ($quantities as $id => $quantity) {
            $total += (float) $products[$id]->selling_price * $quantity;
            $cogs += (float) $products[$id]->cost_price * $quantity;
        }
        $total = round($total, 2); $cogs = round($cogs, 2);
        $paid = round((float) ($payload['amount_paid'] ?? $total), 2);
        if ($method === 'cash' && $paid < $total) { $db->transRollback(); return $this->failValidationErrors(['amount_paid' => 'Nominal pembayaran kurang.']); }
        $dbMethod = $method === 'card' ? 'credit_card' : $method;
        $change = $method === 'cash' ? round($paid - $total, 2) : 0;
        $last = $db->table('transactions')->select('invoice_number')->like('invoice_number', "INV-{$date}-", 'after')->orderBy('invoice_number', 'DESC')->get(1)->getRow();
        $sequence = $last ? (int) substr($last->invoice_number, -4) + 1 : 1;
        $invoice = "INV-{$date}-" . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        $db->table('transactions')->insert([
            'invoice_number' => $invoice, 'user_id' => (int) $this->request->user->id,
            'total_amount' => $total, 'total_cogs' => $cogs, 'total_profit' => $total - $cogs, 'status' => 'completed'
        ]);
        $transactionId = $db->insertID();

        foreach ($quantities as $id => $quantity) {
            $product = $products[$id]; $price = (float) $product->selling_price; $cost = (float) $product->cost_price;
            $db->table('transaction_items')->insert([
                'transaction_id' => $transactionId, 'product_id' => $id, 'product_name_snapshot' => $product->name,
                'sku_snapshot' => $product->sku, 'quantity' => $quantity, 'unit_price' => $price, 'unit_cost' => $cost,
                'subtotal' => $price * $quantity, 'subtotal_cost' => $cost * $quantity
            ]);
            $before = (int) $product->stock_quantity; $after = $before - $quantity;
            $db->table('inventory')->update(['stock_quantity' => $after], ['id' => $product->inventory_id]);
            $db->table('inventory_logs')->insert([
                'product_id' => $id, 'user_id' => (int) $this->request->user->id, 'adjustment_type' => 'sale',
                'quantity_change' => -$quantity, 'stock_before' => $before, 'stock_after' => $after,
                'reference_type' => 'transaction', 'reference_id' => $transactionId, 'notes' => 'Sales transaction ' . $invoice
            ]);
        }
        $db->table('payments')->insert([
            'transaction_id' => $transactionId, 'payment_method' => $dbMethod, 'amount_paid' => $paid,
            'change_due' => $change, 'payment_status' => 'paid'
        ]);
        $db->transComplete();
        if ($db->transStatus() === false) return $this->failServerError('Transaksi gagal disimpan.');
        return $this->respondCreated(['message' => 'Transaksi berhasil.', 'id' => $transactionId, 'invoice_number' => $invoice, 'total_amount' => $total, 'amount_paid' => $paid, 'change_due' => $change]);
    }

    public function show($identifier = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transactions t')->select('t.*, u.full_name AS cashier_name, pay.payment_method, pay.amount_paid, pay.change_due, pay.payment_status')->join('users u', 'u.id = t.user_id', 'left')->join('payments pay', 'pay.transaction_id = t.id', 'left');
        $builder->where(is_numeric($identifier) ? 't.id' : 't.invoice_number', $identifier);
        $transaction = $builder->get()->getRow();
        if (!$transaction) return $this->failNotFound('Transaksi tidak ditemukan.');
        $transaction->items = $db->table('transaction_items')->select('transaction_items.*, product_name_snapshot AS product_name, sku_snapshot AS sku')->where('transaction_id', $transaction->id)->get()->getResult();
        return $this->respond($transaction);
    }

    public function void($id)
    {
        $db = \Config\Database::connect(); $db->transStart();
        $transaction = $db->query('SELECT * FROM transactions WHERE id = ? FOR UPDATE', [$id])->getRow();
        if (!$transaction) { $db->transRollback(); return $this->failNotFound('Transaksi tidak ditemukan.'); }
        if ($transaction->status === 'voided') { $db->transRollback(); return $this->fail('Transaksi sudah di-void.'); }
        if (date('Y-m-d', strtotime($transaction->created_at)) !== date('Y-m-d')) { $db->transRollback(); return $this->fail('Transaksi hanya dapat di-void pada hari yang sama.'); }
        foreach ($db->table('transaction_items')->where('transaction_id', $id)->get()->getResult() as $item) {
            $inventory = $db->query('SELECT * FROM inventory WHERE product_id = ? FOR UPDATE', [$item->product_id])->getRow();
            if (!$inventory) { $db->transRollback(); return $this->failServerError('Inventory transaksi tidak ditemukan.'); }
            $before = (int) $inventory->stock_quantity; $after = $before + (int) $item->quantity;
            $db->table('inventory')->update(['stock_quantity' => $after], ['id' => $inventory->id]);
            $db->table('inventory_logs')->insert(['product_id' => $item->product_id, 'user_id' => (int) $this->request->user->id, 'adjustment_type' => 'void', 'quantity_change' => (int) $item->quantity, 'stock_before' => $before, 'stock_after' => $after, 'reference_type' => 'transaction', 'reference_id' => $id, 'notes' => 'Voided transaction ' . $transaction->invoice_number]);
        }
        $db->table('transactions')->update(['status' => 'voided'], ['id' => $id]);
        $db->table('payments')->update(['payment_status' => 'refunded'], ['transaction_id' => $id]);
        $db->transComplete();
        if ($db->transStatus() === false) return $this->failServerError('Gagal melakukan void transaksi.');
        return $this->respond(['message' => 'Transaksi berhasil di-void.']);
    }
}
