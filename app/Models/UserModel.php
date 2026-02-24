<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    
    // Kolom yang diizinkan untuk diisi/diambil
    protected $allowedFields    = ['name', 'email', 'password', 'role']; 
}