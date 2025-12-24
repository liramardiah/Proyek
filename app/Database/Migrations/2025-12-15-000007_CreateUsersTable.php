<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsersTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'password_hash' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'user',
            ],
            'customer_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addKey(['role', 'customer_id']);
        $this->forge->createTable('users');

        // Seed default admin and karyawan accounts for first login
        $password = password_hash('password', PASSWORD_DEFAULT);
        $this->db->table('users')->insertBatch([
            [
                'name'          => 'Administrator',
                'username'      => 'admin',
                'email'         => 'admin@laundish.com',
                'password_hash' => $password,
                'role'          => 'admin',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Karyawan',
                'username'      => 'karyawan',
                'email'         => 'staff@laundish.com',
                'password_hash' => $password,
                'role'          => 'karyawan',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropTable('users');
    }
}


