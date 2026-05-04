# 📝 Laravel Blog

Proyek blog sederhana berbasis Laravel 11 sebagai portfolio junior developer.
Dilengkapi dengan fitur autentikasi, CRUD artikel, kategori, dan komentar.

---

## 🚀 Fitur

- 🔐 Register & Login (Laravel Breeze)
- 📝 CRUD Post (hanya bisa edit/hapus milik sendiri)
- 🏷️ Kategori Post
- 🖼️ Upload Gambar
- 💬 Komentar
- 🔒 Proteksi Policy (otorisasi per user)
- 📄 Pagination

---

## 🛠️ Tech Stack

| Teknologi      | Versi  |
| -------------- | ------ |
| PHP            | >= 8.1 |
| Laravel        | 11.x   |
| MySQL          | >= 8.0 |
| Laravel Breeze | 2.x    |
| Blade          | -      |
| Tailwind CSS   | 3.x    |

---

## ⚙️ Cara Install

### 1. Clone Repository

```bash
git clone https://github.com/username/laravel-blog.git
cd laravel-blog
```

### 2. Install Dependency

```bash
composer install
npm install && npm run build
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env`:

```env
DB_DATABASE=laravel_blog
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Jalankan Migration & Seeder

```bash
php artisan migrate
php artisan db:seed --class=CategorySeeder
```

### 6. Storage Link (untuk upload gambar)

```bash
php artisan storage:link
```

### 7. Jalankan Server

```bash
php artisan serve
```

Buka di browser: `http://localhost:8000`

---

## 📁 Struktur Database

users → data pengguna
categories → kategori artikel
posts → artikel blog
comments → komentar pada artikel

---

## 📸 Screenshot

> _(Tambahkan screenshot tampilan di sini)_

---

## 📌 Konvensi Commit

Proyek ini menggunakan format commit yang konsisten agar mudah dilacak:

| Prefix      | Kegunaan                                          | Contoh                                              |
| ----------- | ------------------------------------------------- | --------------------------------------------------- |
| `main:`     | Perubahan signifikan / mengubah fungsi utama      | `main: add post CRUD with category`                 |
| `fix:`      | Perbaikan bug atau error                          | `fix: resolve auth middleware undefined`            |
| `front:`    | Pekerjaan di sisi Front End / tampilan            | `front: add responsive navbar`                      |
| `feat:`     | Penambahan fitur baru                             | `feat: add comment section on post`                 |
| `refactor:` | Merapikan kode tanpa mengubah fungsi              | `refactor: simplify PostController store method`    |
| `db:`       | Perubahan migration, seeder, atau model           | `db: add image column to posts table`               |
| `config:`   | Perubahan konfigurasi (env, route, provider)      | `config: register PostPolicy in AppServiceProvider` |
| `docs:`     | Perubahan dokumentasi (README, komentar kode)     | `docs: update installation steps in README`         |
| `test:`     | Penambahan atau perbaikan unit test               | `test: add post creation test case`                 |
| `chore:`    | Tugas kecil non-fungsional (cleanup, rename file) | `chore: remove unused variable in PostController`   |

### ✅ Contoh Commit yang Baik

```bash
git commit -m "main: setup laravel project with breeze auth"
git commit -m "db: create posts, categories, comments migration"
git commit -m "feat: add post CRUD with image upload"
git commit -m "feat: add comment store and destroy"
git commit -m "fix: resolve authorize() undefined in Laravel 11"
git commit -m "config: update web.php routes with auth middleware group"
git commit -m "front: create post index and show blade view"
git commit -m "docs: add README with installation guide"
```

---

## 🌿 Struktur Branch (Opsional)

main → kode stabil / production
develop → branch pengembangan utama
feature/xxx → fitur baru (contoh: feature/comment-section)
fix/xxx → perbaikan bug (contoh: fix/auth-middleware)

---

## 👤 Author

**Nicholaus Tuk Risang Watang**  
GitHub: [risang443](https://github.com/risang443)

---

## 📄 Lisensi

[MIT License](LICENSE)
