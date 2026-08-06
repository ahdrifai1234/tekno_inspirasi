<?= $this->extend('frontend/layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container my-5">
    <!-- Header Halaman -->
    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
        <div>
            <h2 class="fw-bold text-dark m-0"><i class="fas fa-newspaper text-primary me-2"></i> Semua Artikel Teknologi</h2>
            <p class="text-muted small m-0 mt-1">Jelajahi seluruh wawasan, tutorial, dan berita seputar dunia teknologi terkini.</p>
        </div>
    </div>

    <!-- Daftar Artikel -->
    <div class="row g-4">
        <?php if (!empty($artikel)): ?>
            <?php foreach($artikel as $row): ?>
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4 p-3 position-relative transition-hover bg-white">
                    <div class="row g-3 align-items-center">
                        <!-- Gambar Thumbnail -->
                        <div class="col-md-3">
                            <div class="overflow-hidden rounded-3">
                                <img src="/uploads/artikel/thumbnail/<?= esc($row['gambar']); ?>" class="img-fluid w-100 object-fit-cover" style="height: 150px;" alt="Thumbnail <?= esc($row['judul']); ?>">
                            </div>
                        </div>
                        
                        <!-- Konten Artikel -->
                        <div class="col-md-9">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-light text-primary border border-primary border-opacity-25 px-3 py-1 rounded-pill fw-semibold small">
                                    <?= esc($row['nama_kategori']); ?>
                                </span>
                                <!-- Informasi Jumlah View -->
                                <span class="badge bg-light text-muted border px-3 py-1 rounded-pill small">
                                    <i class="fas fa-eye text-secondary me-1"></i> <?= number_format($row['total_views'] ?? 0); ?> Dilihat
                                </span>
                            </div>

                            <h4 class="fw-bold mb-2">
                                <a href="/artikel/detail/<?= $row['id']; ?>" class="text-decoration-none text-dark stretched-link">
                                    <?= esc($row['judul']); ?>
                                </a>
                            </h4>

                            <p class="text-muted small mb-0">
                                <i class="far fa-user-circle me-1"></i> <?= esc($row['penulis']); ?> &bull; 
                                <i class="far fa-calendar-alt ms-2 me-1"></i> <?= date('d M Y', strtotime($row['tanggal_publikasi'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada artikel yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Render Custom Pagination Bootstrap 5 -->
    <?php if (isset($pager)): ?>
    <div class="d-flex justify-content-center mt-5">
        <?= $pager->links('group_artikel', 'bootstrap_full') ?>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection(); ?>


