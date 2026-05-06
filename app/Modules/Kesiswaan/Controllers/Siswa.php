<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Controllers\BaseController;
use App\Modules\Kesiswaan\Models\SiswaModel;

class Siswa extends BaseController
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Siswa',
            'siswa' => $this->siswaModel->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('App\Modules\Kesiswaan\Views\index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Data Siswa'];
        return view('App\Modules\Kesiswaan\Views\form', $data);
    }

    public function store()
    {
        $rules = $this->siswaModel->getValidationRules(['except' => ['id']]);
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->siswaModel->save([
            'nis'          => $this->request->getPost('nis'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'user_id'      => 1 // Hardcode sementara sebelum modul RBAC Auth rampung
        ]);

        return redirect()->to('/kesiswaan')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = $this->siswaModel->find($id);
        if (!$siswa) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $data = [
            'title' => 'Edit Data Siswa',
            'siswa' => $siswa
        ];
        return view('App\Modules\Kesiswaan\Views\form', $data);
    }

    public function update($id)
    {
        $rules = $this->siswaModel->getValidationRules();
        $rules['nis'] = "required|numeric|is_unique[siswa.nis,id,{$id}]";

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->siswaModel->update($id, [
            'nis'          => $this->request->getPost('nis'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap')
        ]);

        return redirect()->to('/kesiswaan')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->siswaModel->delete($id);
        return redirect()->to('/kesiswaan')->with('success', 'Data siswa berhasil dihapus.');
    }
}