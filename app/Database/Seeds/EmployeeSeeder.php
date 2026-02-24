<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'       => 2,
                'department_id' => 1,
                'position_id'   => 2,
                'nip'           => 'EMP-2026001',
                'gender'        => 'L',
                'phone'         => '081234567890',
                'address'       => 'Jl. Margonda Raya, Depok',
                'photo'         => 'default.png',
                'salary'        => 8500000.00,
                'created_at'    => date('Y-m-d H:i:s'),
            ]
        ];
        
        $this->db->table('employees')->insertBatch($data);
    }
}