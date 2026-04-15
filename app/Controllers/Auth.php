<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika user sudah login, langsung arahkan ke dashboard
        if(session()->get('logged_in')){
            return redirect()->to('/dashboard');
        }
        return view('login');
    }

    public function process()
    {
        // Validasi input
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Username dan password harus diisi dengan benar.');
            return redirect()->back()->withInput();
        }

        $users = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $dataUser = $users->where('username', $username)->first();

        if ($dataUser) {
            // Mengecek password hash
            if (password_verify($password, $dataUser['password'])) {
                session()->set([
                    'id_user'      => $dataUser['id_user'],
                    'username'     => $dataUser['username'],
                    'nama_lengkap' => $dataUser['nama_lengkap'],
                    'role'         => $dataUser['role'],
                    'logged_in'    => TRUE
                ]);
                return redirect()->to('/dashboard');
            } else {
                session()->setFlashdata('error', 'Password Salah!');
                return redirect()->back();
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan!');
            return redirect()->back();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}