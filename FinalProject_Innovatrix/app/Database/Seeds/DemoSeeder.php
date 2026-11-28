<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('users')->insert([
            'username' => 'laenrera',
            'full_name' => 'Luis Adrian Enrera',
            'password' => password_hash('IT0049', PASSWORD_DEFAULT),
            'created_at' => $now,
        ]);
        $this->db->table('customers')->insertBatch([
            ['full_name' => 'Matthew Arcellana', 'email' => 'mtarcellana@fit.edu.ph', 'phone' => '09171234567', 'created_at' => $now],
            ['full_name' => 'Nicole Guillermo', 'email' => 'nguillermo@fit.edu.ph', 'phone' => '09181234567', 'created_at' => $now],
        ]);
        $this->db->table('products')->insertBatch([
            ['name' => 'Carbon Paddle Pro', 'price' => 4890.00, 'stock_quantity' => 18, 'created_at' => $now],
            ['name' => 'Tournament Ball Set', 'price' => 780.00, 'stock_quantity' => 42, 'created_at' => $now],
            ['name' => 'Court Grip Tape', 'price' => 245.00, 'stock_quantity' => 7, 'created_at' => $now],
        ]);
    }
}
