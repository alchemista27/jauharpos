<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE users (
                id              SERIAL PRIMARY KEY,
                username        VARCHAR(50)  NOT NULL UNIQUE,
                password_hash   VARCHAR(255) NOT NULL,
                full_name       VARCHAR(100) NOT NULL,
                role            VARCHAR(20)  NOT NULL DEFAULT 'cashier'
                                CHECK (role IN ('admin', 'cashier')),
                is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
                created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $this->db->query("CREATE INDEX idx_users_username_active ON users (username) WHERE is_active = TRUE");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS users CASCADE");
    }
}
