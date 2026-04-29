<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
   function __construct()
{
    helper('form');
}
// app/Controllers/AuthController.php (Ubah Fungsi login() saja)

public function login()
{
    if ($this->request->getPost()) {
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        // --- UBAH BARIS INI: Tambahkan 'email' ---
        $dataUser = [
            'username' => 'Siska Muthoharoh', 
            'password' => '202cb962ac59075b964b07152d234b70', 
            'role'     => 'admin',
            'email'    => '111202416064@mhs.dinus.ac.id' // Tambahkan email contoh di sini
        ]; // passw 123
        // ------------------------------------------

        if ($username == $dataUser['username']) {
            if (md5($password) == $dataUser['password']) {
                
                // --- UBAH BAGIAN INI: Tambahkan email dan loginTime ---
                session()->set([
                    'username'   => $dataUser['username'],
                    'role'       => $dataUser['role'],
                    
                    // --- PASTIKAN DUA BARIS INI DITAMBAHKAN ---
                    'email'      => $dataUser['email'], // Ambil email yang baru ditambahkan
                    'loginTime'  => date('Y-m-d H:i:s'), // Buat waktu login saat ini
                    // ------------------------------------------
                    
                    'isLoggedIn' => TRUE
                ]);
                // -----------------------------------------------------

                return redirect()->to(base_url('/'));
            } else {
                session()->setFlashdata('failed', 'Username & Password Salah');
                return redirect()->back();
            }
        } else {
            session()->setFlashdata('failed', 'Username Tidak Ditemukan');
            return redirect()->back();
            }
    } else {
        return view('v_login');
    }
}

public function logout()
{
    session()->destroy();
    return redirect()->to('login');
}
}
