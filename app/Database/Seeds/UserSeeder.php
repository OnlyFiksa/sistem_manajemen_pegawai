<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@kantor.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
            ],
            [
                'name'     => 'Taufik Darmawan',
                'email'    => 'taufikdarmawan2005@gmail.com',
                'password' => password_hash('pegawai123', PASSWORD_DEFAULT),
                'role'     => 'pegawai',
            ],
        ];
        
        $this->db->table('users')->insertBatch($data);
    }
}