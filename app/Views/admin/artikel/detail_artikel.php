<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $artikel['judul']; ?> - TeknoInspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">TeknoInspirasi</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link" href="/semua-artikel">Semua Artikel</a>
                <a class="nav-link" href="/tentang">Tentang</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <span class="badge bg-primary mb-2"><?= $artikel['nama_kategori']; ?></span>
                <h1 class="fw-bold mb-3"><?= $artikel['judul']; ?></h1>
                <p class="text-muted">Ditulis oleh <strong><?= $artikel['penulis']; ?></strong> pada <?= $artikel['tanggal_publikasi']; ?></p>
                
                <img src="/uploads/artikel/<?= $artikel['gambar']; ?>" class="img-fluid rounded mb-4 w-100" style="max-height: 400px; object-fit: cover;" alt="...">
                
                <div class="content">
                    <?= $artikel['isi_artikel']; ?>
                </div>

                <div class="mt-5">
                    <a href="/" class="btn btn-secondary">&larr; Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>