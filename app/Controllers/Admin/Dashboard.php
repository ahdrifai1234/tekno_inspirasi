<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\KategoriModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $artikelModel = new ArtikelModel();
        $kategoriModel = new KategoriModel();

        $data = [
            'total_artikel' => $artikelModel->countAll(),
            'total_kategori' => $kategoriModel->countAll(),
            'artikel_terbaru' => $artikelModel->getArtikelWithKategori()
        ];

        return view('admin/dashboard', $data);
    }
}