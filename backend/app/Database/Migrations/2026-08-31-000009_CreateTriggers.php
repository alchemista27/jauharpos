<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTriggers extends Migration
{
    public function up()
    {
        // Function to auto-update the updated_at column
        $this->db->query("
            CREATE OR REPLACE FUNCTION update_updated_at_column()
            RETURNS TRIGGER AS $$
            BEGIN
                NEW.updated_at = CURRENT_TIMESTAMP;
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ");

        // Apply to tables with updated_at
        $this->db->query("
            CREATE TRIGGER trg_users_updated_at
                BEFORE UPDATE ON users
                FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
        ");

        $this->db->query("
            CREATE TRIGGER trg_categories_updated_at
                BEFORE UPDATE ON categories
                FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
        ");

        $this->db->query("
            CREATE TRIGGER trg_products_updated_at
                BEFORE UPDATE ON products
                FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
        ");
    }

    public function down()
    {
        $this->db->query("DROP TRIGGER IF EXISTS trg_products_updated_at ON products");
        $this->db->query("DROP TRIGGER IF EXISTS trg_categories_updated_at ON categories");
        $this->db->query("DROP TRIGGER IF EXISTS trg_users_updated_at ON users");
        $this->db->query("DROP FUNCTION IF EXISTS update_updated_at_column");
    }
}
