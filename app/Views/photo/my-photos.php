<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">
    <i class="fas fa-image"></i> Foto Saya
</h1>

<div class="row mb-4">
    <div class="col-12">
        <a href="<?= base_url('/photo/upload') ?>" class="btn btn-primary btn-lg">
            <i class="fas fa-cloud-upload-alt"></i> Upload Foto Baru
        </a>
    </div>
</div>

<?php if ($totalPhotos > 0): ?>
    <div class="row mb-3">
        <div class="col-12">
            <p class="text-muted">Total foto: <strong><?= $totalPhotos ?></strong></p>
        </div>
    </div>

    <div class="row mb-5">
        <?php foreach ($photos as $photo): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card shadow-sm border-0 h-100 overflow-hidden">
                    <div class="position-relative" style="height: 250px; overflow: hidden;">
                        <img src="<?= base_url('uploads/' . $photo['filename']) ?>" class="card-img-top w-100 h-100" style="object-fit: cover;">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-dark">
                                <i class="fas fa-eye"></i> <?= number_format($photo['views'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <?= substr($photo['judul'], 0, 30) ?>...
                        </h5>
                        <p class="card-text text-muted small">
                            <?= substr($photo['deskripsi'], 0, 60) ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="badge bg-info">
                                <?= $photo['kategori'] ?>
                            </small>
                            <h6 mb-0" style="color: var(--secondary-color);">
                                Rp <?= number_format($photo['harga'], 0, ',', '.') ?>
                            </h6>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0">
                        <div class="d-grid gap-2">
                            <a href="<?= base_url('photo/detail/' . $photo['id']) ?>" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                            <a href="<?= base_url('photo/edit/' . $photo['id']) ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= base_url('photo/delete/' . $photo['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pager): ?>
        <div class="row">
            <div class="col-12 d-flex justify-content-center">
                <?= $pager ?>
            </div>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="alert alert-info text-center" style="padding: 3rem;">
        <i class="fas fa-inbox" style="font-size: 3rem; color: #6366f1; margin-bottom: 1rem;"></i>
        <h4>Belum ada foto</h4>
        <p class="text-muted">Anda belum mengunggah foto apapun. Mulai upload foto Anda sekarang!</p>
        <a href="<?= base_url('/photo/upload') ?>" class="btn btn-primary mt-3">
            <i class="fas fa-cloud-upload-alt"></i> Upload Foto Pertama Saya
        </a>
    </div>
<?php endif; ?>

<style>
    .card {
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }
</style>
<?= $this->endSection() ?>