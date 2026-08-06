<?= $this->extend('frontend/layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container my-5">
    <div class="row">
        <!-- KOLOM KIRI: BACA ARTIKEL -->
        <div class="col-lg-8">
            <article class="blog-post bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                
                <!-- Kategori & Tanggal Publikasi -->
                <div class="d-flex align-items-center mb-3">
                    <span class="badge bg-primary px-3 py-2 rounded-pill me-3 shadow-sm">
                        <?= esc($artikel['nama_kategori']); ?>
                    </span>
                    <span class="text-muted small">
                        <i class="far fa-calendar-alt me-1"></i> 
                        <?= date('d M Y, H:i', strtotime($artikel['tanggal_publikasi'])); ?> WIB
                    </span>
                </div>

                <!-- Judul Artikel -->
                <h1 class="fw-bold mb-4 text-dark" style="line-height: 1.3;">
                    <?= esc($artikel['judul']); ?>
                </h1>

                <!-- Gambar Thumbnail Utama -->
                <div class="mb-4 text-center">
                    <img src="/uploads/artikel/thumbnail/<?= $artikel['gambar'] ? $artikel['gambar'] : 'images_blank_dafult.jpg'; ?>" 
                         class="img-fluid rounded-4 shadow-sm w-100" 
                         style="max-height: 450px; object-fit: cover;" 
                         alt="<?= esc($artikel['judul']); ?>">
                </div>

                <!-- Isi Artikel (Hasil Summernote Editor) -->
                <div class="article-content text-secondary" style="font-size: 1.1rem; line-height: 1.8;">
                    <?= $artikel['isi_artikel']; ?>
                </div>

                <!-- Tombol Navigasi & Bagikan -->
                <hr class="my-5">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <a href="/" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
                    </a>
                    
                    <!-- Tombol Bagikan -->
                    <div class="dropdown">
                        <button class="btn btn-light border rounded-pill px-4 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-share-alt me-1 text-primary"></i> Bagikan Artikel
                        </button>
                        <ul class="dropdown-menu shadow">
                            <li>
                                <a class="dropdown-item" href="https://api.whatsapp.com/send?text=<?= urlencode(current_url()); ?>" target="_blank">
                                    <i class="fab fa-whatsapp text-success me-2"></i> WhatsApp
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()); ?>" target="_blank">
                                    <i class="fab fa-facebook text-primary me-2"></i> Facebook
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </article>
        </div>

        <!-- KOLOM KANAN: SIDEBAR ARTIKEL TERBARU -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm border-0 rounded-4 p-3 bg-white">
                <h5 class="fw-bold mb-3 border-bottom pb-3 text-dark">
                    <i class="fas fa-fire text-danger me-2"></i> Artikel Terbaru
                </h5>
                <div class="list-group list-group-flush">
                    <?php if (!empty($sidebarArtikel)): ?>
                        <?php foreach($sidebarArtikel as $side): ?>
                            <a href="/artikel/detail/<?= $side['id']; ?>" class="list-group-item list-group-item-action border-0 px-0 py-3 d-flex align-items-center rounded-3 mb-2 transition-hover">
                                <img src="/uploads/artikel/thumbnail/<?= $side['gambar'] ? $side['gambar'] : 'default.jpg'; ?>" 
                                     class="rounded-3 me-3 shadow-sm" 
                                     style="width: 75px; height: 65px; object-fit: cover;" 
                                     alt="...">
                                <div>
                                    <h6 class="mb-1 text-dark fw-semibold" style="font-size: 0.95rem; line-height: 1.4;">
                                        <?= substr(esc($side['judul']), 0, 45); ?><?= (strlen($side['judul']) > 45) ? '...' : ''; ?>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i> <?= date('d M Y', strtotime($side['tanggal_publikasi'])); ?>
                                    </small>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted small">Belum ada artikel lainnya.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection(); ?>