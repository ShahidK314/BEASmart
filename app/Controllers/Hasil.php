<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\KriteriaModel;
use App\Models\PenilaianModel;
use App\Models\HasilModel;

class Hasil extends BaseController
{
    protected $mahasiswaModel, $kriteriaModel, $penilaianModel, $hasilModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
        $this->kriteriaModel  = new KriteriaModel();
        $this->penilaianModel = new PenilaianModel();
        $this->hasilModel     = new HasilModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) return redirect()->to('/auth');

        $mahasiswa = $this->mahasiswaModel->findAll();
        $kriteria  = $this->kriteriaModel->findAll();
        $penilaian = $this->penilaianModel->findAll();

        // 1. Mencari Nilai Max/Min untuk setiap Kriteria
        $nilai_max_min = [];
        foreach ($kriteria as $k) {
            $nilai_kriteria = array_filter($penilaian, function($p) use ($k) {
                return $p['id_kriteria'] == $k['id_kriteria'];
            });
            $array_nilai = array_column($nilai_kriteria, 'nilai');

            if (!empty($array_nilai)) {
                if ($k['sifat_kriteria'] == 'Benefit') {
                    $nilai_max_min[$k['id_kriteria']] = max($array_nilai);
                } else {
                    $nilai_max_min[$k['id_kriteria']] = min($array_nilai);
                }
            }
        }

        // 2. Normalisasi Matriks & Perhitungan Nilai Preferensi (V)
        $hasil_saw = [];
        // Hapus semua data hasil lama agar data tergantikan dengan perhitungan terbaru
        $this->hasilModel->truncate();

        foreach ($mahasiswa as $m) {
            $total_nilai = 0;
            $nilai_mhs = array_filter($penilaian, function($p) use ($m) {
                return $p['id_mahasiswa'] == $m['id_mahasiswa'];
            });

            // Jika mahasiswa belum dinilai sama sekali, lewati
            if (empty($nilai_mhs)) continue;

            foreach ($kriteria as $k) {
                $nilai_asli = 0;
                foreach ($nilai_mhs as $nm) {
                    if ($nm['id_kriteria'] == $k['id_kriteria']) {
                        $nilai_asli = $nm['nilai'];
                        break;
                    }
                }

                $normalisasi = 0;
                $pembagi_atau_pembilang = isset($nilai_max_min[$k['id_kriteria']]) ? $nilai_max_min[$k['id_kriteria']] : 1;

                if ($nilai_asli > 0 && $pembagi_atau_pembilang > 0) {
                    if ($k['sifat_kriteria'] == 'Benefit') {
                        $normalisasi = $nilai_asli / $pembagi_atau_pembilang; // Benefit: Nilai Asli / Max
                    } else {
                        $normalisasi = $pembagi_atau_pembilang / $nilai_asli; // Cost: Min / Nilai Asli
                    }
                }

                // Matriks Ternormalisasi (R) dikali Bobot (W)
                $total_nilai += ($normalisasi * $k['bobot']); // Nilai Preferensi (V) = Σ (R * W)
            }

            $nilai_akhir = round($total_nilai, 4); // Pembulatan 4 desimal untuk hasil akhir

            // Simpan ke array untuk ditampilkan
            $hasil_saw[] = [
                'nim'              => $m['nim'],
                'nama_mahasiswa'   => $m['nama_mahasiswa'],
                'program_studi'    => $m['program_studi'],
                'nilai_preferensi' => $nilai_akhir
            ];

            // 3. Simpan permanen ke tabel hasil di database
            $this->hasilModel->insert([
                'id_mahasiswa'     => $m['id_mahasiswa'],
                'nilai_preferensi' => $nilai_akhir
            ]);
        }

        // 4. Perangkingan (Sorting dari nilai terbesar ke terkecil)
        usort($hasil_saw, function($a, $b) {
            return $b['nilai_preferensi'] <=> $a['nilai_preferensi'];
        });

        $data = [
            'title' => 'Hasil Seleksi Beasiswa',
            'hasil' => $hasil_saw
        ];

        return view('hasil/index', $data);
    }
}