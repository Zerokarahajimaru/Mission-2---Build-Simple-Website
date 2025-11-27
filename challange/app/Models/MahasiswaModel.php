<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table      = 'mahasiswa';
    protected $primaryKey = 'id';
    
    // Kolom yang boleh diisi manual
    protected $allowedFields = ['nim', 'nama', 'jurusan'];

    // Fitur pencarian sederhana
    public function search($keyword)
    {
        return $this->table('mahasiswa')->like('nama', $keyword)->orLike('nim', $keyword);
    }
}