<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // Menampilkan halaman form login
    public function index()
    {
        // Kalau user sudah punya session (sudah login), tendang langsung ke dashboard
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') == 'admin') {
                return redirect()->to('/departments'); // Nanti kita buat route admin
            } else {
                return redirect()->to('/profile'); // Nanti kita buat route pegawai
            }
        }
        
        return view('auth/login');
    }

    // Memproses data yang dikirim dari form
    public function login()
    {
        $userModel = new UserModel();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email di database
        $user = $userModel->where('email', $email)->first();

        // Kalau emailnya ketemu
        if ($user) {
            // Cek apakah password inputan cocok dengan hash password di database
            if (password_verify($password, $user['password'])) {
                
                // Jika cocok, simpan data identitas ke dalam Session
                session()->set([
                    'user_id'    => $user['id'],
                    'name'       => $user['name'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'isLoggedIn' => true
                ]);

                // Arahkan sesuai jabatannya (Multi Role)
                if ($user['role'] == 'admin') {
                    return redirect()->to('/departments'); // Admin masuk ke master data
                } else {
                    return redirect()->to('/profile'); // Pegawai masuk ke profil sendiri
                }
            } else {
                return redirect()->back()->with('error', 'Password Anda salah!');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan!');
        }
    }

    // Menghapus session saat logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}