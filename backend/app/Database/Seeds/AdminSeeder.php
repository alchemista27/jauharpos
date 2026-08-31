<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username'      => 'admin',
            'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
            'full_name'     => 'Administrator',
            'role'          => 'admin'
        ];

        // Only insert if not exists
        $user = $this->db->table('users')->where('username', 'admin')->get()->getRow();
        if (!$user) {
            $this->db->table('users')->insert($data);
        }
    }
}
