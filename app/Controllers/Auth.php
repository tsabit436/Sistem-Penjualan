<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    // halaman login
    public function index()
    {
        return view('auth_view');
    }

    // proses login
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if ($username === 'admin' && $password === 'admin') {
            session()->set([
                'login'    => true,
                'username' => 'admin'
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau Password salah!');
    }

    // logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
