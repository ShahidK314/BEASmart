<?php

namespace App\Controllers;

use App\Models\KriteriaModel;

class Kriteria extends BaseController
{
    protected $kriteriaModel;

    public function __construct()
    {
        // Memanggil model Kriteria yang sudah kita buat sebelumnya
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index()
    {
        // Proteksi halaman
        if(!session()->get('logged_in')){
            return redirect()->to('/auth');
        }

        $data = [
            'title' => 'Data Kriteria',
            'kriteria' => $this->kriteriaModel->findAll()
        ];
        
        return view('kriteria/index', $data);
    }

    public function tambah()
    {
        // Validasi input
        $rules = [
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria]|max_length[10]',
            'nama_kriteria' => 'required|min_length[3]|max_length[100]',
            'bobot' => 'required|numeric|greater_than[0]|less_than_equal_to[1]',
            'sifat_kriteria' => 'required|in_list[Benefit,Cost]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }
        // Cek total bobot saat ini
        $newBobot = floatval($this->request->getPost('bobot'));
        $existingTotal = floatval($this->kriteriaModel->select('SUM(bobot) as total')->first()['total'] ?? 0);

        if ($existingTotal + $newBobot > 1.01) {
            session()->setFlashdata('error', 'Total bobot tidak boleh lebih dari 1. Kurangi nilai bobot atau ubah kriteria lain terlebih dahulu.');
            return redirect()->back()->withInput();
        }

        $this->kriteriaModel->save([
            'kode_kriteria'  => $this->request->getPost('kode_kriteria'),
            'nama_kriteria'  => $this->request->getPost('nama_kriteria'),
            'bobot'          => $newBobot,
            'sifat_kriteria' => $this->request->getPost('sifat_kriteria')
        ]);

        session()->setFlashdata('pesan', 'Data kriteria berhasil ditambahkan.');
        return redirect()->to('/kriteria');
    }

    public function edit()
    {
        $id_kriteria = $this->request->getPost('id_kriteria');

        // Validasi input
        $rules = [
            'kode_kriteria' => 'required|is_unique[kriteria.kode_kriteria,id_kriteria,' . $id_kriteria . ']|max_length[10]',
            'nama_kriteria' => 'required|min_length[3]|max_length[100]',
            'bobot' => 'required|numeric|greater_than[0]|less_than_equal_to[1]',
            'sifat_kriteria' => 'required|in_list[Benefit,Cost]'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }

        $newBobot = floatval($this->request->getPost('bobot'));
        $currentKriteria = $this->kriteriaModel->find($id_kriteria);
        $currentBobot = floatval($currentKriteria['bobot'] ?? 0);
        $existingTotal = floatval($this->kriteriaModel->select('SUM(bobot) as total')->first()['total'] ?? 0);

        if ($existingTotal - $currentBobot + $newBobot > 1.01) {
            session()->setFlashdata('error', 'Total bobot tidak boleh lebih dari 1. Silakan sesuaikan bobot kriteria terlebih dahulu.');
            return redirect()->back()->withInput();
        }

        $this->kriteriaModel->save([
            'id_kriteria'    => $id_kriteria,
            'kode_kriteria'  => $this->request->getPost('kode_kriteria'),
            'nama_kriteria'  => $this->request->getPost('nama_kriteria'),
            'bobot'          => $newBobot,
            'sifat_kriteria' => $this->request->getPost('sifat_kriteria')
        ]);

        session()->setFlashdata('pesan', 'Data kriteria berhasil diperbarui.');
        return redirect()->to('/kriteria');
    }

    public function hapus($id)
    {
        $this->kriteriaModel->delete($id);
        session()->setFlashdata('pesan', 'Data kriteria berhasil dihapus.');
        return redirect()->to('/kriteria');
    }
}