<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\TransactionModel;
use App\Models\TransactionItemModel;
use App\Models\InventoryModel;
use App\Models\InventoryLogModel;
use App\Models\ProductModel;

class TransactionController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $db = \Config\Database::connect();
        
        // Fetch last 31 days by default
        $startDate = date('Y-m-d 00:00:00', strtotime('-31 days'));

        $builder = $db->table('transactions t');
        $builder->select('t.*, u.full_name as cashier_name');
        $builder->join('users u', 'u.id = t.cashier_id', 'left');
        $builder->where('t.created_at >=', $startDate);
        $builder->orderBy('t.created_at', 'DESC');
        
        $transactions = $builder->get()->getResult();

        return $this->respond($transactions);
    }

    public function create()
    {
        $rules = [
            'items'            => 'required',
            'payment_method'   => 'required|in_list[cash,qris,card]',
            'total_amount'     => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $items = $this->request->getVar('items');
        if (empty($items) || !is_array($items)) {
            return $this->fail('Cart cannot be empty.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $dateStr = date('Ymd');
        $builder = $db->table('transactions');
        $builder->like('invoice_number', "INV-{$dateStr}-", 'after');
        $countToday = $builder->countAllResults();
        $invoiceSeq = str_pad($countToday + 1, 4, '0', STR_PAD_LEFT);
        $invoiceNumber = "INV-{$dateStr}-{$invoiceSeq}";

        $transactionModel = new TransactionModel();
        $transactionModel->insert([
            'invoice_number' => $invoiceNumber,
            'cashier_id'     => $this->request->user->id,
            'total_amount'   => $this->request->getVar('total_amount'),
            'payment_method' => $this->request->getVar('payment_method'),
            'status'         => 'completed'
        ]);
        $transactionId = $transactionModel->insertID();

        $itemModel = new TransactionItemModel();
        $inventoryModel = new InventoryModel();
        $inventoryLogModel = new InventoryLogModel();
        $productModel = new ProductModel();

        foreach ($items as $item) {
            $product = $productModel->find($item->product_id);
            if (!$product) continue;

            $itemModel->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item->product_id,
                'quantity'       => $item->quantity,
                'cost_price'     => $product->cost_price,
                'selling_price'  => $item->price, // price at checkout
                'subtotal'       => $item->subtotal
            ]);

            // Adjust inventory (Relaxed rule: allow negative stock)
            $invRecord = $inventoryModel->where('product_id', $item->product_id)->first();
            if ($invRecord) {
                $stockBefore = (int)$invRecord->stock_quantity;
                $stockAfter = $stockBefore - (int)$item->quantity;
                
                $inventoryModel->update($invRecord->id, ['stock_quantity' => $stockAfter]);
                
                $inventoryLogModel->insert([
                    'product_id'      => $item->product_id,
                    'user_id'         => $this->request->user->id,
                    'adjustment_type' => 'sale',
                    'quantity_change' => -(int)$item->quantity,
                    'stock_before'    => $stockBefore,
                    'stock_after'     => $stockAfter,
                    'reference_type'  => 'transaction',
                    'reference_id'    => $transactionId,
                    'notes'           => 'Sales transaction ' . $invoiceNumber
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to complete transaction.');
        }

        return $this->respondCreated([
            'message' => 'Transaction successful', 
            'invoice_number' => $invoiceNumber
        ]);
    }

    public function show($identifier)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('transactions t');
        $builder->select('t.*, u.full_name as cashier_name');
        $builder->join('users u', 'u.id = t.cashier_id', 'left');
        
        if (is_numeric($identifier)) {
            $builder->where('t.id', $identifier);
        } else {
            $builder->where('t.invoice_number', $identifier);
        }
        
        $transaction = $builder->get()->getRow();

        if (!$transaction) {
            return $this->failNotFound('Transaction not found');
        }

        $itemsBuilder = $db->table('transaction_items ti');
        $itemsBuilder->select('ti.*, p.name as product_name, p.sku');
        $itemsBuilder->join('products p', 'p.id = ti.product_id', 'left');
        $itemsBuilder->where('ti.transaction_id', $transaction->id);
        
        $transaction->items = $itemsBuilder->get()->getResult();

        return $this->respond($transaction);
    }

    public function void($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $transactionModel = new TransactionModel();
        $transaction = $transactionModel->find($id);

        if (!$transaction) {
            return $this->failNotFound('Transaction not found');
        }

        if ($transaction->status === 'voided') {
            return $this->fail('Transaction is already voided');
        }

        $transactionModel->update($id, ['status' => 'voided']);

        $itemModel = new TransactionItemModel();
        $inventoryModel = new InventoryModel();
        $inventoryLogModel = new InventoryLogModel();

        $items = $itemModel->where('transaction_id', $id)->findAll();

        foreach ($items as $item) {
            $invRecord = $inventoryModel->where('product_id', $item->product_id)->first();
            if ($invRecord) {
                $stockBefore = (int)$invRecord->stock_quantity;
                $stockAfter = $stockBefore + (int)$item->quantity;
                
                $inventoryModel->update($invRecord->id, ['stock_quantity' => $stockAfter]);
                
                $inventoryLogModel->insert([
                    'product_id'      => $item->product_id,
                    'user_id'         => $this->request->user->id,
                    'adjustment_type' => 'void',
                    'quantity_change' => (int)$item->quantity,
                    'stock_before'    => $stockBefore,
                    'stock_after'     => $stockAfter,
                    'reference_type'  => 'transaction',
                    'reference_id'    => $id,
                    'notes'           => 'Voided transaction ' . $transaction->invoice_number
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to void transaction.');
        }

        return $this->respond(['message' => 'Transaction voided successfully']);
    }
}
