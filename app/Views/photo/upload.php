<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient p-4" style="background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);">
                <h3 class="text-white mb-0">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Foto
                </h3>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= base_url('/photo/upload') ?>" enctype="multipart/form-data" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="judul" class="form-label">
                            <i class="fas fa-heading"></i> Judul Foto <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control <?= isset($validation) && $validation->hasError('judul') ? 'is-invalid' : '' ?>" id="judul" name="judul" placeholder="Masukkan judul foto" value="<?= old('judul') ?>" required>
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
                        <textarea class="form-control <?= isset($validation) && $validation->hasError('deskripsi') ? 'is-invalid' : '' ?>" id="deskripsi" name="deskripsi" rows="4" placeholder="Masukkan deskripsi foto (minimal 10 karakter)" required><?= old('deskripsi') ?></textarea>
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
                            <input type="number" class="form-control <?= isset($validation) && $validation->hasError('harga') ? 'is-invalid' : '' ?>" id="harga" name="harga" placeholder="0" value="<?= old('harga') ?>" required>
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
                                    <option value="<?= $cat ?>" <?= old('kategori') === $cat ? 'selected' : '' ?>>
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
                        <label for="file_foto" class="form-label">
                            <i class="fas fa-image"></i> File Foto <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="file" class="form-control <?= isset($validation) && $validation->hasError('file_foto') ? 'is-invalid' : '' ?>" id="file_foto" name="file_foto" accept="image/*" required>
                            <label class="input-group-text" for="file_foto">
                                <i class="fas fa-folder-open"></i> Browse
                            </label>
                        </div>
                        <small class="text-muted d-block mt-2">
                            Format: JPG, JPEG, PNG, GIF, WEBP | Ukuran maksimal: 5MB
                        </small>
                        <?php if (isset($validation) && $validation->hasError('file_foto')): ?>
                            <div class="invalid-feedback d-block">
                                <?= $validation->getError('file_foto') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div id="preview" class="mb-3 d-none">
                        <img id="previewImg" src="" alt="Preview" style="max-width: 100%; height: auto; border-radius: 8px;">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('file_foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('preview');
        const previewImg = document.getElementById('previewImg');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImg.src = event.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('d-none');
        }
    });
</script>
<?= $this->endSection() ?>