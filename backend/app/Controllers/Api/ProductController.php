<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProductModel;
use App\Models\InventoryModel;
use App\Models\InventoryLogModel;

class ProductController extends ResourceController
{
    protected $modelName = 'App\Models\ProductModel';
    protected $format    = 'json';

    public function index()
    {
        $search = $this->request->getVar('search');
        $categoryId = $this->request->getVar('category_id');

        $db = \Config\Database::connect();
        $builder = $db->table('products p');
        $builder->select('p.*, c.name as category_name, i.stock_quantity, i.low_stock_threshold');
        $builder->join('categories c', 'c.id = p.category_id', 'left');
        $builder->join('inventory i', 'i.product_id = p.id', 'left');
        $builder->where('p.is_active', true);

        if ($categoryId) {
            $builder->where('p.category_id', $categoryId);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('p.name', $search, 'both', null, true)
                    ->orLike('p.sku', $search, 'both', null, true)
                    ->orLike('p.barcode', $search, 'both', null, true)
                    ->groupEnd();
        }

        $builder->orderBy('p.name', 'ASC');
        $products = $builder->get()->getResult();

        return $this->respond($products);
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('products p');
        $builder->select('p.*, c.name as category_name, i.stock_quantity, i.low_stock_threshold');
        $builder->join('categories c', 'c.id = p.category_id', 'left');
        $builder->join('inventory i', 'i.product_id = p.id', 'left');
        $builder->where('p.id', $id);
        $product = $builder->get()->getRow();

        if (!$product) {
            return $this->failNotFound('Product not found');
        }
        return $this->respond($product);
    }

    public function create()
    {
        $rules = [
            'sku'           => 'required|is_unique[products.sku]',
            'name'          => 'required',
            'category_id'   => 'required|is_natural_no_zero',
            'cost_price'    => 'required|numeric|greater_than_equal_to[0]',
            'selling_price' => 'required|numeric|greater_than_equal_to[0]',
            'unit'          => 'required',
            'initial_stock' => 'permit_empty|is_natural'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $productData = [
            'sku'           => $this->request->getVar('sku'),
            'barcode'       => $this->request->getVar('barcode') ?: null,
            'name'          => $this->request->getVar('name'),
            'category_id'   => $this->request->getVar('category_id'),
            'cost_price'    => $this->request->getVar('cost_price'),
            'selling_price' => $this->request->getVar('selling_price'),
            'unit'          => $this->request->getVar('unit'),
            'is_active'     => true
        ];

        $this->model->insert($productData);
        $productId = $this->model->insertID();

        $initialStock = $this->request->getVar('initial_stock') ?? 0;
        $lowStockThreshold = $this->request->getVar('low_stock_threshold') ?? 10;

        $inventoryModel = new InventoryModel();
        $inventoryModel->insert([
            'product_id' => $productId,
            'stock_quantity' => $initialStock,
            'low_stock_threshold' => $lowStockThreshold
        ]);

        if ($initialStock > 0) {
            $inventoryLogModel = new InventoryLogModel();
            $inventoryLogModel->insert([
                'product_id' => $productId,
                'user_id' => $this->request->user->id,
                'adjustment_type' => 'initial',
                'quantity_change' => $initialStock,
                'stock_before' => 0,
                'stock_after' => $initialStock,
                'notes' => 'Initial stock on product creation'
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to create product and initialize inventory.');
        }

        return $this->respondCreated(['message' => 'Product created successfully', 'id' => $productId]);
    }

    public function update($id = null)
    {
        $product = $this->model->find($id);
        if (!$product) {
            return $this->failNotFound('Product not found');
        }

        $rules = [
            'sku'           => "required|is_unique[products.sku,id,{$id}]",
            'name'          => 'required',
            'category_id'   => 'required|is_natural_no_zero',
            'cost_price'    => 'required|numeric|greater_than_equal_to[0]',
            'selling_price' => 'required|numeric|greater_than_equal_to[0]',
            'unit'          => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = [
            'sku'           => $this->request->getVar('sku'),
            'barcode'       => $this->request->getVar('barcode') ?: null,
            'name'          => $this->request->getVar('name'),
            'category_id'   => $this->request->getVar('category_id'),
            'cost_price'    => $this->request->getVar('cost_price'),
            'selling_price' => $this->request->getVar('selling_price'),
            'unit'          => $this->request->getVar('unit')
        ];

        $this->model->update($id, $data);
        return $this->respond(['message' => 'Product updated successfully']);
    }

    public function delete($id = null)
    {
        $product = $this->model->find($id);
        if (!$product) {
            return $this->failNotFound('Product not found');
        }

        $this->model->update($id, ['is_active' => false]);
        return $this->respondDeleted(['message' => 'Product deleted successfully']);
    }
}
