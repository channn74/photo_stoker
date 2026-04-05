<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow-lg border-0 overflow-hidden">
            <img src="<?= base_url('uploads/' . $photo['filename']) ?>" alt="<?= $photo['judul'] ?>" class="card-img" style="height: 500px; object-fit: cover;">
        </div>
    </div>

    <div class="col-md-4">
        <!-- Photo Info Card -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-body">
                <h2 class="card-title mb-3">
                    <?= $photo['judul'] ?>
                </h2>

                <div class="mb-3">
                    <h5 style="color: var(--secondary-color);">
                        Rp <?= number_format($photo['harga'], 0, ',', '.') ?>
                    </h5>
                </div>

                <div class="mb-3">
                    <span class="badge bg-info" style="font-size: 0.9rem; padding: 0.5rem 0.75rem;">
                        <i class="fas fa-tag"></i> <?= $photo['kategori'] ?>
                    </span>
                </div>

                <div class="mb-3">
                    <small class="text-muted d-block">
                        <i class="fas fa-eye"></i> Dilihat: <strong><?= number_format($photo['views'], 0, ',', '.') ?></strong> kali
                    </small>
                    <small class="text-muted d-block">
                        <i class="fas fa-calendar"></i> Diupload: <strong><?= date('d M Y', strtotime($photo['created_at'])) ?></strong>
                    </small>
                </div>

                <hr>

                <h5 class="mb-3">Deskripsi</h5>
                <p class="text-muted">
                    <?= nl2br($photo['deskripsi']) ?>
                </p>

                <hr>

                <!-- Fotografer Card -->
                <h5 class="mb-3">Fotografer</h5>
                <div class="card border-0 bg-light">
                    <div class="card-body text-center">
                        <?php if ($user['foto_profil']): ?>
                            <img src="<?= base_url('uploads/profile/' . $user['foto_profil']) ?>" alt="<?= $user['username'] ?>" class="rounded-circle mb-3" style="width: 80px; height: 80px; object-fit: cover;">
                        <?php else: ?>
                            <div class="text-center mb-3">
                                <i class="fas fa-user-circle" style="font-size: 80px; color: var(--primary-color);"></i>
                            </div>
                        <?php endif; ?>
                        <h6 class="mb-2">
                            <a href="<?= base_url('profile/' . $user['username']) ?>" class="text-decoration-none">
                                <?= $user['username'] ?>
                            </a>
                        </h6>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-images"></i> <?= $userPhotosCount ?> foto
                        </p>
                        <a href="<?= base_url('profile/' . $user['username']) ?>" class="btn btn-sm btn-primary w-100">
                            <i class="fas fa-user"></i> Lihat Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Actions -->
        <?php if (session()->get('logged_in') && session()->get('user_id') == $photo['user_id']): ?>
            <div class="card shadow-lg border-0 bg-warning-light">
                <div class="card-body">
                    <p class="text-muted small mb-3">Ini adalah foto Anda</p>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('photo/edit/' . $photo['id']) ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit Foto
                        </a>
                        <a href="<?= base_url('photo/delete/' . $photo['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus foto ini?')">
                            <i class="fas fa-trash"></i> Hapus Foto
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <a href="javascript:history.back()" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<style>
    .bg-warning-light {
        background-color: #fffbeb !important;
        border: 1px solid #fde68a !important;
    }
</style>
<?= $this->endSection() ?>