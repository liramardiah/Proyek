<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['code' => 'admin', 'name' => 'Administrator'],
            ['code' => 'karyawan', 'name' => 'Karyawan'],
            ['code' => 'user', 'name' => 'Pengguna'],
        ];

        foreach ($data as $row) {
            $this->db->table('roles')->insert($row);
        }
    }
}
