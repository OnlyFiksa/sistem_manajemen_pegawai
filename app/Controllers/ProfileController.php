<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    // --- Tampilan Profil (Read) ---
    public function index()
    {
        $empModel = new EmployeeModel();
        $userId = session()->get('user_id');

        $employee = $empModel->select('employees.*, users.name, users.email, departments.department_name, positions.position_name')
                             ->join('users', 'users.id = employees.user_id')
                             ->join('departments', 'departments.id = employees.department_id')
                             ->join('positions', 'positions.id = employees.position_id')
                             ->where('employees.user_id', $userId)
                             ->first();

        if (!$employee) {
            return redirect()->to('/login')->with('error', 'Data profil tidak ditemukan.');
        }

        $data = [
            'title' => 'Profil Saya',
            'employee' => $employee
        ];

        return view('profile/index', $data);
    }

    // --- Form Edit Profil Mandiri ---
    public function edit()
    {
        $empModel = new EmployeeModel();
        $userId = session()->get('user_id');

        $employee = $empModel->select('employees.*, users.name, users.email')
                             ->join('users', 'users.id = employees.user_id')
                             ->where('employees.user_id', $userId)
                             ->first();

        $data = [
            'title' => 'Edit Profil Saya',
            'employee' => $employee,
            'validation' => \Config\Services::validation()
        ];

        return view('profile/edit', $data);
    }

    // --- Proses Update Profil ---
    public function update()
    {
        $empModel = new EmployeeModel();
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $employee = $empModel->where('user_id', $userId)->first();

        // Validasi input
        $rules = [
            'name'  => 'required',
            'phone' => 'required',
            'photo' => 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $fileFoto = $this->request->getFile('photo');
        if ($fileFoto->getError() == 4) {
            $namaFoto = $employee['photo'];
        } else {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/employees', $namaFoto);
            
            // Hapus foto lama jika bukan default
            if ($employee['photo'] != 'default.png' && file_exists('uploads/employees/' . $employee['photo'])) {
                unlink('uploads/employees/' . $employee['photo']);
            }
        }

        // Update Tabel Users (Nama)
        $userModel->update($userId, ['name' => $this->request->getPost('name')]);

        // Update Tabel Employees (HP, Alamat, Foto)
        $empModel->update($employee['id'], [
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'photo'   => $namaFoto
        ]);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui!');
    }
}