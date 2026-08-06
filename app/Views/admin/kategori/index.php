<?= $this->extend('admin/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">Kelola Kategori</h1>
            <p class="text-muted small mb-0">Daftar seluruh kategori artikel pada sistem.</p>
        </div>
        <a href="/admin/kategori/create" class="btn btn-primary px-3 shadow-sm rounded-pill">
            <i class="fas fa-plus me-1"></i> Tambah Kategori
        </a>
    </div>

    <!-- Alert Notifikasi -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> <?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Tabel Kategori -->
    <div class="card shadow-sm border-0 rounded-3 overflow-hidden mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="10%">#</th>
                            <th>Nama Kategori</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kategori)): ?>
                            <?php $no = 1; foreach($kategori as $row): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="fw-semibold text-dark"><?= esc($row['nama_kategori']); ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="/admin/kategori/edit/<?= $row['id']; ?>" class="btn btn-warning btn-sm px-3 text-white fw-semibold shadow-sm">
                                                <i class="fas fa-edit me-1"></i> Edit
                                            </a>
                                            <a href="/admin/kategori/delete/<?= $row['id']; ?>" class="btn btn-danger btn-sm px-3 fw-semibold shadow-sm" onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                <i class="fas fa-trash-alt me-1"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>