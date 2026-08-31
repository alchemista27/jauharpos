<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE inventory (
                id                  SERIAL PRIMARY KEY,
                product_id          INT           NOT NULL UNIQUE REFERENCES products(id) ON DELETE CASCADE,
                stock_quantity      INT           NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
                low_stock_threshold INT           NOT NULL DEFAULT 10,
                last_updated        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query("CREATE INDEX idx_inventory_low_stock ON inventory (stock_quantity, low_stock_threshold) WHERE stock_quantity <= low_stock_threshold");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS inventory CASCADE");
    }
}
