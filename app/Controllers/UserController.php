<?php

namespace App\Controllers;

// Gunakan BaseController agar bisa menggunakan library session
use App\Controllers\BaseController;

class UserController extends BaseController
{
    // Method untuk menampilkan halaman profil
    public function profile()
    {
        // 1. Memanggil library session
        $session = session();

        // 2. Mengambil data dari session yang disimpan saat login sebelumnya.
        // Pastikan kunci (key) session-nya ('username', 'email', 'role') sesuai dengan yang Anda buat saat proses login.
        $data = [
            'title'      => 'Profil Pengguna | Aplikasi Saya', // Judul tab browser
            'username'   => $session->get('username'),
            'role'       => $session->get('role'),
            'email'      => $session->get('email'),
            'loginTime'  => $session->get('loginTime'), // Pastikan data ini juga disimpan saat login
            'isLoggedIn' => $session->get('isLoggedIn'),
        ];

        // 3. Menampilkan view bernama 'profile.php' dan mengirimkan data pengguna
        return view('profile', $data);
    }
}