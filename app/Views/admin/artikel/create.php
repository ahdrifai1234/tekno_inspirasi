<?= $this->extend('admin/template'); ?>

<?= $this->section('content'); ?>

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
                <input type="text" name="penulis" class="form-control" value="<?= old('penulis'); ?>">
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

<?= $this->endSection(); ?>