<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleToCustomers extends Migration
{
    public function up(): void
    {
        $fields = [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'user',
            ],
        ];

        $this->forge->addColumn('customers', $fields);
    }

    public function down(): void
    {
        $this->forge->dropColumn('customers', 'role');
    }
}
