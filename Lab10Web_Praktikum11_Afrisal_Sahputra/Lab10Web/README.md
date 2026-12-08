# Praktikum 11: Autentikasi dan Manajemen Sesi PHP
**Nama:** Afrisal Sahputra  
**NIM:** 312510398  
**Mata Kuliah:** Pemrograman Web  

## Struktur Direktori (Pemisahan Bahasa: PHP, SQL, CSS, Apache Config)
- `sql/database.sql` — Skema database MySQL (`users` dan `artikel`)
- `assets/css/style.css` — Styling terpisah (CSS murni)
- `.htaccess` — Konfigurasi URL Rewrite Apache
- `router.php` — Router bantuan untuk PHP Built-in Server di VS Code
- `config.php` — Konfigurasi koneksi database
- `index.php` — Front controller & whitelist routing
- `class/Database.php`, `class/Form.php`, `class/Auth.php` — Class OOP
- `module/auth/` — Modul `register.php`, `login.php`, `logout.php`
- `module/dashboard/` — Modul `index.php` dan `profil.php`
- `module/admin/kelola.php` — Halaman khusus role `admin`
- `module/artikel/` — Modul CRUD Praktikum 10

## Cara Menjalankan di VS Code
1. Import file `sql/database.sql` ke MySQL / phpMyAdmin.
2. Sesuaikan kredensial database pada `config.php`.
3. Buka terminal di VS Code pada folder `Lab10Web`, lalu jalankan:
   ```bash
   php -S localhost:8000 router.php
   ```
4. Buka browser dan akses `http://localhost:8000/Lab10Web/auth/register`.
