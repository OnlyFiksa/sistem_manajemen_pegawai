<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table            = 'employees';
    protected $primaryKey       = 'id';
    
    // Semua kolom ini wajib didaftarkan supaya bisa diisi lewat form
    protected $allowedFields    = [
        'user_id', 'department_id', 'position_id', 'nip', 
        'gender', 'phone', 'address', 'photo', 'salary'
    ];

    // Fungsi khusus untuk mengambil semua data pegawai beserta relasinya
    // Ini digunakan untuk menampilkan data di halaman tabel index (Task 5 Read)
    public function getAllEmployees()
    {
        return $this->select('employees.*, users.name, users.email, departments.department_name, positions.position_name')
                    ->join('users', 'users.id = employees.user_id')
                    ->join('departments', 'departments.id = employees.department_id')
                    ->join('positions', 'positions.id = employees.position_id')
                    ->findAll();
    }
}