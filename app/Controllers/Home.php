<?php

namespace App\Controllers;

use App\Models\ArtikelModel;

class Home extends BaseController
{
    protected $artikelModel;

    public function __construct()
    {
        $this->artikelModel = new ArtikelModel();
    }

    public function index()
    {
        $data = [
            'artikel' => $this->artikelModel->getArtikelWithKategori()
        ];
        return view('frontend/beranda', $data);
    }

    public function semuaArtikel()
    {
        $data = [
            // Pagination minimal 5 item per halaman sesuai ketentuan soal
            'artikel' => $this->artikelModel->select('artikel.*, kategori.nama_kategori')
                                           ->join('kategori', 'kategori.id = artikel.kategori_id')
                                           ->orderBy('tanggal_publikasi', 'DESC')
                                           ->paginate(5, 'group_artikel'),
            'pager' => $this->artikelModel->pager
        ];
        return view('frontend/semua_artikel', $data);
    }

    public function detail($id)
    {
        $data = [
            'artikel' => $this->artikelModel->getArtikelWithKategori($id)
        ];
        if (empty($data['artikel'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }
        return view('frontend/detail_artikel', $data);
    }

    public function tentang()
    {
        return view('frontend/tentang');
    }
}