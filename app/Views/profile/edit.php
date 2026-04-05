<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-gradient p-4" style="background: linear-gradient(135deg, #6366f1 0%, #ec4899 100%);">
                <h3 class="text-white mb-0">
                    <i class="fas fa-edit"></i> Edit Profil
                </h3>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="<?= base_url('/profile/edit') ?>" enctype="multipart/form-data" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-4 text-center">
                        <label class="form-label">
                            <i class="fas fa-camera"></i> Foto Profil Saat Ini
                        </label>
                        <?php if ($user['foto_profil']): ?>
                            <img src="<?= base_url('uploads/profile/' . $user['foto_profil']) ?>" alt="<?= $user['username'] ?>" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                        <?php else: ?>
                            <div class="rounded-circle mx-auto" style="width: 120px; height: 120px; background-color: #e5e7eb; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user-circle" style="font-size: 80px; color: #9ca3af;"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">
                            <i class="fas fa-user"></i> Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control <?= isset($validation) && $validation->hasError('username') ? 'is-invalid' : '' ?>" id="username" name="username" value="<?= $user['username'] ?>" required>
                        <?php if (isset($validation) && $validation->hasError('username')): ?>
                            <div class="invalid-feedback d-block">
                                <?= $validation->getError('username') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= $user['email'] ?>" required>
                        <?php if (isset($validation) && $validation->hasError('email')): ?>
                            <div class="invalid-feedback d-block">
                                <?= $validation->getError('email') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label for="foto_profil" class="form-label">
                            <i class="fas fa-image"></i> Update Foto Profil (Opsional)
                        </label>
                        <div class="input-group">
                            <input type="file" class="form-control <?= isset($validation) && $validation->hasError('foto_profil') ? 'is-invalid' : '' ?>" id="foto_profil" name="foto_profil" accept="image/*">
                            <label class="input-group-text" for="foto_profil">
                                <i class="fas fa-folder-open"></i> Browse
                            </label>
                        </div>
                        <small class="text-muted d-block mt-2">
                            Format: JPG, JPEG, PNG, GIF, WEBP | Ukuran maksimal: 2MB
                        </small>
                        <?php if (isset($validation) && $validation->hasError('foto_profil')): ?>
                            <div class="invalid-feedback d-block">
                                <?= $validation->getError('foto_profil') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div id="preview" class="mb-3 d-none text-center">
                        <img id="previewImg" src="" alt="Preview" style="width: 120px; height: 120px; object-fit: cover; border-radius: 50%;">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="<?= base_url('/profile') ?>" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('foto_profil').addEventListener('change', function(e) {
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