<?php

namespace App\Controllers;

// Menggunakan BaseController bawaan CI4
use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    // ==============================
    // HALAMAN DASHBOARD
    // URL: /dashboard
    // ==============================
    public function index()
    {
        // Mengecek apakah user sudah login
        // Jika belum login, redirect ke halaman login ("/")
        if (!session()->get('login')) {
            return redirect()->to('/');
        }

        // Jika sudah login, tampilkan halaman dashboard
        return view('dashboard_view');
    }
}
