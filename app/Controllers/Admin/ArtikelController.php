<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\KategoriModel;

class ArtikelController extends BaseController
{
    protected $artikelModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->artikelModel = new ArtikelModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $data = [
            'artikel' => $this->artikelModel->getArtikelWithKategori()
        ];
        return view('admin/artikel/index', $data);
    }

    public function create()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $data = ['kategori' => $this->kategoriModel->findAll()];
        return view('admin/artikel/create', $data);
    }

    public function store()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        // Validasi Form sesuai ketentuan soal UAS
        $rules = [
            'judul' => 'required|min_length[10]',
            'kategori_id' => 'required',
            'penulis' => 'required|min_length[3]',
            'isi_artikel' => 'required',
            'gambar' => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,2048]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Proses Upload Gambar
        $fileGambar = $this->request->getFile('gambar');
        $namaGambar = $fileGambar->getRandomName();
        $fileGambar->move('uploads/artikel/thumbnail', $namaGambar);

        $this->artikelModel->save([
            'judul' => $this->request->getVar('judul'),
            'kategori_id' => $this->request->getVar('kategori_id'),
            'penulis' => $this->request->getVar('penulis'),
            'isi_artikel' => $this->request->getVar('isi_artikel'),
            'tanggal_publikasi' => date('Y-m-d H:i:s'),
            'gambar' => $namaGambar
        ]);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $data = [
            'artikel' => $this->artikelModel->find($id),
            'kategori' => $this->kategoriModel->findAll()
        ];
        return view('admin/artikel/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $rules = [
            'judul' => 'required|min_length[10]',
            'kategori_id' => 'required',
            'penulis' => 'required|min_length[3]',
            'isi_artikel' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileGambar = $this->request->getFile('gambar');
        
        if ($fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('uploads/artikel/thumbnail', $namaGambar);
            
            // Hapus gambar lama
            $lama = $this->artikelModel->find($id);
            if ($lama['gambar'] != 'default.jpg' && file_exists('uploads/artikel/' . $lama['gambar'])) {
                unlink('uploads/artikel/' . $lama['gambar']);
            }
        } else {
            $namaGambar = $this->request->getVar('gambar_lama');
        }

        $this->artikelModel->update($id, [
            'judul' => $this->request->getVar('judul'),
            'kategori_id' => $this->request->getVar('kategori_id'),
            'penulis' => $this->request->getVar('penulis'),
            'isi_artikel' => $this->request->getVar('isi_artikel'),
            'gambar' => $namaGambar
        ]);

        return redirect()->to('/admin/artikel')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');
        
        $artikel = $this->artikelModel->find($id);
        if ($artikel['gambar'] != 'default.jpg' && file_exists('uploads/artikel/' . $artikel['gambar'])) {
            unlink('uploads/artikel/' . $artikel['gambar']);
        }

        $this->artikelModel->delete($id);
        return redirect()->to('/admin/artikel')->with('success', 'Artikel berhasil dihapus.');
    }
}