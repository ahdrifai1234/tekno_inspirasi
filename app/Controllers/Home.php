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
        $kategoriModel = new \App\Models\KategoriModel();
        $viewsModel    = new \App\Models\ArtikelViewsModel();

        // 1. Ambil Artikel Trending / Populer Berdasarkan Views Terbanyak Sepanjang Masa
        $artikelPopuler = $viewsModel->select('artikel_id, COUNT(artikel_id) as total_views')
            ->groupBy('artikel_id')
            ->orderBy('total_views', 'DESC')
            ->limit(3)
            ->find();

        $artikelRekomendasi = [];
        if (!empty($artikelPopuler)) {
            foreach ($artikelPopuler as $pop) {
                // Ambil detail artikel lengkap dengan kategorinya
                $detailArt = $this->artikelModel->select('artikel.*, kategori.nama_kategori')
                                            ->join('kategori', 'kategori.id = artikel.kategori_id', 'left')
                                            ->find($pop['artikel_id']);
                if ($detailArt) {
                    $detailArt['total_views'] = $pop['total_views'];
                    $artikelRekomendasi[] = $detailArt;
                }
            }
        }

        // Ambil semua artikel untuk feed utama & trending hari ini
        $semuaArtikel = $this->artikelModel->getArtikelWithKategori();

        $data = [
            'artikel'                => $semuaArtikel,
            'semuaKategori'          => $kategoriModel->findAll(),
            'artikelTrendingHariIni' => !empty($semuaArtikel) ? $semuaArtikel[0] : null,
            'artikelRekomendasi'     => $artikelRekomendasi,
            'kategoriSection'        => [] // Kosongkan dulu atau isi nanti jika ingin section per kategori
        ];

        return view('frontend/beranda', $data);
    }

    public function semuaArtikel()
    {
        $artikelModel = new \App\Models\ArtikelModel();
        $viewsModel   = new \App\Models\ArtikelViewsModel();

        // Mengambil data artikel dengan pagination
        $perPage = 5; // Sesuaikan jumlah item per halaman
        $currentPage = $this->request->getVar('page_group_artikel') ? (int)$this->request->getVar('page_group_artikel') : 1;
        
        $artikelList = $artikelModel->select('artikel.*, kategori.nama_kategori')
                                    ->join('kategori', 'kategori.id = artikel.kategori_id', 'left')
                                    ->orderBy('artikel.id', 'DESC')
                                    ->paginate($perPage, 'group_artikel', $currentPage);

        // Menyisipkan jumlah view ke dalam masing-masing data artikel
        foreach ($artikelList as &$row) {
            $totalViews = $viewsModel->where('artikel_id', $row['id'])->countAllResults();
            $row['total_views'] = $totalViews;
        }
        unset($row);

        $data = [
            'title'   => 'Semua Artikel Teknologi',
            'artikel' => $artikelList,
            'pager'   => $artikelModel->pager
        ];

        return view('frontend/semua_artikel', $data);
    }

    public function detail($id)
    {
        $artikelModel = new \App\Models\ArtikelModel();
        $viewsModel   = new \App\Models\ArtikelViewsModel();

        // 1. Ambil data artikel menggunakan method bawaan Anda
        $artikel = $this->artikelModel->getArtikelWithKategori($id);

        // 2. Jika artikel tidak ditemukan, tampilkan error 404
        if (empty($artikel)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }

        // 3. Catat views berdasarkan IP dan ID artikel (mencegah spam refresh dalam 1 hari)
        $ipAddress   = $this->request->getIPAddress();
        $currentDate = date('Y-m-d');

        $sudahDilihat = $viewsModel->where('artikel_id', $id)
                              ->where('ip_address', $ipAddress)
                              ->where('visited_at >=', date('Y-m-d H:i:s', strtotime('-1 minute')))
                              ->first();

        if (!$sudahDilihat) {
            $viewsModel->insert([
                'artikel_id' => $id,
                'ip_address' => $ipAddress,
                'user_agent' => $this->request->getUserAgent()->getAgentString(),
                'visited_at' => date('Y-m-d H:i:s')
            ]);
        }

        // 4. Hitung total views keseluruhan untuk artikel ini
        $totalViews = $viewsModel->where('artikel_id', $id)->countAllResults();

        // 5. Siapkan data untuk dikirim ke view
        $data = [
            'title'          => $artikel['judul'],
            'artikel'        => $artikel,
            'totalViews'     => $totalViews,
            'sidebarArtikel' => $this->artikelModel->select('artikel.*, kategori.nama_kategori')
                                                ->join('kategori', 'kategori.id = artikel.kategori_id')
                                                ->orderBy('tanggal_publikasi', 'DESC')
                                                ->limit(5)
                                                ->findAll()
        ];

        return view('frontend/detail_artikel', $data);
    }

    public function tentang()
    {
        return view('frontend/tentang');
    }
}