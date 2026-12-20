<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class DeliveryController extends ResourceController
{
    protected $format = 'json';
    private array $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('delivery_orders d')
            ->select('d.*, t.invoice_number, u.full_name AS creator_name')
            ->join('transactions t', 't.id = d.transaction_id', 'left')
            ->join('users u', 'u.id = d.created_by', 'left');
        if ($status = $this->request->getVar('status')) $builder->where('d.status', $status);
        if ($search = $this->request->getVar('search')) {
            $builder->groupStart()->like('d.tracking_number', $search)->orLike('d.customer_name', $search)->orLike('d.customer_phone', $search)->groupEnd();
        }
        return $this->respond($builder->orderBy('d.created_at', 'DESC')->get()->getResult());
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();
        $order = $db->table('delivery_orders d')->select('d.*, t.invoice_number')->join('transactions t', 't.id = d.transaction_id', 'left')->where('d.id', $id)->get()->getRow();
        if (!$order) return $this->failNotFound('Delivery order tidak ditemukan.');
        $order->history = $db->table('delivery_status_logs l')->select('l.*, u.full_name AS changed_by_name')->join('users u', 'u.id = l.changed_by', 'left')->where('delivery_order_id', $id)->orderBy('l.created_at', 'ASC')->get()->getResult();
        return $this->respond($order);
    }

    public function create()
    {
        $payload = $this->request->getJSON(true) ?? [];
        foreach (['customer_name', 'delivery_address'] as $field) {
            if (trim((string) ($payload[$field] ?? '')) === '') return $this->failValidationErrors([$field => 'Field wajib diisi.']);
        }
        $db = \Config\Database::connect();
        $db->transStart();
        $date = date('Ymd');
        $last = $db->table('delivery_orders')->select('tracking_number')->like('tracking_number', "DEL-{$date}-", 'after')->orderBy('tracking_number', 'DESC')->get(1)->getRow();
        $sequence = $last ? (int) substr($last->tracking_number, -4) + 1 : 1;
        $tracking = "DEL-{$date}-" . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
        $data = [
            'tracking_number' => $tracking,
            'transaction_id' => $payload['transaction_id'] ?? null,
            'customer_name' => trim($payload['customer_name']),
            'customer_phone' => trim((string) ($payload['customer_phone'] ?? '')) ?: null,
            'delivery_address' => trim($payload['delivery_address']),
            'courier_name' => trim((string) ($payload['courier_name'] ?? '')) ?: null,
            'scheduled_at' => $payload['scheduled_at'] ?? null,
            'notes' => trim((string) ($payload['notes'] ?? '')) ?: null,
            'created_by' => (int) $this->request->user->id
        ];
        $db->table('delivery_orders')->insert($data);
        $id = $db->insertID();
        $db->table('delivery_status_logs')->insert(['delivery_order_id' => $id, 'status' => 'pending', 'notes' => 'Delivery order dibuat', 'changed_by' => (int) $this->request->user->id]);
        $db->transComplete();
        if ($db->transStatus() === false) return $this->failServerError('Delivery order gagal dibuat.');
        return $this->respondCreated(['id' => $id, 'tracking_number' => $tracking, 'status' => 'pending']);
    }

    public function updateStatus($id)
    {
        $payload = $this->request->getJSON(true) ?? [];
        $status = $payload['status'] ?? '';
        if (!in_array($status, $this->statuses, true)) return $this->failValidationErrors(['status' => 'Status delivery tidak valid.']);
        $db = \Config\Database::connect();
        $order = $db->table('delivery_orders')->where('id', $id)->get()->getRow();
        if (!$order) return $this->failNotFound('Delivery order tidak ditemukan.');
        if ($order->status === 'delivered' || $order->status === 'cancelled') return $this->fail('Delivery order sudah berstatus final.');
        $db->transStart();
        $db->table('delivery_orders')->update(['status' => $status, 'delivered_at' => $status === 'delivered' ? date('Y-m-d H:i:s') : null, 'updated_at' => date('Y-m-d H:i:s')], ['id' => $id]);
        $db->table('delivery_status_logs')->insert(['delivery_order_id' => $id, 'status' => $status, 'notes' => $payload['notes'] ?? null, 'changed_by' => (int) $this->request->user->id]);
        $db->transComplete();
        if ($db->transStatus() === false) return $this->failServerError('Status delivery gagal diperbarui.');
        return $this->respond(['message' => 'Status delivery diperbarui.', 'status' => $status]);
    }
}
