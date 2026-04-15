<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilModel extends Model
{
    protected $table            = 'hasil';
    protected $primaryKey       = 'id_hasil';
    protected $allowedFields    = ['id_mahasiswa', 'nilai_preferensi', 'tanggal_penilaian'];
}