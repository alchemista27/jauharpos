<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE transactions (
                id              SERIAL PRIMARY KEY,
                invoice_number  VARCHAR(30)    NOT NULL UNIQUE,
                user_id         INT            NOT NULL REFERENCES users(id),
                total_amount    DECIMAL(12,2)  NOT NULL CHECK (total_amount >= 0),
                total_cogs      DECIMAL(12,2)  NOT NULL CHECK (total_cogs >= 0),
                total_profit    DECIMAL(12,2)  NOT NULL DEFAULT 0,
                status          VARCHAR(20)    NOT NULL DEFAULT 'completed'
                                CHECK (status IN ('completed', 'voided', 'pending')),
                notes           TEXT,
                created_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query("CREATE INDEX idx_transactions_user ON transactions (user_id)");
        $this->db->query("CREATE INDEX idx_transactions_status ON transactions (status)");
        $this->db->query("CREATE INDEX idx_transactions_created ON transactions (created_at)");
        $this->db->query("CREATE INDEX idx_transactions_date_user ON transactions (DATE(created_at), user_id)");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS transactions CASCADE");
    }
}
