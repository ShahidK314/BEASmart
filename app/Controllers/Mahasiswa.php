<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        // Memanggil model Mahasiswa yang sudah kita buat sebelumnya
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        // Proteksi halaman agar hanya yang sudah login yang bisa akses
        if(!session()->get('logged_in')){
            return redirect()->to('/auth');
        }

        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->findAll()
        ];
        
        return view('mahasiswa/index', $data);
    }

    public function tambah()
    {
        // Validasi input
        $rules = [
            'nim' => 'required|numeric|is_unique[mahasiswa.nim]',
            'nama_mahasiswa' => 'required|min_length[3]|max_length[100]',
            'program_studi' => 'required|min_length[3]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $this->mahasiswaModel->save([
            'nim'            => $this->request->getPost('nim'),
            'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
            'program_studi'  => $this->request->getPost('program_studi')
        ]);

        session()->setFlashdata('pesan', 'Data mahasiswa berhasil ditambahkan.');
        return redirect()->to('/mahasiswa');
    }

    public function edit()
    {
        $id_mahasiswa = $this->request->getPost('id_mahasiswa');

        // Validasi input
        $rules = [
            'nim' => 'required|numeric|is_unique[mahasiswa.nim,id_mahasiswa,' . $id_mahasiswa . ']',
            'nama_mahasiswa' => 'required|min_length[3]|max_length[100]',
            'program_studi' => 'required|min_length[3]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $this->mahasiswaModel->save([
            'id_mahasiswa'   => $id_mahasiswa,
            'nim'            => $this->request->getPost('nim'),
            'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
            'program_studi'  => $this->request->getPost('program_studi')
        ]);

        session()->setFlashdata('pesan', 'Data mahasiswa berhasil diperbarui.');
        return redirect()->to('/mahasiswa');
    }

    public function hapus($id)
    {
        $this->mahasiswaModel->delete($id);
        session()->setFlashdata('pesan', 'Data mahasiswa berhasil dihapus.');
        return redirect()->to('/mahasiswa');
    }
}