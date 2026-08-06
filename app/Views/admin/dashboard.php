<?= $this->extend('admin/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4 py-2">
    
    <!-- Header & Welcome Banner -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Dashboard Administrator</h1>
            <p class="text-muted small mb-0">Selamat datang kembali, Administrator. Berikut ringkasan sistem portal TeknoInspirasi.</p>
        </div>
        <div>
            <span class="badge bg-white text-dark border px-3 py-2 shadow-sm rounded-pill">
                <i class="far fa-calendar-alt text-primary me-2"></i> <?= date('d M Y'); ?>
            </span>
        </div>
    </div>

    <!-- 1. KARTU STATISTIK UTAMA (CARDS) -->
    <div class="row g-3 mb-4">
        <!-- Total Artikel -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Total Artikel</h6>
                            <h2 class="fw-bold mb-0"><?= $totalArtikel ?? 0; ?></h2>
                        </div>
                        <div class="fs-1 text-white-50 opacity-50">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light border-opacity-25">
                        <a href="/admin/artikel" class="text-white text-decoration-none small fw-semibold d-flex justify-content-between align-items-center">
                            <span>Kelola semua artikel</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Total Kategori</h6>
                            <h2 class="fw-bold mb-0"><?= $totalKategori ?? 0; ?></h2>
                        </div>
                        <div class="fs-1 text-white-50 opacity-50">
                            <i class="fas fa-tags"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light border-opacity-25">
                        <a href="/admin/kategori" class="text-white text-decoration-none small fw-semibold d-flex justify-content-between align-items-center">
                            <span>Kelola kategori</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Sistem -->
        <div class="col-xl-4 col-md-12">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Status Sistem</h6>
                            <h4 class="fw-bold mb-0 text-success"><i class="fas fa-circle fa-xs me-1"></i> Normal / Aktif</h4>
                        </div>
                        <div class="fs-1 text-white-50 opacity-50">
                            <i class="fas fa-server"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light border-opacity-25">
                        <span class="text-white-50 small">Dibuat dengan CodeIgniter 4 Framework</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KARTU STATISTIK PENGUNJUNG -->
    <div class="row g-3 mb-4">
        <!-- Views Hari Ini -->
        <div class="col-xl-4 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-info text-dark overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small fw-bold mb-1 opacity-75">Views Hari Ini</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($viewsHariIni ?? 0); ?></h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-dark border-opacity-10 small">
                        <i class="far fa-clock me-1"></i> Data diperbarui secara real-time hari ini
                    </div>
                </div>
            </div>
        </div>

        <!-- Views Bulan Ini -->
        <div class="col-xl-4 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small fw-bold mb-1 opacity-75">Views Bulan Ini</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($viewsBulanIni ?? 0); ?></h2>
                        </div>
                        <div class="fs-1 opacity-50">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-dark border-opacity-10 small">
                        <i class="far fa-calendar me-1"></i> Akumulasi bulan <?= date('F Y'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Views Tahun Ini -->
        <div class="col-xl-4 col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-danger text-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small fw-bold mb-1 text-white-50">Views Tahun Ini</h6>
                            <h2 class="fw-bold mb-0"><?= number_format($viewsTahunIni ?? 0); ?></h2>
                        </div>
                        <div class="fs-1 text-white-50 opacity-50">
                            <i class="fas fa-globe"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2 border-top border-light border-opacity-25 small text-white-50">
                        <i class="fas fa-chart-bar me-1"></i> Total akumulasi tahun <?= date('Y'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. STATISTIK ARTIKEL TERPOPULER (MINGGU INI & KESELURUHAN WAKTU) -->
    <div class="row g-4 mb-4">
        <!-- 5 Artikel Teratas Minggu Ini -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title fw-bold text-dark mb-0">
                        <i class="fas fa-fire text-danger me-2"></i> 5 Terpopuler Minggu Ini
                    </h5>
                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill small fw-semibold">7 Hari Terakhir</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="ps-4" style="width: 60%;">Judul Artikel</th>
                                    <th>Kategori</th>
                                    <th class="text-end pe-4">Views</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($artikelPopulerMingguIni)): ?>
                                    <?php foreach($artikelPopulerMingguIni as $pop): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold text-dark">
                                                <?= (strlen($pop['judul']) > 35) ? substr(esc($pop['judul']), 0, 35) . '...' : esc($pop['judul']); ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border"><?= esc($pop['nama_kategori'] ?? 'Umum'); ?></span>
                                            </td>
                                            <td class="text-end pe-4 fw-bold text-danger">
                                                <i class="fas fa-eye me-1 text-muted small"></i> <?= number_format($pop['total_views'] ?? 0); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">Belum ada data views minggu ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5 Artikel Teratas Keseluruhan Waktu -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title fw-bold text-dark mb-0">
                        <i class="fas fa-trophy text-warning me-2"></i> 5 Terpopuler Sepanjang Masa
                    </h5>
                    <span class="badge bg-warning bg-opacity-10 text-dark px-3 py-2 rounded-pill small fw-semibold">All-Time</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="ps-4" style="width: 60%;">Judul Artikel</th>
                                    <th>Kategori</th>
                                    <th class="text-end pe-4">Views</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($artikelPopulerSemua)): ?>
                                    <?php foreach($artikelPopulerSemua as $popAll): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold text-dark">
                                                <?= (strlen($popAll['judul']) > 35) ? substr(esc($popAll['judul']), 0, 35) . '...' : esc($popAll['judul']); ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border"><?= esc($popAll['nama_kategori'] ?? 'Umum'); ?></span>
                                            </td>
                                            <td class="text-end pe-4 fw-bold text-primary">
                                                <i class="fas fa-eye me-1 text-muted small"></i> <?= number_format($popAll['total_views'] ?? 0); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">Belum ada data views.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. TABEL ARTIKEL TERBARU & POPULER -->
    <div class="row g-4 mb-4 mt-5">
        <!-- Kolom Kiri: Tabel Artikel Terbaru -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="card-title fw-bold text-dark mb-0">
                        <i class="fas fa-history text-primary me-2"></i> Artikel yang Baru Ditambahkan
                    </h5>
                    <a href="/admin/artikel" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-muted small">
                                <tr>
                                    <th class="ps-4">Judul Artikel</th>
                                    <th>Kategori</th>
                                    <th>Tanggal</th>
                                    <th class="text-center pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($artikelTerbaru)): ?>
                                    <?php foreach($artikelTerbaru as $art): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold text-dark">
                                                <?= (strlen($art['judul']) > 50) ? substr(esc($art['judul']), 0, 50) . '...' : esc($art['judul']); ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border"><?= esc($art['nama_kategori'] ?? 'Umum'); ?></span>
                                            </td>
                                            <td class="text-muted small">
                                                <?= date('d M Y', strtotime($art['tanggal_publikasi'])); ?>
                                            </td>
                                            <td class="text-center pe-4">
                                                <a href="/admin/artikel/edit/<?= $art['id']; ?>" class="btn btn-sm btn-light border text-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada artikel tersedia.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    

    <!-- 4. QUICK ACTIONS & INFORMASI TAMBAHAN -->
    <div class="row g-4">
        <!-- Kolom Kiri: Pintasan Aksi Cepat (Quick Actions) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h5 class="fw-bold text-dark mb-3">
                    <i class="fas fa-bolt text-warning me-2"></i> Pintasan Cepat
                </h5>
                <p class="text-muted small mb-3">Gunakan tombol pintasan berikut untuk mempercepat pekerjaan administratif Anda.</p>
                
                <div class="d-grid gap-2">
                    <a href="/admin/artikel" class="btn btn-primary py-2 text-start px-3 rounded-3 shadow-sm d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-plus-circle me-2"></i> Buat Artikel Baru</span>
                        <i class="fas fa-chevron-right small"></i>
                    </a>
                    <a href="/admin/kategori" class="btn btn-outline-secondary py-2 text-start px-3 rounded-3 d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-tags me-2"></i> Tambah Kategori Baru</span>
                        <i class="fas fa-chevron-right small"></i>
                    </a>
                    <a href="/" target="_blank" class="btn btn-outline-dark py-2 text-start px-3 rounded-3 d-flex align-items-center justify-content-between">
                        <span><i class="fas fa-external-link-alt me-2"></i> Kunjungi Website Utama</span>
                        <i class="fas fa-chevron-right small"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Banner Motivasi/Info Admin -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-gradient bg-primary text-white h-100 d-flex flex-column justify-content-center">
                <h6 class="fw-bold mb-2"><i class="fas fa-lightbulb me-2 text-warning"></i> Tips Admin</h6>
                <p class="small mb-0 text-white-50" style="line-height: 1.6;">
                    Pastikan selalu mengecek kategori artikel sebelum mempublikasikannya agar pembaca lebih mudah menemukan informasi di portal TeknoInspirasi.
                </p>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>