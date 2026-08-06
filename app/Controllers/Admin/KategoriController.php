<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    // Tampilkan daftar kategori
    public function index()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $data = [
            'title'    => 'Kelola Kategori - Admin Panel',
            'kategori' => $this->kategoriModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('admin/kategori/index', $data);
    }

    // Form tambah kategori
    public function create()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $data = [
            'title' => 'Tambah Kategori - Admin Panel'
        ];

        return view('admin/kategori/create', $data);
    }

    // Simpan data kategori baru
    public function store()
    {
        if (!$this->validate([
            'nama_kategori' => 'required|is_unique[kategori.nama_kategori]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori wajib diisi atau sudah terdaftar.');
        }

        $this->kategoriModel->save([
            'nama_kategori' => $this->request->getVar('nama_kategori')
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form edit kategori
    public function edit($id)
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $kategori = $this->kategoriModel->find($id);

        if (empty($kategori)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Kategori - Admin Panel',
            'kategori' => $kategori
        ];

        return view('admin/kategori/edit', $data);
    }

    // Proses update kategori
    public function update($id)
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $kategoriLama = $this->kategoriModel->find($id);
        
        // Validasi unik jika nama kategori diubah
        $ruleUnik = ($this->request->getVar('nama_kategori') == $kategoriLama['nama_kategori']) ? 'required' : 'required|is_unique[kategori.nama_kategori]';

        if (!$this->validate(['nama_kategori' => $ruleUnik])) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan.');
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getVar('nama_kategori')
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    // Hapus kategori
    public function delete($id)
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');
        
        $this->kategoriModel->delete($id);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}