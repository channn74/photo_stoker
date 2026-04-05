<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient p-4" style="background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);">
                <h3 class="text-white mb-0">
                    <i class="fas fa-edit"></i> Edit Foto
                </h3>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= base_url('/photo/edit/' . $photo['id']) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="judul" class="form-label">
                            <i class="fas fa-heading"></i> Judul Foto <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control <?= isset($validation) && $validation->hasError('judul') ? 'is-invalid' : '' ?>" id="judul" name="judul" value="<?= $photo['judul'] ?>" required>
                        <?php if (isset($validation) && $validation->hasError('judul')): ?>
                            <div class="invalid-feedback d-block">
                                <?= $validation->getError('judul') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-file-alt"></i> Deskripsi <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control <?= isset($validation) && $validation->hasError('deskripsi') ? 'is-invalid' : '' ?>" id="deskripsi" name="deskripsi" rows="4" required><?= $photo['deskripsi'] ?></textarea>
                        <?php if (isset($validation) && $validation->hasError('deskripsi')): ?>
                            <div class="invalid-feedback d-block">
                                <?= $validation->getError('deskripsi') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">
                                <i class="fas fa-tag"></i> Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control <?= isset($validation) && $validation->hasError('harga') ? 'is-invalid' : '' ?>" id="harga" name="harga" value="<?= $photo['harga'] ?>" required>
                            <?php if (isset($validation) && $validation->hasError('harga')): ?>
                                <div class="invalid-feedback d-block">
                                    <?= $validation->getError('harga') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">
                                <i class="fas fa-list"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select <?= isset($validation) && $validation->hasError('kategori') ? 'is-invalid' : '' ?>" id="kategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>" <?= $photo['kategori'] === $cat ? 'selected' : '' ?>>
                                        <?= $cat ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($validation) && $validation->hasError('kategori')): ?>
                                <div class="invalid-feedback d-block">
                                    <?= $validation->getError('kategori') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-image"></i> Foto Saat Ini
                        </label>
                        <img src="<?= base_url('uploads/' . $photo['filename']) ?>" alt="<?= $photo['judul'] ?>" style="max-width: 100%; height: auto; border-radius: 8px;">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Update Foto
                        </button>
                        <a href="<?= base_url('/photo/my-photos') ?>" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>