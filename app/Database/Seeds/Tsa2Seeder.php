<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Tsa2Seeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->where('username', 'laenrera')->update([
            'password' => password_hash('password123', PASSWORD_DEFAULT),
        ]);
    }
}
