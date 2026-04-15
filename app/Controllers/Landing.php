<?php

namespace App\Controllers;

class Landing extends BaseController
{
    public function index()
    {
        // Jika sudah login, langsung arahkan ke dashboard
        if(session()->get('logged_in')){
            return redirect()->to('/dashboard');
        }
        return view('landing');
    }
}