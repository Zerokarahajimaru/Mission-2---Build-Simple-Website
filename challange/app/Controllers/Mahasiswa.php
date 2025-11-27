<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function test()
    {
        echo "Hello World dari Controller!";
    }


    public function index()
    {
        $keyword = $this->request->getVar('keyword');

        if ($keyword) {
            $mahasiswa = $this->mahasiswaModel->search($keyword)->findAll();
        } else {
            $mahasiswa = $this->mahasiswaModel->findAll();
        }

        $data = [
            'title' => 'Data Mahasiswa',
            'mahasiswa' => $mahasiswa
        ];

        return view('mahasiswa/index', $data);
    }

    public function detail($id)
    {
        $data = [
            'title' => 'Detail Mahasiswa',
            'mhs' => $this->mahasiswaModel->find($id)
        ];
        return view('mahasiswa/detail', $data);
    }

    public function create()
    {
        return view('mahasiswa/create', ['title' => 'Tambah Data']);
    }

    public function store()
    {
        $this->mahasiswaModel->save([
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'jurusan' => $this->request->getPost('jurusan'),
        ]);
        return redirect()->to('/mahasiswa');
    }

    // Halaman Edit
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data',
            'mhs' => $this->mahasiswaModel->find($id)
        ];
        return view('mahasiswa/edit', $data);
    }

    // Proses Update
    public function update($id)
    {
        $this->mahasiswaModel->update($id, [
            'nim' => $this->request->getPost('nim'),
            'nama' => $this->request->getPost('nama'),
            'jurusan' => $this->request->getPost('jurusan'),
        ]);
        return redirect()->to('/mahasiswa');
    }

    // Proses Delete
    public function delete($id)
    {
        $this->mahasiswaModel->delete($id);
        return redirect()->to('/mahasiswa');
    }
}