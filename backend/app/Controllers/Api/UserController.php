<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel;

class UserController extends ResourceController
{
    protected $modelName = 'App\Models\UserModel';
    protected $format    = 'json';

    public function index()
    {
        $users = $this->model->where('is_active', true)->findAll();
        // unset password hash before returning
        foreach ($users as &$user) {
            unset($user->password_hash);
        }
        return $this->respond($users);
    }

    public function create()
    {
        $rules = [
            'username'  => 'required|is_unique[users.username]',
            'password'  => 'required|min_length[6]',
            'full_name' => 'required',
            'role'      => 'required|in_list[admin,cashier]'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = [
            'username'      => $this->request->getVar('username'),
            'password_hash' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
            'full_name'     => $this->request->getVar('full_name'),
            'role'          => $this->request->getVar('role'),
            'is_active'     => true
        ];

        $this->model->insert($data);
        return $this->respondCreated(['message' => 'User created successfully', 'id' => $this->model->insertID()]);
    }

    public function update($id = null)
    {
        $user = $this->model->find($id);
        if (!$user) {
            return $this->failNotFound('User not found');
        }

        $rules = [
            'username'  => "required|is_unique[users.username,id,{$id}]",
            'full_name' => 'required',
            'role'      => 'required|in_list[admin,cashier]'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $data = [
            'username'  => $this->request->getVar('username'),
            'full_name' => $this->request->getVar('full_name'),
            'role'      => $this->request->getVar('role'),
        ];

        $password = $this->request->getVar('password');
        if (!empty($password)) {
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        // Prevent changing own role if admin
        if ($this->request->user->id == $id && $data['role'] !== 'admin') {
            return $this->fail('You cannot remove your own admin privileges.');
        }

        $this->model->update($id, $data);
        return $this->respond(['message' => 'User updated successfully']);
    }

    public function delete($id = null)
    {
        $user = $this->model->find($id);
        if (!$user) {
            return $this->failNotFound('User not found');
        }

        // Prevent deleting the last admin
        if ($user->role === 'admin') {
            $adminCount = $this->model->where('role', 'admin')->where('is_active', true)->countAllResults();
            if ($adminCount <= 1) {
                return $this->fail('Cannot delete the last admin user.');
            }
        }

        // Prevent self-deletion
        if ($this->request->user->id == $id) {
            return $this->fail('You cannot delete yourself.');
        }

        // Soft delete
        $this->model->update($id, ['is_active' => false]);
        return $this->respondDeleted(['message' => 'User deleted successfully']);
    }
}
