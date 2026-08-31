<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->db->query("
            CREATE TABLE payments (
                id                  SERIAL PRIMARY KEY,
                transaction_id      INT            NOT NULL REFERENCES transactions(id) ON DELETE CASCADE,
                payment_method      VARCHAR(50)    NOT NULL DEFAULT 'cash'
                                    CHECK (payment_method IN ('cash', 'qris', 'credit_card', 'debit_card', 'bank_transfer', 'e_wallet')),
                amount_paid         DECIMAL(12,2)  NOT NULL CHECK (amount_paid >= 0),
                change_due          DECIMAL(12,2)  NOT NULL DEFAULT 0 CHECK (change_due >= 0),
                payment_status      VARCHAR(20)    NOT NULL DEFAULT 'paid'
                                    CHECK (payment_status IN ('paid', 'pending', 'failed', 'refunded')),
                gateway_reference   VARCHAR(255),
                gateway_response    JSONB,
                created_at          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->query("CREATE INDEX idx_payments_transaction ON payments (transaction_id)");
        $this->db->query("CREATE INDEX idx_payments_method ON payments (payment_method)");
        $this->db->query("CREATE INDEX idx_payments_status ON payments (payment_status)");
    }

    public function down()
    {
        $this->db->query("DROP TABLE IF EXISTS payments CASCADE");
    }
}
