<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>TeknoInspirasi - Portal Berita & Edukasi Teknologi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">TeknoInspirasi</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="/">Beranda</a>
                <a class="nav-link" href="/semua-artikel">Semua Artikel</a>
                <a class="nav-link" href="/tentang">Tentang</a>
                <a class="nav-link btn btn-outline-light btn-sm ms-2" href="/login">Login Admin</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
            <div class="container-fluid py-3">
                <h1 class="display-5 fw-bold">Selamat Datang di TeknoInspirasi</h1>
                <p class="col-md-8 fs-4">Portal informasi terdepan seputar perkembangan Artificial Intelligence, Pemrograman, Gadget, dan Cybersecurity.</p>
            </div>
        </div>

        <h3 class="mb-3">Artikel Teknologi Terbaru</h3>
        <div class="row">
            <?php foreach($artikel as $row): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-shadow h-100">
                    <img src="/uploads/artikel/<?= $row['gambar']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="...">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2"><?= $row['nama_kategori']; ?></span>
                        <h5 class="card-title"><?= $row['judul']; ?></h5>
                        <p class="card-text text-muted small">Oleh <?= $row['penulis']; ?> | <?= $row['tanggal_publikasi']; ?></p>
                        <a href="/artikel/detail/<?= $row['id']; ?>" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>