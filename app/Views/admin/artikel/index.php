<?= $this->extend('admin/template'); ?>

<?= $this->section('content'); ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manajemen Artikel</h2>
        <a href="/admin/artikel/create" class="btn btn-primary">+ Tambah Artikel</a>
    </div>
    <?php if(session()->getFlashdata('success')):?>
        <div class="alert alert-success"><?= session()->getFlashdata('success'); ?></div>
    <?php endif;?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Thumnail</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($artikel as $row): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <?php if ($row['gambar']): ?>
                        <img src="/uploads/artikel/thumbnail/<?= $row['gambar']; ?>" alt="Thumbnail" class="img-thumbnail" style="max-width: 100px;">
                    <?php else: ?>
                        <img src="/uploads/artikel/thumbnail/images_default_thumbnail.jpg" alt="Default Thumbnail" class="img-thumbnail" style="max-width: 100px;">
                    <?php endif; ?>
                </td>
                <!-- Kolom Judul -->
                <td><?= (strlen($row['judul']) > 50) ? substr(esc($row['judul']), 0, 50) . '... <a href="/admin/artikel/detail/' . $row['id'] . '" class="text-primary text-decoration-none small">selengkapnya</a>' : esc($row['judul']); ?></td>

                <!-- Kolom Kategori -->
                <td><?= esc($row['nama_kategori']); ?></td>

                <!-- Kolom Penulis -->
                <td><?= (strlen($row['penulis']) > 20) ? substr(esc($row['penulis']), 0, 20) . '...' : esc($row['penulis']); ?></td>

                <!-- Kolom Tanggal -->
                <td><?= date('d M Y, H:i', strtotime($row['tanggal_publikasi'])); ?></td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="/admin/artikel/edit/<?= $row['id']; ?>" class="btn btn-warning btn-sm px-3 text-white fw-semibold shadow-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <a href="/admin/artikel/delete/<?= $row['id']; ?>" class="btn btn-danger btn-sm px-3 fw-semibold shadow-sm" onclick="return confirm('Yakin ingin menghapus artikel ini?')">
                            <i class="fas fa-trash-alt me-1"></i> Hapus
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?= $this->endSection(); ?>