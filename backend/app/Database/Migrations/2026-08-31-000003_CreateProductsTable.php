<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductsTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE products (
                id              SERIAL PRIMARY KEY,
                sku             VARCHAR(50)    NOT NULL UNIQUE,
                barcode         VARCHAR(50)    UNIQUE,
                name            VARCHAR(255)   NOT NULL,
                category_id     INT            REFERENCES categories(id) ON DELETE SET NULL,
                cost_price      DECIMAL(12,2)  NOT NULL CHECK (cost_price >= 0),
                selling_price   DECIMAL(12,2)  NOT NULL CHECK (selling_price >= 0),
                unit            VARCHAR(20)    NOT NULL DEFAULT 'pcs',
                is_active       BOOLEAN        NOT NULL DEFAULT TRUE,
                created_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query("CREATE INDEX idx_products_category ON products (category_id)");
        $this->db->query("CREATE INDEX idx_products_name ON products USING gin (to_tsvector('indonesian', name))");
        $this->db->query("CREATE INDEX idx_products_sku_active ON products (sku) WHERE is_active = TRUE");
        $this->db->query("CREATE INDEX idx_products_barcode ON products (barcode) WHERE barcode IS NOT NULL");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS products CASCADE");
    }
}
