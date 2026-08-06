<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtikelModel;
use App\Models\KategoriModel;
use App\Models\ArtikelViewsModel;

class DashboardController extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) return redirect()->to('/login');

        $artikelModel  = new ArtikelModel();
        $kategoriModel = new KategoriModel();
        $viewsModel    = new ArtikelViewsModel();

        // Filter Waktu Saat Ini
        $today     = date('Y-m-d');
        $thisMonth = date('Y-m');
        $thisYear  = date('Y');
        $lastWeek  = date('Y-m-d H:i:s', strtotime('-7 days'));

        // Hitung Statistik Views
        $viewsHariIni  = $viewsModel->where('DATE(visited_at)', $today)->countAllResults();
        $viewsBulanIni = $viewsModel->like('visited_at', $thisMonth, 'after')->countAllResults();
        $viewsTahunIni = $viewsModel->like('visited_at', $thisYear, 'after')->countAllResults();

        // 1. Ambil 5 Artikel Terpopuler Minggu Ini (7 Hari Terakhir)
        $artikelPopulerMingguIni = $viewsModel->select('artikel_id, COUNT(artikel_id) as total_views')
            ->where('visited_at >=', $lastWeek)
            ->groupBy('artikel_id')
            ->orderBy('total_views', 'DESC')
            ->limit(5)
            ->find();

        // Mapping agar data artikel dan kategori ikut terbawa untuk minggu ini
        if (!empty($artikelPopulerMingguIni)) {
            foreach ($artikelPopulerMingguIni as &$row) {
                $art = $artikelModel->select('artikel.judul, kategori.nama_kategori')
                                    ->join('kategori', 'kategori.id = artikel.kategori_id', 'left')
                                    ->find($row['artikel_id']);
                $row['judul'] = $art['judul'] ?? 'Artikel Telah Dihapus';
                $row['nama_kategori'] = $art['nama_kategori'] ?? 'Umum';
            }
            unset($row);
        }

        // 2. Ambil 5 Artikel Terpopuler Sepanjang Masa
        $artikelPopulerSemua = $viewsModel->select('artikel_id, COUNT(artikel_id) as total_views')
            ->groupBy('artikel_id')
            ->orderBy('total_views', 'DESC')
            ->limit(5)
            ->find();

        // Mapping agar data artikel dan kategori ikut terbawa untuk keseluruhan waktu
        if (!empty($artikelPopulerSemua)) {
            foreach ($artikelPopulerSemua as &$rowAll) {
                $artAll = $artikelModel->select('artikel.judul, kategori.nama_kategori')
                                    ->join('kategori', 'kategori.id = artikel.kategori_id', 'left')
                                    ->find($rowAll['artikel_id']);
                $rowAll['judul'] = $artAll['judul'] ?? 'Artikel Telah Dihapus';
                $rowAll['nama_kategori'] = $artAll['nama_kategori'] ?? 'Umum';
            }
            unset($rowAll);
        }

        $data = [
            'title'                   => 'Dashboard - Admin Panel',
            'totalArtikel'            => $artikelModel->countAll(),
            'totalKategori'           => $kategoriModel->countAll(),
            'viewsHariIni'            => $viewsHariIni,
            'viewsBulanIni'           => $viewsBulanIni,
            'viewsTahunIni'           => $viewsTahunIni,
            'artikelTerbaru'          => $artikelModel->select('artikel.*, kategori.nama_kategori')
                                                    ->join('kategori', 'kategori.id = artikel.kategori_id', 'left')
                                                    ->orderBy('artikel.id', 'DESC')
                                                    ->limit(5)
                                                    ->find(),
            'artikelPopulerMingguIni' => $artikelPopulerMingguIni,
            'artikelPopulerSemua'     => $artikelPopulerSemua
        ];

        return view('admin/dashboard', $data);
    }
}