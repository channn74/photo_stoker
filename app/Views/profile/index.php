<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-5">
    <div class="col-md-4 mb-4">
        <div class="card shadow-lg border-0 text-center">
            <div class="card-body">
                <?php if ($user['foto_profil']): ?>
                    <img src="<?= base_url('uploads/profile/' . $user['foto_profil']) ?>" alt="<?= $user['username'] ?>" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                <?php else: ?>
                    <div class="mb-3">
                        <i class="fas fa-user-circle" style="font-size: 150px; color: var(--primary-color);"></i>
                    </div>
                <?php endif; ?>

                <h2 class="card-title mb-2">
                    <?= $user['username'] ?>
                </h2>

                <p class="text-muted small mb-3">
                    <i class="fas fa-envelope"></i> <?= $user['email'] ?>
                </p>

                <div class="mb-4">
                    <p class="text-muted small">
                        Bergabung: <?= date('d M Y', strtotime($user['created_at'])) ?>
                    </p>
                </div>

                <hr>

                <div class="row text-center mb-4">
                    <div class="col-12">
                        <h4 style="color: var(--primary-color);">
                            <i class="fas fa-images"></i> <?= $totalPhotos ?>
                        </h4>
                        <small class="text-muted">Foto</small>
                    </div>
                </div>

                <?php if ($isOwnProfile): ?>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('/profile/edit') ?>" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Profil
                        </a>
                        <a href="<?= base_url('/photo/upload') ?>" class="btn btn-success">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Foto
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <h3 class="mb-4">
            <i class="fas fa-images"></i> Foto-foto <?= $user['username'] ?>
        </h3>

        <?php if ($totalPhotos > 0): ?>
            <div class="row mb-5">
                <?php foreach ($photos as $photo): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card shadow-sm border-0 h-100 overflow-hidden" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
                            <div class="position-relative" style="height: 200px; overflow: hidden;">
                                <img src="<?= base_url('uploads/' . $photo['filename']) ?>" class="card-img-top w-100 h-100" style="object-fit: cover; cursor: pointer;">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-dark">
                                        <i class="fas fa-eye"></i> <?= number_format($photo['views'], 0, ',', '.') ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title mb-2">
                                    <a href="<?= base_url('photo/detail/' . $photo['id']) ?>" class="text-decoration-none" style="color: var(--primary-color);">
                                        <?= substr($photo['judul'], 0, 25) ?>...
                                    </a>
                                </h5>
                                <p class="card-text text-muted small">
                                    <?= substr($photo['deskripsi'], 0, 50) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="badge bg-info">
                                        <?= $photo['kategori'] ?>
                                    </small>
                                    <h6 class="mb-0" style="color: var(--secondary-color);">
                                        Rp <?= number_format($photo['harga'], 0, ',', '.') ?>
                                    </h6>
                                </div>
                            </div>
                            <div class="card-footer bg-light border-0">
                                <a href="<?= base_url('photo/detail/' . $photo['id']) ?>" class="btn btn-sm btn-primary w-100">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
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
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> <?= $user['username'] ?> belum mengunggah foto apapun.
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .card {
        border-radius: 12px;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }
</style>
<?= $this->endSection() ?>