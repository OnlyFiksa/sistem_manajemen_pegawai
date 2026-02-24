<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;

class EmployeeController extends BaseController
{
    public function index()
    {
        $model = new EmployeeModel();
        $data = [
            'title' => 'Manajemen Pegawai',
            'employees' => $model->getAllEmployees()
        ];
        return view('employees/index', $data);
    }

    public function create()
    {
        $deptModel = new DepartmentModel();
        $posModel = new PositionModel();

        $data = [
            'title' => 'Tambah Pegawai Baru',
            'departments' => $deptModel->findAll(),
            'positions' => $posModel->findAll(),
            'nextNip' => $this->generateNIP(), // Kirim preview NIP
            'validation' => \Config\Services::validation() 
        ];

        return view('employees/create', $data);
    }

    public function store()
    {
        // Validasi dengan pesan error informatif
        $rules = [
            'name'  => 'required',
            'email' => 'required|valid_email|is_unique[users.email]',
            'photo' => 'uploaded[photo]|max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ];

        $errors = [
            'email' => ['is_unique' => 'Email ini sudah dipakai user lain!'],
            'photo' => [
                'uploaded' => 'Foto pegawai wajib diupload!',
                'is_image' => 'File yang Anda pilih bukan gambar!',
                'max_size' => 'Ukuran foto maksimal 2MB!',
                'mime_in'  => 'Format foto ditolak! Gunakan hanya JPG, JPEG, atau PNG.'
            ]
        ];

        if (!$this->validate($rules, $errors)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $finalNip = $this->generateNIP();
        $fileFoto = $this->request->getFile('photo');
        $namaFoto = $fileFoto->getRandomName();
        $fileFoto->move('uploads/employees', $namaFoto); 

        $userModel = new UserModel();
        $employeeModel = new EmployeeModel();

        // Transaksi Simpan
        $userModel->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash('pegawai123', PASSWORD_DEFAULT),
            'role'     => 'pegawai'
        ]);
        
        $userId = $userModel->insertID();

        $employeeModel->save([
            'user_id'       => $userId,
            'department_id' => $this->request->getPost('department_id'),
            'position_id'   => $this->request->getPost('position_id'),
            'nip'           => $finalNip,
            'gender'        => $this->request->getPost('gender'),
            'phone'         => $this->request->getPost('phone'),
            'address'       => $this->request->getPost('address'),
            'salary'        => $this->request->getPost('salary'),
            'photo'         => $namaFoto,
            'created_at'    => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/employees')->with('success', "Pegawai berhasil disimpan dengan NIP: $finalNip");
    }

    public function edit($id)
    {
        $empModel = new EmployeeModel();
        $deptModel = new DepartmentModel();
        $posModel = new PositionModel();

        $employee = $empModel->select('employees.*, users.name, users.email')
                             ->join('users', 'users.id = employees.user_id')
                             ->where('employees.id', $id)
                             ->first();

        $data = [
            'title' => 'Edit Data Pegawai',
            'employee' => $employee,
            'departments' => $deptModel->findAll(),
            'positions' => $posModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('employees/edit', $data);
    }

    public function update($id)
    {
        $empModel = new EmployeeModel();
        $userModel = new UserModel();
        $lama = $empModel->find($id);
        $userId = $lama['user_id'];

        $rules = [
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'photo' => 'max_size[photo,2048]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]'
        ];

        $errors = [
            'photo' => [
                'is_image' => 'File yang Anda pilih bukan gambar!',
                'mime_in'  => 'Hanya boleh upload gambar berformat JPG, JPEG, atau PNG!',
                'max_size' => 'Ukuran foto maksimal 2MB!'
            ]
        ];

        if (!$this->validate($rules, $errors)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $fileFoto = $this->request->getFile('photo');
        if ($fileFoto->getError() == 4) {
            $namaFoto = $lama['photo'];
        } else {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/employees', $namaFoto);
            if ($lama['photo'] != 'default.png' && file_exists('uploads/employees/' . $lama['photo'])) {
                unlink('uploads/employees/' . $lama['photo']);
            }
        }

        $userModel->update($userId, [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ]);

        $empModel->update($id, [
            'department_id' => $this->request->getPost('department_id'),
            'position_id'   => $this->request->getPost('position_id'),
            'gender'        => $this->request->getPost('gender'),
            'phone'         => $this->request->getPost('phone'),
            'address'       => $this->request->getPost('address'),
            'salary'        => $this->request->getPost('salary'),
            'photo'         => $namaFoto
        ]);

        return redirect()->to('/employees')->with('success', 'Data Pegawai berhasil diperbarui!');
    }

    public function delete($id)
    {
        $empModel = new EmployeeModel();
        $userModel = new UserModel();
        $employee = $empModel->find($id);

        if ($employee['photo'] != 'default.png' && file_exists('uploads/employees/' . $employee['photo'])) {
            unlink('uploads/employees/' . $employee['photo']);
        }

        $userModel->delete($employee['user_id']);
        return redirect()->to('/employees')->with('success', 'Data Pegawai berhasil dihapus!');
    }

    private function generateNIP()
    {
        $model = new EmployeeModel();
        $tahun = date('Y');
        $prefix = "EMP-" . $tahun;

        $lastEmployee = $model->like('nip', $prefix, 'after')
                              ->orderBy('nip', 'DESC')
                              ->first();

        if ($lastEmployee) {
            $lastSequence = substr($lastEmployee['nip'], -3);
            $newSequence = intval($lastSequence) + 1;
        } else {
            $newSequence = 1;
        }

        return $prefix . str_pad($newSequence, 3, '0', STR_PAD_LEFT);
    }
}