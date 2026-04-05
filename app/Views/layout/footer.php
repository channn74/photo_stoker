<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-3 footer-section">
                <h5><i class="fas fa-camera"></i> Photo Stoker</h5>
                <p>Platform untuk fotografer mengunggah dan menjual karya foto berkualitas tinggi.</p>
            </div>
            <div class="col-md-3 footer-section">
                <h5>Menu</h5>
                <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Beranda</a>
                <a href="<?= base_url('/home/explore') ?>"><i class="fas fa-images"></i> Explore Foto</a>
                <a href="<?= base_url('/auth/login') ?>"><i class="fas fa-sign-in-alt"></i> Login</a>
            </div>
            <div class="col-md-3 footer-section">
                <h5>Akun</h5>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('/profile') ?>"><i class="fas fa-user"></i> Profil</a>
                    <a href="<?= base_url('/photo/my-photos') ?>"><i class="fas fa-image"></i> Foto Saya</a>
                    <a href="<?= base_url('/photo/upload') ?>"><i class="fas fa-cloud-upload-alt"></i> Upload Foto</a>
                <?php else: ?>
                    <a href="<?= base_url('/auth/register') ?>"><i class="fas fa-user-plus"></i> Daftar</a>
                    <a href="<?= base_url('/auth/login') ?>"><i class="fas fa-sign-in-alt"></i> Login</a>
                <?php endif; ?>
            </div>
            <div class="col-md-3 footer-section">
                <h5>Kontak</h5>
                <p><i class="fas fa-envelope"></i> info@photostoker.com</p>
                <p><i class="fas fa-phone"></i> +62 822 2961 4534</p>
                <p><i class="fas fa-map-marker-alt"></i> Indonesia</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Photo Stoker. Semua hak cipta dilindungi. | Website untuk fotografer profesional</p>
        </div>
    </div>
</footer>