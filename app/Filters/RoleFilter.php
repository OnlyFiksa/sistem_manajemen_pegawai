<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Cek apakah user sudah login atau belum
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah hak aksesnya sesuai dengan yang diminta di Routes
        if ($arguments && session()->get('role') !== $arguments[0]) {
            
            // Jika dia pegawai tapi maksa masuk rute admin, kembalikan ke profil
            if (session()->get('role') == 'pegawai') {
                return redirect()->to('/profile');
            }
            
            // Jika dia admin tapi nyasar, kembalikan ke dashboard admin
            if (session()->get('role') == 'admin') {
                return redirect()->to('/departments');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu diisi untuk kasus ini
    }
}