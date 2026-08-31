<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends ResourceController
{
    protected $modelName = 'App\Models\CategoryModel';
    protected $format    = 'json';

    public function index()
    {
        // Get all categories and attach product count
        $db = \Config\Database::connect();
        $builder = $db->table('categories');
        $builder->select('categories.*, COUNT(products.id) as product_count');
        $builder->join('products', "products.category_id = categories.id AND products.is_active = 'true'", 'left');
        $builder->groupBy('categories.id');
        $categories = $builder->get()->getResult();
        
        return $this->respond($categories);
    }

    public function create()
    {
        $rules = [
            'name' => 'required|is_unique[categories.name]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = [
            'name'        => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
        ];

        $this->model->insert($data);
        return $this->respondCreated(['message' => 'Category created successfully', 'id' => $this->model->insertID()]);
    }

    public function update($id = null)
    {
        $category = $this->model->find($id);
        if (!$category) {
            return $this->failNotFound('Category not found');
        }

        $rules = [
            'name' => "required|is_unique[categories.name,id,{$id}]",
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = [
            'name'        => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
        ];

        $this->model->update($id, $data);
        return $this->respond(['message' => 'Category updated successfully']);
    }

    public function delete($id = null)
    {
        $category = $this->model->find($id);
        if (!$category) {
            return $this->failNotFound('Category not found');
        }

        $productModel = new ProductModel();
        $productCount = $productModel->where('category_id', $id)->where('is_active', true)->countAllResults();

        if ($productCount > 0) {
            return $this->failResourceExists('Cannot delete category because it contains active products.');
        }

        $this->model->delete($id);
        return $this->respondDeleted(['message' => 'Category deleted successfully']);
    }
}
