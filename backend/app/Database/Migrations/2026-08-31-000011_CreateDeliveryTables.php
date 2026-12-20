<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDeliveryTables extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE delivery_orders (
            id SERIAL PRIMARY KEY,
            tracking_number VARCHAR(40) NOT NULL UNIQUE,
            transaction_id INT REFERENCES transactions(id) ON DELETE SET NULL,
            customer_name VARCHAR(120) NOT NULL,
            customer_phone VARCHAR(30),
            delivery_address TEXT NOT NULL,
            courier_name VARCHAR(120),
            status VARCHAR(20) NOT NULL DEFAULT 'pending' CHECK (status IN ('pending', 'processing', 'shipped', 'delivered', 'cancelled')),
            scheduled_at TIMESTAMP,
            delivered_at TIMESTAMP,
            notes TEXT,
            created_by INT NOT NULL REFERENCES users(id),
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )");
        $this->db->query('CREATE INDEX idx_delivery_status ON delivery_orders (status)');
        $this->db->query('CREATE INDEX idx_delivery_created ON delivery_orders (created_at)');
        $this->db->query("CREATE TABLE delivery_status_logs (
            id SERIAL PRIMARY KEY,
            delivery_order_id INT NOT NULL REFERENCES delivery_orders(id) ON DELETE CASCADE,
            status VARCHAR(20) NOT NULL,
            notes TEXT,
            changed_by INT NOT NULL REFERENCES users(id),
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )");
        $this->db->query('CREATE INDEX idx_delivery_logs_order ON delivery_status_logs (delivery_order_id, created_at)');
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS delivery_status_logs CASCADE');
        $this->db->query('DROP TABLE IF EXISTS delivery_orders CASCADE');
    }
}
