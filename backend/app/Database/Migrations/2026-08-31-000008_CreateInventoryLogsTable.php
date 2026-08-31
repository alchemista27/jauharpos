<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryLogsTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE inventory_logs (
                id              SERIAL PRIMARY KEY,
                product_id      INT          NOT NULL REFERENCES products(id),
                user_id         INT          NOT NULL REFERENCES users(id),
                adjustment_type VARCHAR(20)  NOT NULL
                                CHECK (adjustment_type IN ('restock', 'sale', 'void', 'damage', 'correction', 'return', 'initial', 'other')),
                quantity_change INT          NOT NULL,
                stock_before    INT          NOT NULL,
                stock_after     INT          NOT NULL,
                reference_type  VARCHAR(30),
                reference_id    INT,
                notes           TEXT,
                created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query("CREATE INDEX idx_inv_logs_product ON inventory_logs (product_id)");
        $this->db->query("CREATE INDEX idx_inv_logs_user ON inventory_logs (user_id)");
        $this->db->query("CREATE INDEX idx_inv_logs_type ON inventory_logs (adjustment_type)");
        $this->db->query("CREATE INDEX idx_inv_logs_created ON inventory_logs (created_at)");
        $this->db->query("CREATE INDEX idx_inv_logs_reference ON inventory_logs (reference_type, reference_id)");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS inventory_logs CASCADE");
    }
}
