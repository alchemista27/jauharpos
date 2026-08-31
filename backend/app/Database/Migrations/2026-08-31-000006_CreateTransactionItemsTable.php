<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionItemsTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE transaction_items (
                id                      SERIAL PRIMARY KEY,
                transaction_id          INT            NOT NULL REFERENCES transactions(id) ON DELETE CASCADE,
                product_id              INT            NOT NULL REFERENCES products(id),
                product_name_snapshot   VARCHAR(255)   NOT NULL,
                sku_snapshot            VARCHAR(50)    NOT NULL,
                quantity                INT            NOT NULL CHECK (quantity > 0),
                unit_price              DECIMAL(12,2)  NOT NULL CHECK (unit_price >= 0),
                unit_cost               DECIMAL(12,2)  NOT NULL CHECK (unit_cost >= 0),
                subtotal                DECIMAL(12,2)  NOT NULL CHECK (subtotal >= 0),
                subtotal_cost           DECIMAL(12,2)  NOT NULL CHECK (subtotal_cost >= 0)
            )
        ");

        $this->db->query("CREATE INDEX idx_txn_items_transaction ON transaction_items (transaction_id)");
        $this->db->query("CREATE INDEX idx_txn_items_product ON transaction_items (product_id)");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS transaction_items CASCADE");
    }
}
