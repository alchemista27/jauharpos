<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategoriesTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE categories (
                id              SERIAL PRIMARY KEY,
                name            VARCHAR(100) NOT NULL UNIQUE,
                description     TEXT,
                created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS categories CASCADE");
    }
}
