<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Semua Artikel - TeknoInspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">TeknoInspirasi</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link active" href="/semua-artikel">Semua Artikel</a>
                <a class="nav-link" href="/tentang">Tentang</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Semua Artikel Teknologi</h2>
        <hr>
        <div class="row">
            <?php foreach($artikel as $row): ?>
            <div class="col-md-12 mb-3">
                <div class="card p-3 shadow-sm">
                    <div class="row">
                        <div class="col-md-3">
                            <img src="/uploads/artikel/<?= $row['gambar']; ?>" class="img-fluid rounded" style="height: 140px; width: 100%; object-fit: cover;" alt="...">
                        </div>
                        <div class="col-md-9">
                            <span class="badge bg-info text-dark mb-1"><?= $row['nama_kategori']; ?></span>
                            <h4><a href="/artikel/detail/<?= $row['id']; ?>" class="text-decoration-none"><?= $row['judul']; ?></a></h4>
                            <p class="text-muted small">Ditulis oleh <?= $row['penulis']; ?> pada <?= $row['tanggal_publikasi']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Render Pagination CI4 -->
        <div class="d-flex justify-content-center mt-4">
            <?= $pager->links('group_artikel', 'default_full') ?>
        </div>
    </div>
</body>
</html>