<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddArchiveFlags extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'is_archived' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'image',
            ],
        ]);

        $this->forge->addColumn('customers', [
            'is_archived' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'phone',
            ],
        ]);

        $this->forge->addColumn('users', [
            'is_archived' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'after' => 'avatar',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'is_archived');
        $this->forge->dropColumn('customers', 'is_archived');
        $this->forge->dropColumn('users', 'is_archived');
    }
}