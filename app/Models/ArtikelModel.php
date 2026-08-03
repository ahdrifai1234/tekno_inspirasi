<?php

namespace App\Models;

use CodeIgniter\Model;

class ArtikelModel extends Model
{
    protected $table = 'artikel';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'kategori_id', 'penulis', 'isi_artikel', 'tanggal_publikasi', 'gambar'];

    // Mengambil artikel beserta nama kategorinya dengan join
    public function getArtikelWithKategori($id = null)
    {
        $builder = $this->select('artikel.*, kategori.nama_kategori')
                        ->join('kategori', 'kategori.id = artikel.kategori_id');
        
        if ($id === null) {
            return $builder->orderBy('artikel.tanggal_publikasi', 'DESC')->findAll();
        }
        
        return $builder->where('artikel.id', $id)->first();
    }
}