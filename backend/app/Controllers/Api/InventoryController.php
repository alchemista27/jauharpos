<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\InventoryModel;
use App\Models\InventoryLogModel;
use App\Models\ProductModel;

class InventoryController extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $search = $this->request->getVar('search');
        $lowStock = $this->request->getVar('low_stock');

        $db = \Config\Database::connect();
        $builder = $db->table('inventory i');
        $builder->select('p.id as product_id, p.sku, p.name as product_name, p.unit, i.id as inventory_id, i.stock_quantity, i.low_stock_threshold');
        $builder->join('products p', 'p.id = i.product_id');
        $builder->where('p.is_active', true);

        if ($lowStock === 'true') {
            $builder->where('i.stock_quantity <= i.low_stock_threshold');
        }

        if ($search) {
            $builder->groupStart()
                    ->like('p.name', $search, 'both', null, true)
                    ->orLike('p.sku', $search, 'both', null, true)
                    ->groupEnd();
        }

        $builder->orderBy('p.name', 'ASC');
        $inventory = $builder->get()->getResult();

        return $this->respond($inventory);
    }

    public function adjust()
    {
        $rules = [
            'product_id'      => 'required|is_natural_no_zero',
            'adjustment_type' => 'required|in_list[restock,damage,correction,return,other]',
            'quantity_change' => 'required|numeric|not_in_list[0]',
            'notes'           => 'permit_empty|string'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $productId = $this->request->getVar('product_id');
        $qtyChange = (int) $this->request->getVar('quantity_change');
        $adjType = $this->request->getVar('adjustment_type');
        $notes = $this->request->getVar('notes');

        $db = \Config\Database::connect();
        $db->transStart();

        $inventoryModel = new InventoryModel();
        $inventory = $inventoryModel->where('product_id', $productId)->first();

        if (!$inventory) {
            return $this->failNotFound('Inventory record not found for this product.');
        }

        $stockBefore = (int) $inventory->stock_quantity;
        $stockAfter = $stockBefore + $qtyChange;

        if ($stockAfter < 0) {
            return $this->fail('Adjustment failed: Stock cannot be negative.');
        }

        $inventoryModel->update($inventory->id, ['stock_quantity' => $stockAfter]);

        $logModel = new InventoryLogModel();
        $logModel->insert([
            'product_id'      => $productId,
            'user_id'         => $this->request->user->id,
            'adjustment_type' => $adjType,
            'quantity_change' => $qtyChange,
            'stock_before'    => $stockBefore,
            'stock_after'     => $stockAfter,
            'notes'           => $notes
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to adjust stock.');
        }

        return $this->respond(['message' => 'Stock adjusted successfully', 'new_stock' => $stockAfter]);
    }

    public function logs()
    {
        $productId = $this->request->getVar('product_id');
        
        $db = \Config\Database::connect();
        $builder = $db->table('inventory_logs l');
        $builder->select('l.*, p.sku, p.name as product_name, p.unit, u.full_name as user_name');
        $builder->join('products p', 'p.id = l.product_id');
        $builder->join('users u', 'u.id = l.user_id');

        if ($productId) {
            $builder->where('l.product_id', $productId);
        }

        $builder->orderBy('l.created_at', 'DESC');
        // Limiting to 100 for MVP
        $builder->limit(100);
        $logs = $builder->get()->getResult();

        return $this->respond($logs);
    }
}
