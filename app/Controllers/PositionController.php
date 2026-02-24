<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PositionModel;

class PositionController extends BaseController
{
    public function index()
    {
        $model = new PositionModel();
        $data = [
            'title' => 'Manajemen Jabatan',
            'positions' => $model->findAll()
        ];
        return view('positions/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Jabatan'];
        return view('positions/create', $data);
    }

    public function store()
    {
        $model = new PositionModel();
        $model->save([
            'position_name' => $this->request->getPost('position_name')
        ]);
        
        return redirect()->to('/positions')->with('success', 'Jabatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $model = new PositionModel();
        $data = [
            'title' => 'Edit Jabatan',
            'position' => $model->find($id)
        ];
        return view('positions/edit', $data);
    }

    public function update($id)
    {
        $model = new PositionModel();
        $model->update($id, [
            'position_name' => $this->request->getPost('position_name')
        ]);
        
        return redirect()->to('/positions')->with('success', 'Jabatan berhasil diperbarui!');
    }

    public function delete($id)
    {
        $model = new PositionModel();
        $model->delete($id);
        
        return redirect()->to('/positions')->with('success', 'Jabatan berhasil dihapus!');
    }
}