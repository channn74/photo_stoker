<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1 class="mb-4">
    <i class="fas fa-images"></i> Explore Foto
</h1>

<!-- Search Section -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="<?= base_url('/home/explore') ?>" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari foto berdasarkan judul atau deskripsi..." value="<?= $search ?>">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
        </form>
    </div>
    <div class="col-md-4">
        <select class="form-select" id="categorySelect">
            <option value="">Semua Kategori</option>
            <?php if ($categories): ?>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['kategori'] ?>" <?= $cat['kategori'] === $category ? 'selected' : '' ?>>
                        <?= $cat['kategori'] ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>
</div>

<!-- Foto Grid -->
<div class="row mb-5">
    <?php if ($photos): ?>
        <?php foreach ($photos as $photo): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card shadow-sm border-0 h-100 overflow-hidden" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
                    <div class="position-relative" style="height: 250px; overflow: hidden;">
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
                                <?= substr($photo['judul'], 0, 30) ?>...
                            </a>
                        </h5>
                        <p class="card-text text-muted small">
                            <?= substr($photo['deskripsi'], 0, 60) ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-user"></i>
                                    <a href="<?= base_url('profile/' . $photo['username']) ?>" class="text-decoration-none">
                                        <?= $photo['username'] ?>
                                    </a>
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
                <i class="fas fa-info-circle"></i> Tidak ada foto yang ditemukan.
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
</style>

<script>
    document.getElementById('categorySelect').addEventListener('change', function() {
        const category = this.value;
        if (category) {
            window.location.href = '<?= base_url('/home/explore') ?>?category=' + category;
        } else {
            window.location.href = '<?= base_url('/home/explore') ?>';
        }
    });
</script>
<?= $this->endSection() ?>