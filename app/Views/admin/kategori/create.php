<?= $this->extend('admin/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4 h3 fw-bold text-gray-800">Tambah Kategori</h1>
    <p class="text-muted small mb-4">Buat kategori baru untuk pengelompokan artikel.</p>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm">
            <?= session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-4">
            <form action="/admin/kategori/store" method="post">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="nama_kategori" class="form-label fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" class="form-control form-control-lg" id="nama_kategori" name="nama_kategori" value="<?= old('nama_kategori'); ?>" placeholder="Contoh: Teknologi, Pemrograman..." required>
                </div>

                <hr class="my-4">
                <div class="d-flex justify-content-between">
                    <a href="/admin/kategori" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-5 py-2 rounded-pill shadow-sm">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>