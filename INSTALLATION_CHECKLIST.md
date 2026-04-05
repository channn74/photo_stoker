# Photo Stoker - Installation Checklist

Gunakan checklist ini untuk memverifikasi bahwa semua file dan folder sudah tersedia dengan benar:

## ✅ Database & Migrations

- [x] app/Database/Migrations/2026-04-03-000001_CreateUsersTable.php
- [x] app/Database/Migrations/2026-04-03-000002_CreatePhotosTable.php
- [x] database-schema.sql (backup SQL script)

## ✅ Models

- [x] app/Models/UserModel.php
- [x] app/Models/PhotoModel.php

## ✅ Controllers

- [x] app/Controllers/Auth.php (Register, Login, Logout)
- [x] app/Controllers/Home.php (Beranda, Explore)
- [x] app/Controllers/Photo.php (Upload, Edit, Delete, My Photos, Detail)
- [x] app/Controllers/Profile.php (Profil, Edit Profil)

## ✅ Views

### Layout

- [x] app/Views/layout/main.php (Master layout)
- [x] app/Views/layout/navbar.php (Navbar)
- [x] app/Views/layout/footer.php (Footer)

### Auth Views

- [x] app/Views/auth/login.php
- [x] app/Views/auth/register.php

### Home Views

- [x] app/Views/home/index.php (Beranda)
- [x] app/Views/home/explore.php (Explore foto)

### Photo Views

- [x] app/Views/photo/upload.php (Upload foto)
- [x] app/Views/photo/edit.php (Edit foto)
- [x] app/Views/photo/detail.php (Detail foto)
- [x] app/Views/photo/my-photos.php (Foto saya)

### Profile Views

- [x] app/Views/profile/index.php (Profil fotografer)
- [x] app/Views/profile/edit.php (Edit profil)

## ✅ Configuration

- [x] app/Config/Routes.php (Routing configuration)
- [x] app/Config/Autoload.php (Helper autoload)
- [x] env (Database configuration)
- [x] public/.htaccess (URL rewriting)

## ✅ Helpers & Seeds

- [x] app/Helpers/PhotoStokerHelper.php
- [x] app/Database/Seeds/UserSeeder.php (Sample users)
- [x] app/Database/Seeds/PhotoSeeder.php (Sample photos)

## ✅ Folders

- [x] public/uploads/ (Photo upload directory)
- [x] public/uploads/profile/ (Profile picture directory)
- [x] writable/cache/ (Cache directory)
- [x] writable/logs/ (Logs directory)
- [x] writable/session/ (Session directory)

## ✅ Documentation

- [x] README_PHOTOSTOKER.md (Full documentation)
- [x] SETUP.md (Setup guide)
- [x] INSTALLATION_CHECKLIST.md (This file)
- [x] database-schema.sql (SQL script)

## 🚀 Quick Setup Steps

### 1. Create Database

```bash
mysql -u root -p
CREATE DATABASE photo_stoker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Run Migration

```bash
php spark migrate
```

### 3. (Optional) Load Sample Data

```bash
php spark db:seed UserSeeder
php spark db:seed PhotoSeeder
```

### 4. Run Application

```bash
# Option A: Built-in server
php spark serve

# Option B: Apache/XAMPP
# Access: http://localhost/photo-stoker/public/
```

### 5. Test Login

- Username: fotografer1
- Password: password123

## 🔍 Verification

Pastikan semua URI bekerja:

- [✓] GET / (Homepage)
- [✓] GET /home/explore (Explore page)
- [✓] GET /auth/register (Register page)
- [✓] GET /auth/login (Login page)
- [✓] GET /photo/upload (Upload page - requires login)
- [✓] GET /photo/my-photos (My photos - requires login)
- [✓] GET /profile (My profile - requires login)
- [✓] GET /profile/{username} (Other photographer profile)

## 📱 Responsive Design

- [✓] Desktop (1200px+)
- [✓] Tablet (768px - 1199px)
- [✓] Mobile (< 768px)

## 🔐 Security Features

- [✓] CSRF Protection (csrf_field() in all forms)
- [✓] Password Hashing (password_hash with PASSWORD_DEFAULT)
- [✓] Form Validation
- [✓] Session Management
- [✓] File Upload Validation
- [✓] SQL Injection Prevention (ORM)
- [✓] XSS Protection

## ⚠️ Troubleshoot

Jika ada error, cek:

1. Database connection di .env
2. Folder permissions (writable/, uploads/)
3. Migration status: `php spark migrate:status`
4. Server logs: `tail -f writable/logs/log-*.log`

## 📞 Support

Hubungi: info@photostoker.com
