<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['department_name' => 'IT & Engineering'],
            ['department_name' => 'Human Resources'],
            ['department_name' => 'Finance & Accounting'],
        ];
        
        $this->db->table('departments')->insertBatch($data);
    }
}