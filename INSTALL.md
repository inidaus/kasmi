# INSTALL.md
# Panduan Instalasi KASMI (KAS-MIWH v1.1.0)

Panduan instalasi aplikasi KASMI menggunakan:

- PHP 8.2
- CodeIgniter 4
- MySQL
- Apache / Nginx
- Composer

---

# 📋 Persyaratan Sistem

Minimal requirement server:

| Software | Versi |
|---|---|
| PHP | 8.2+ |
| MySQL | 5.7+ / MariaDB |
| Composer | Latest |
| Apache / Nginx | Recommended |
| Extensions PHP | intl, mbstring, json, mysqli |

---

# 📦 1. Clone Repository

```bash
git clone https://github.com/inidaus/kasmi.git
```

Masuk ke folder project:

```bash
cd kasmi
```

---

# 📥 2. Install Dependency

Jalankan Composer:

```bash
composer install
```

---

# ⚙️ 3. Copy File Environment

Copy file `.env.example` menjadi `.env`

Linux / MacOS:

```bash
cp env .env
```

Windows CMD:

```bash
copy env .env
```

---

# 🗄️ 4. Buat Database

Buat database baru di MySQL:

```sql
CREATE DATABASE kasmi;
```

---

# 📂 5. Import Database

Import file database:

```bash
database/kasmi.sql
```

Menggunakan phpMyAdmin atau command line.

---

# 🔧 6. Konfigurasi Database

Edit file `.env`

```env
database.default.hostname = localhost
database.default.database = kasmi
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

---

# 🔑 7. Generate App Key

Jalankan perintah:

```bash
php spark key:generate
```

---

# ▶️ 8. Jalankan Project

Menggunakan server bawaan CodeIgniter:

```bash
php spark serve
```

Buka browser:

```bash
http://localhost:8080
```

---

# 👤 Login Default

Silakan sesuaikan dengan data administrator yang tersedia pada database.

Contoh:

```text
Username : admin
Password : admin123
```

> Segera ubah password setelah login pertama.

---

# 📁 Struktur Folder Penting

```bash
app/
linki/
writable/
database/
```

---

# 🛠️ Troubleshooting

## Permission Error

Pastikan folder berikut writable:

```bash
writable/
```

---

## Composer Tidak Terdeteksi

Cek instalasi Composer:

```bash
composer -V
```

---

## PHP Tidak Terdeteksi

Cek versi PHP:

```bash
php -v
```

Pastikan PHP sudah masuk PATH system.

---

# 🔒 Keamanan

Disarankan:

- Gunakan HTTPS pada production
- Ganti password default
- Backup database secara berkala
- Jangan upload file `.env`

---

# 🚀 Deployment Production

Disarankan menggunakan:

- VPS Linux
- Apache / Nginx
- Cloudflare
- SSL HTTPS

---

# ❤️ Penutup

Terima kasih telah menggunakan KASMI.

Semoga aplikasi ini membantu pengelolaan kas sekolah menjadi lebih mudah, rapi, dan efisien.