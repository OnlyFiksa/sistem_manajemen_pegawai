<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DepartmentModel;

class DepartmentController extends BaseController
{
    public function index()
    {
        $model = new DepartmentModel();
        
        $data = [
            'title' => 'Manajemen Departemen',
            'departments' => $model->findAll() // Ambil semua data departemen
        ];

        return view('departments/index', $data);
    }

    // Menampilkan halaman form tambah
    public function create()
    {
        $data = ['title' => 'Tambah Departemen'];
        return view('departments/create', $data);
    }

    // Memproses data simpan ke database
    public function store()
    {
        $model = new DepartmentModel();
        $model->save([
            'department_name' => $this->request->getPost('department_name')
        ]);
        
        return redirect()->to('/departments')->with('success', 'Departemen berhasil ditambahkan!');
    }

    // Menampilkan form edit beserta data lama
    public function edit($id)
    {
        $model = new DepartmentModel();
        $data = [
            'title' => 'Edit Departemen',
            'department' => $model->find($id)
        ];
        return view('departments/edit', $data);
    }

    // Memproses update data ke database
    public function update($id)
    {
        $model = new DepartmentModel();
        $model->update($id, [
            'department_name' => $this->request->getPost('department_name')
        ]);
        
        return redirect()->to('/departments')->with('success', 'Departemen berhasil diperbarui!');
    }

    // Memproses hapus data
    public function delete($id)
    {
        $model = new DepartmentModel();
        $model->delete($id);
        
        return redirect()->to('/departments')->with('success', 'Departemen berhasil dihapus!');
    }
}