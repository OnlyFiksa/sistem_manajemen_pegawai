<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['position_name' => 'Manager'],
            ['position_name' => 'Full Stack Developer'],
            ['position_name' => 'Staff Administrasi'],
        ];
        
        $this->db->table('positions')->insertBatch($data);
    }
}