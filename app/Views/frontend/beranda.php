<?= $this->extend('frontend/layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container my-4">

    <!-- 1. WELCOME BANNER / HERO SECTION (Lebih Halus, Netral, & Lembut) -->
    <div class="p-5 mb-5 rounded-4 shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, #f8f9fa 0%, #6fa5db 100%); border: 1px solid rgba(0, 0, 0, 0.05);">
        
        <div class="position-absolute top-0 end-0 p-4 opacity-05 d-none d-lg-block" style="z-index: 1;">
            <i class="fas fa-microchip display-1 text-secondary"></i>
        </div>
        
        <div class="container-fluid py-2 position-relative" style="z-index: 2;">
            <span class="badge px-3 py-2 rounded-pill fw-semibold mb-3 shadow-sm text-dark bg-white border border-secondary border-opacity-10">
                <i class="fas fa-bolt me-1 text-warning"></i> Portal Teknologi Terdepan
            </span>
            <h1 class="display-5 fw-bold mb-3 text-dark">Selamat Datang di TeknoInspirasi</h1>
            <p class="col-lg-8 fs-5 text-muted mb-4" style="line-height: 1.6;">
                Portal informasi terdepan seputar perkembangan Artificial Intelligence, Pemrograman, Gadget, dan Cybersecurity.
            </p>
            
            <!-- Quick Category Pills dengan Nuansa Halus -->
            <?php if (!empty($semuaKategori)): ?>
            <div class="d-flex flex-wrap gap-2 align-items-center pt-3 border-top border-secondary border-opacity-10">
                <span class="small fw-semibold text-muted me-2"><i class="fas fa-tags me-1"></i> Jelajahi Topik:</span>
                <?php foreach($semuaKategori as $kat): ?>
                    <a href="/kategori/<?= $kat['id']; ?>" class="btn btn-sm text-dark rounded-pill px-3 py-1 shadow-sm transition-hover bg-white border border-secondary border-opacity-15">
                        <?= esc($kat['nama_kategori']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 2. ARTIKEL TRENDING UTAMA HARI INI -->
    <?php if (!empty($artikelTrendingHariIni)): ?>
    <div class="p-4 p-md-5 mb-5 rounded-4 text-white bg-dark position-relative overflow-hidden shadow-lg" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('/uploads/artikel/thumbnail/<?= $artikelTrendingHariIni['gambar']; ?>'); background-size: cover; background-position: center;">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <span class="badge bg-danger mb-3 px-3 py-2 rounded-pill fw-semibold shadow-sm">
                    <i class="fas fa-fire me-1"></i> Trending Hari Ini
                </span>
                <span class="badge bg-light text-dark mb-3 px-3 py-2 rounded-pill fw-semibold shadow-sm ms-2">
                    <?= esc($artikelTrendingHariIni['nama_kategori']); ?>
                </span>
                <h2 class="fw-bold mb-3 text-white lh-base">
                    <?= esc($artikelTrendingHariIni['judul']); ?>
                </h2>
                <p class="lead text-white-50 mb-4 d-none d-md-block fs-6">
                    Oleh <?= esc($artikelTrendingHariIni['penulis']); ?> &bull; <?= date('d M Y', strtotime($artikelTrendingHariIni['tanggal_publikasi'])); ?>
                </p>
                <a href="/artikel/detail/<?= $artikelTrendingHariIni['id']; ?>" class="btn btn-light btn-sm px-4 rounded-pill fw-semibold shadow">
                    Baca Artikel Ini <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 3. ARTIKEL DENGAN VIEW TERBANYAK (ANDA MUNGKIN SUKA) -->
    <?php if (!empty($artikelRekomendasi)): ?>
    <div class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2">
            <h3 class="fw-bold text-dark m-0">
                Anda Mungkin Suka (Paling Sering Dilihat)
            </h3>
        </div>
        <div class="row g-4">
            <?php foreach($artikelRekomendasi as $rek): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="position-relative">
                        <img src="/uploads/artikel/thumbnail/<?= $rek['gambar']; ?>" class="card-img-top" style="height: 190px; object-fit: cover;" alt="<?= esc($rek['judul']); ?>">
                        <span class="badge bg-primary position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas fa-eye me-1"></i> <?= number_format($rek['total_views'] ?? 0); ?> Views
                        </span>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="text-muted small mb-1 fw-semibold text-uppercase"><?= esc($rek['nama_kategori']); ?></span>
                        <h5 class="card-title fw-bold text-dark mb-3">
                            <a href="/artikel/detail/<?= $rek['id']; ?>" class="text-decoration-none text-dark stretched-link">
                                <?= (strlen($rek['judul']) > 55) ? substr(esc($rek['judul']), 0, 55) . '...' : esc($rek['judul']); ?>
                            </a>
                        </h5>
                        <div class="mt-auto text-muted small border-top pt-3">
                            <i class="far fa-user-circle me-1"></i> <?= esc($rek['penulis']); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- 4. KELOMPOK BERDASARKAN KATEGORI (AI, PEMROGRAMAN, CYBERSECURITY, DLL) -->
    <?php if (!empty($kategoriSection)): ?>
        <?php foreach($kategoriSection as $katData): ?>
            <?php if (!empty($katData['artikel'])): ?>
            <div class="mb-5">
                <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2">
                    <h3 class="fw-bold text-dark m-0">
                        <i class="fas fa-folder-open text-warning me-2"></i> Kategori: <?= esc($katData['nama_kategori']); ?>
                    </h3>
                    <a href="/kategori/<?= $katData['id']; ?>" class="text-decoration-none fw-semibold small text-primary">Lihat Semua <i class="fas fa-angle-right ms-1"></i></a>
                </div>
                <div class="row g-4">
                    <?php foreach($katData['artikel'] as $row): ?>
                    <div class="col-md-4 mb-2">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <img src="/uploads/artikel/thumbnail/<?= $row['gambar']; ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="<?= esc($row['judul']); ?>">
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark mb-2">
                                    <a href="/artikel/detail/<?= $row['id']; ?>" class="text-decoration-none text-dark stretched-link">
                                        <?= (strlen($row['judul']) > 50) ? substr(esc($row['judul']), 0, 50) . '...' : esc($row['judul']); ?>
                                    </a>
                                </h5>
                                <p class="text-muted small mb-3">
                                    Oleh <?= esc($row['penulis']); ?> &bull; <?= date('d M Y', strtotime($row['tanggal_publikasi'])); ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- 5. SEMUA ARTIKEL TERBARU (FEED UTAMA) -->
    <div class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-2">
            <h3 class="fw-bold text-dark m-0">
                <i class="fas fa-newspaper text-success me-2"></i> Artikel Teknologi Terbaru
            </h3>
        </div>
        <div class="row g-4">
            <?php foreach($artikel as $row): ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <img src="/uploads/artikel/thumbnail/<?= $row['gambar']; ?>" class="card-img-top" style="height: 190px; object-fit: cover;" alt="<?= esc($row['judul']); ?>">
                    <div class="card-body p-4 d-flex flex-column">
                        <span class="badge bg-secondary mb-2 align-self-start"><?= esc($row['nama_kategori']); ?></span>
                        <h5 class="card-title fw-bold text-dark mb-3">
                            <a href="/artikel/detail/<?= $row['id']; ?>" class="text-decoration-none text-dark stretched-link">
                                <?= esc($row['judul']); ?>
                            </a>
                        </h5>
                        <p class="card-text text-muted small mt-auto">
                            <i class="far fa-user me-1"></i> <?= esc($row['penulis']); ?> &bull; <?= date('d M Y', strtotime($row['tanggal_publikasi'])); ?>
                        </p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>