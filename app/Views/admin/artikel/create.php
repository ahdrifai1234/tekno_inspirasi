<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Artikel - TeknoInspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4 mb-5">
        <h2>Tambah Artikel Baru</h2>
        
        <?php if(session()->get('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                <?php foreach(session()->get('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <form action="/admin/artikel/store" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Judul Artikel</label>
                <input type="text" name="judul" class="form-control" value="<?= old('judul'); ?>" required>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach($kategori as $kat): ?>
                        <option value="<?= $kat['id']; ?>"><?= $kat['nama_kategori']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" value="<?= old('penulis'); ?>" required>
            </div>
            <div class="mb-3">
                <label>Isi Artikel</label>
                <textarea name="isi_artikel" id="summernote" class="form-control" required><?= old('isi_artikel'); ?></textarea>
            </div>
            <div class="mb-3">
                <label>Gambar Artikel</label>
                <input type="file" name="gambar" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="/admin/artikel" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <!-- Script jQuery & Summernote -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    <script>
        $('#summernote').summernote({
            placeholder: 'Tulis isi artikel teknologi di sini...',
            tabsize: 2,
            height: 300
        });
    </script>
</body>
</html>