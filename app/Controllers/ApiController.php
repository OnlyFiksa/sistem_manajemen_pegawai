<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\EmployeeModel;

class ApiController extends ResourceController
{
    use ResponseTrait;

    // GET /api/employees (Ambil Semua Data)
    public function index()
    {
        $model = new EmployeeModel();
        // Menggunakan fungsi join yang sudah kita buat di EmployeeModel
        $data = $model->getAllEmployees();
        return $this->respond($data, 200);
    }

    // GET /api/employees/{id} (Ambil Satu Data)
    public function show($id = null)
    {
        $model = new EmployeeModel();
        $data = $model->select('employees.*, users.name, users.email, departments.department_name, positions.position_name')
                      ->join('users', 'users.id = employees.user_id')
                      ->join('departments', 'departments.id = employees.department_id')
                      ->join('positions', 'positions.id = employees.position_id')
                      ->find($id);

        if ($data) {
            return $this->respond($data, 200);
        }
        return $this->failNotFound("Pegawai dengan ID $id tidak ditemukan.");
    }

    // POST /api/employees (Tambah Data)
    public function create()
    {
        $model = new EmployeeModel();
        $data = $this->request->getPost(); // Mengambil data dari Body (form-data)

        if ($model->insert($data)) {
            return $this->respondCreated([
                'status' => 201,
                'message' => 'Data pegawai berhasil ditambahkan via API',
                'data' => $data
            ]);
        }
        return $this->fail($model->errors());
    }

    // PUT /api/employees/{id} (Update Data)
    public function update($id = null)
    {
        $model = new EmployeeModel();
        // Untuk PUT, kita ambil data dari JSON atau Raw Input
        $data = $this->request->getRawInput(); 

        if ($model->update($id, $data)) {
            return $this->respond([
                'status' => 200,
                'message' => "Data pegawai ID $id berhasil diupdate."
            ]);
        }
        return $this->fail("Gagal mengupdate data.");
    }

    // DELETE /api/employees/{id} (Hapus Data)
    public function delete($id = null)
    {
        $model = new EmployeeModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted([
                'status' => 200,
                'message' => "Data pegawai ID $id telah dihapus."
            ]);
        }
        return $this->failNotFound("ID $id tidak ditemukan.");
    }
}