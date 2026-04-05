<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="jumbotron bg-gradient p-5 rounded" style="background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);">
            <div class="text-white">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-camera"></i> Selamat Datang di Photo Stoker
                </h1>
                <p class="lead mb-4">Jelajahi koleksi foto terbaik dari fotografer profesional di seluruh Indonesia</p>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('/home/explore') ?>" class="btn btn-light btn-lg">
                        <i class="fas fa-search"></i> Jelajahi Foto
                    </a>
                    <?php if (!session()->get('logged_in')): ?>
                        <a href="<?= base_url('/auth/register') ?>" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus"></i> Daftar Sekarang
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/photo/upload') ?>" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Foto
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Foto Terbaru Section -->
<div class="row mb-5">
    <div class="col-12 mb-4">
        <h2 class="mb-3">
            <i class="fas fa-images"></i> Foto Terbaru
        </h2>
        <p class="text-muted">Koleksi foto terbaru dari para fotografer talenta</p>
    </div>

    <?php if ($photos): ?>
        <?php foreach ($photos as $photo): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card shadow-sm border-0 h-100 overflow-hidden" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div class="position-relative" style="height: 250px; overflow: hidden;">
                        <img src="<?= base_url('uploads/' . $photo['filename']) ?>" class="card-img-top w-100 h-100" style="object-fit: cover; cursor: pointer;" data-bs-toggle="tooltip" title="Klik untuk melihat detail">
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-dark">
                                <i class="fas fa-eye"></i> <?= number_format($photo['views'], 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <a href="<?= base_url('photo/detail/' . $photo['id']) ?>" class="text-decoration-none" style="color: var(--primary-color);">
                                <?= substr($photo['judul'], 0, 30) ?>...
                            </a>
                        </h5>
                        <p class="card-text text-muted small">
                            <?= substr($photo['deskripsi'], 0, 60) ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> <?= $photo['username'] ?>
                                </small>
                                <br>
                                <small class="badge bg-info">
                                    <?= $photo['kategori'] ?>
                                </small>
                            </div>
                            <h5 class="mb-0" style="color: var(--secondary-color);">
                                Rp <?= number_format($photo['harga'], 0, ',', '.') ?>
                            </h5>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0">
                        <a href="<?= base_url('photo/detail/' . $photo['id']) ?>" class="btn btn-sm btn-primary w-100">
                            <i class="fas fa-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> Belum ada foto. Jadilah yang pertama mengunggah!
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($pager): ?>
    <div class="row">
        <div class="col-12 d-flex justify-content-center">
            <?= $pager ?>
        </div>
    </div>
<?php endif; ?>

<style>
    .card {
        border-radius: 12px;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }

    .jumbotron {
        border-radius: 15px;
    }

    .btn-lg {
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
    }
</style>
<?= $this->endSection() ?>