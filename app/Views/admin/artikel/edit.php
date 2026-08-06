<?= $this->extend('admin/template'); ?>

<?= $this->section('content'); ?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Artikel</h1>
    <nav aria-label="breadcrumb" class="bg-white shadow-sm px-3 py-2 rounded-3 mb-4 border">
        <ol class="breadcrumb mb-0 align-items-center">
            <li class="breadcrumb-item">
                <a href="/admin/dashboard" class="text-decoration-none text-primary fw-semibold">
                    <i class="fas fa-home me-1"></i> Dashboard
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="/admin/artikel" class="text-decoration-none text-secondary">
                    Kelola Artikel
                </a>
            </li>
            <li class="breadcrumb-item active " aria-current="page">
                Edit Artikel
            </li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-edit me-1"></i> Form Perbarui Artikel
        </div>
    <div class="card-body">
        
    
        <?php if(session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error); ?></li>
                    <?php endforeach ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <form action="/admin/artikel/update/<?= $artikel['id']; ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field(); ?>
                
                <!-- Input Hidden untuk Gambar Lama -->
                <input type="hidden" name="gambar_lama" value="<?= $artikel['gambar']; ?>">

                <div class="mb-3">
                    <label for="judul" class="form-label fw-bold">Judul Artikel</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="<?= esc($artikel['judul']); ?>" required>
                </div>

                <!-- Input Penulis Ditambahkan Di Sini -->
                <div class="mb-3">
                    <label for="penulis" class="form-label fw-bold">Penulis</label>
                    <input type="text" class="form-control" id="penulis" name="penulis" value="<?= esc($artikel['penulis'] ?? ''); ?>" placeholder="Masukkan nama penulis...">
                </div>

                <div class="mb-3">
                    <label for="kategori_id" class="form-label fw-bold">Kategori</label>
                    <select class="form-select" id="kategori_id" name="kategori_id" required>
                        <?php foreach($kategori as $kat): ?>
                            <option value="<?= $kat['id']; ?>" <?= ($kat['id'] == $artikel['kategori_id']) ? 'selected' : ''; ?>>
                                <?= $kat['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Bagian Thumbnail Sejajar Kiri & Kanan -->
                <div class="mb-3 border p-3 rounded bg-light">
                    <label class="form-label fw-bold d-block mb-2">Pengaturan Thumbnail</label>
                    <div class="row align-items-center">
                        <!-- Sisi Kiri: Preview Thumbnail Saat Ini -->
                        <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                            <span class="d-block text-muted small mb-1">Thumbnail Saat Ini:</span>
                            <img src="/uploads/artikel/thumbnail/<?= $artikel['gambar'] ? $artikel['gambar'] : 'default.jpg'; ?>" class="img-thumbnail shadow-sm" style="width: 180px; height: 120px; object-fit: cover;">
                        </div>

                        <!-- Sisi Kanan: Input Ganti Thumbnail -->
                        <div class="col-md-8">
                            <label for="gambar" class="form-label fw-semibold">Ganti Thumbnail (Opsional)</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
                            <div class="form-text text-muted mt-1">Format: JPG, PNG, atau JPEG. Biarkan kosong jika tidak ingin mengubah gambar.</div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="isi_artikel" class="form-label fw-bold">Isi Artikel</label>
                    <textarea class="form-control" id="isi_artikel" name="isi_artikel" rows="12" required><?= esc($artikel['isi_artikel']); ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/admin/artikel" class="btn btn-secondary px-4">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script Summernote -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof jQuery !== 'undefined' && typeof $.fn.summernote !== 'undefined') {
            $('#isi_artikel').summernote({
                placeholder: 'Tulis isi artikel di sini...',
                tabsize: 2,
                height: 350,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        }
    });
</script>

<?= $this->endSection(); ?>