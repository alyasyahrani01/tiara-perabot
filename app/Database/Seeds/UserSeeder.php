<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // Password akun dummy admin: Admin12345
        // Password akun dummy pelanggan: Password123
        $adminHash    = password_hash('Admin12345', PASSWORD_DEFAULT);
        $customerHash = password_hash('Password123', PASSWORD_DEFAULT);

        $users = [
            ['id' => 1, 'name' => 'Admin Tiara Perabot',  'email' => 'admin@tiaraperabot.test',    'phone' => '081200000001', 'password_hash' => $adminHash,    'role' => 'admin',    'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'name' => 'Pelanggan Demo',       'email' => 'demo@tiaraperabot.test',     'phone' => '081200000002', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'name' => 'Aulia Rahmawati',      'email' => 'aulia@example.com',          'phone' => '081200000003', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'name' => 'Dimas Prasetyo',      'email' => 'dimas@example.com',          'phone' => '081200000004', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'name' => 'Rina Marlina',         'email' => 'rina@example.com',           'phone' => '081200000005', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'name' => 'Fajar Nugroho',        'email' => 'fajar@example.com',          'phone' => '081200000006', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'name' => 'Siti Nurhaliza',       'email' => 'siti@example.com',           'phone' => '081200000007', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'name' => 'Putri Anggraini',      'email' => 'putri@example.com',          'phone' => '081200000008', 'password_hash' => $customerHash, 'role' => 'customer', 'created_at' => $now, 'updated_at' => $now],
        ];

        $this->db->table('users')->insertBatch($users);
    }
}