<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // Proteksi halaman, tendang ke login jika belum ada session
        if(!session()->get('logged_in')){
            return redirect()->to('/auth');
        }

        $data = [
            'title' => 'Dashboard'
        ];
        
        return view('dashboard', $data);
    }
}