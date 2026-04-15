<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;

class Penilaian extends BaseController
{
    protected $mahasiswaModel, $kriteriaModel, $penilaianModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->kriteriaModel = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
    }

    public function index()
    {
        if(!session()->get('logged_in')) return redirect()->to('/auth');

        // Mengambil koneksi database manual untuk query yang lebih kompleks
        $db = \Config\Database::connect();
        $builder = $db->table('mahasiswa');
        
        // Query: Ambil semua data mahasiswa dan hitung jumlah record di tabel penilaian milik mahasiswa tersebut
        $builder->select('mahasiswa.*, COUNT(penilaian.id_penilaian) as jumlah_terisi');
        $builder->join('penilaian', 'penilaian.id_mahasiswa = mahasiswa.id_mahasiswa', 'left');
        $builder->groupBy('mahasiswa.id_mahasiswa');
        
        // Ambil semua kriteria untuk header nilai
        $kriteriaList = $this->kriteriaModel->findAll();

        // Ambil semua nilai penilaian untuk seluruh mahasiswa
        $penilaianAll = $this->penilaianModel->findAll();
        // Index: [id_mahasiswa][id_kriteria] => nilai
        $nilaiMap = [];
        foreach ($penilaianAll as $p) {
            $nilaiMap[$p['id_mahasiswa']][$p['id_kriteria']] = $p['nilai'];
        }

        $data = [
            'title'          => 'Data Penilaian',
            'mahasiswa'      => $builder->get()->getResultArray(),
            'total_kriteria' => $this->kriteriaModel->countAll(),
            'kriteriaList'   => $kriteriaList,
            'nilaiMap'       => $nilaiMap
        ];
        
        return view('penilaian/index', $data);
    }

    public function input($id_mahasiswa)
    {
        if(!session()->get('logged_in')) return redirect()->to('/auth');

        $data = [
            'title'     => 'Input Nilai Mahasiswa',
            'mahasiswa' => $this->mahasiswaModel->find($id_mahasiswa),
            'kriteria'  => $this->kriteriaModel->findAll(),
            // Mengambil nilai yang sudah ada (jika mau diedit)
            'penilaian' => $this->penilaianModel->where('id_mahasiswa', $id_mahasiswa)->findAll()
        ];

        return view('penilaian/input', $data);
    }

    public function simpan()
    {
        // Validasi input utama
        $rules = [
            'id_mahasiswa' => 'required|integer',
            'nilai' => 'required|is_array'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', 'Data tidak valid. Pastikan semua nilai diisi dengan benar.');
            return redirect()->back()->withInput();
        }

        $id_mahasiswa = $this->request->getPost('id_mahasiswa');
        $nilai_array = $this->request->getPost('nilai');

        // Ambil semua kriteria untuk validasi berbasis nama
        $kriteriaList = $this->kriteriaModel->findAll();
        $kriteriaMap = [];
        foreach ($kriteriaList as $k) {
            $kriteriaMap[$k['id_kriteria']] = strtolower($k['nama_kriteria']);
        }


        // Validasi spesifik per kriteria
        foreach ($nilai_array as $id_kriteria => $nilai) {
            $nama = isset($kriteriaMap[$id_kriteria]) ? $kriteriaMap[$id_kriteria] : '';
            if (!is_numeric($nilai)) {
                session()->setFlashdata('error', 'Semua nilai harus berupa angka.');
                return redirect()->back()->withInput();
            }
            // Validasi IPK
            if (strpos($nama, 'ipk') !== false) {
                if ($nilai < 0 || $nilai > 4) {
                    session()->setFlashdata('error', 'Nilai IPK harus antara 0 - 4.');
                    return redirect()->back()->withInput();
                }
            }
            // Validasi Penghasilan
            elseif (strpos($nama, 'penghasilan') !== false) {
                if ($nilai < 0) {
                    session()->setFlashdata('error', 'Penghasilan tidak boleh kurang dari 0.');
                    return redirect()->back()->withInput();
                }
            }
            // Validasi Semester
            elseif (strpos($nama, 'semester') !== false) {
                if ($nilai < 1 || $nilai > 14) {
                    session()->setFlashdata('error', 'Semester harus antara 1 - 14.');
                    return redirect()->back()->withInput();
                }
            }
            // Validasi Jumlah Tanggungan
            elseif (strpos($nama, 'tanggungan') !== false) {
                if ($nilai < 1 || $nilai > 10) {
                    session()->setFlashdata('error', 'Jumlah Tanggungan harus antara 1 - 10.');
                    return redirect()->back()->withInput();
                }
            }
            // Validasi Prestasi Non-Akademik
            elseif (strpos($nama, 'prestasi non-akademik') !== false || strpos($nama, 'non-akademik') !== false) {
                if ($nilai < 1 || $nilai > 5) {
                    session()->setFlashdata('error', 'Prestasi Non-Akademik harus antara 1 - 5.\nPenjelasan:\n1 = Tidak ada prestasi\n2 = Tingkat Desa/Kelurahan\n3 = Tingkat Kecamatan\n4 = Tingkat Kabupaten/Kota\n5 = Tingkat Provinsi/Nasional/Internasional');
                    return redirect()->back()->withInput();
                }
            }
            // Validasi Umum (default 0-100)
            else {
                if ($nilai < 0 || $nilai > 100) {
                    session()->setFlashdata('error', 'Nilai untuk ' . $nama . ' harus antara 0 - 100.');
                    return redirect()->back()->withInput();
                }
            }
        }

        // Hapus nilai lama mahasiswa ini terlebih dahulu, lalu insert yang baru
        $this->penilaianModel->where('id_mahasiswa', $id_mahasiswa)->delete();

        // Simpan nilai baru
        foreach ($nilai_array as $id_kriteria => $nilai) {
            $this->penilaianModel->insert([
                'id_mahasiswa' => $id_mahasiswa,
                'id_kriteria'  => $id_kriteria,
                'nilai'        => $nilai
            ]);
        }

        session()->setFlashdata('pesan', 'Nilai mahasiswa berhasil disimpan.');
        return redirect()->to('/penilaian');
    }
}