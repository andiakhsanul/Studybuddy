# StudyBuddy

**StudyBuddy** adalah aplikasi web pengelolaan jadwal harian, tugas akademik, dan pengingat belajar untuk siswa/mahasiswa berbasis **Laravel 10**. Dirancang dengan antarmuka yang tenang, fokus, responsif (desktop, tablet, dan mobile), serta dilengkapi panel administrasi untuk pengelolaan pengguna, kategori, dan pemantauan aktivitas tugas.

---

## Fitur Utama

### Ruang Belajar Siswa
- **Autentikasi & Registrasi Aman:** Login berbasis sesi, rate limiting (`throttle`), proteksi CSRF termasuk `POST /logout`, dan validasi input via `FormRequest`.
- **Dashboard & Ringkasan Harian:** Menampilkan metrik jadwal aktif, tugas belum selesai, tugas mendekati tenggat (&le; 48 jam / terlambat), daftar jadwal hari ini, serta daftar tenggat terdekat.
- **CRUD Jadwal Harian & Catatan:** Tambah, edit, ganti kategori langsung secara inline, dan hapus jadwal harian (otomatis menghapus tugas terkait dalam transaksi database).
- **CRUD Tugas & Quick-Toggle Status:** Tambah tugas per jadwal, tandai selesai/belum selesai dalam satu klik, atur skala prioritas (`Penting` / `Normal`), tenggat waktu, dan catatan tambahan.
- **Pencarian & Filter Multi-Kriteria:** Cari jadwal/tugas berdasarkan kata kunci, kategori, status tugas, dan prioritas (`GET /search` yang dapat di-bookmark).
- **Pengingat & Tenggat:** Menampilkan pengingat pribadi serta daftar tugas aktif yang paling mendesak.
- **Isolasi Data (Anti-IDOR):** Seluruh jadwal, tugas, pencarian, dan pengingat terikat pada `Auth::id()` dan dilindungi oleh Laravel Policy (`CatatanPolicy` & `TugasPolicy`).

### Panel Admin (`Role = 1`)
- **Analitik Sistem:** Ringkasan total akun siswa, jadwal harian, tugas, kategori, pengguna terbaru, serta grafik distribusi kategori (Chart.js).
- **Manajemen Pengguna:** Tambah, edit (termasuk ubah role & password opsional), dan hapus pengguna dengan proteksi agar admin tidak dapat menghapus atau menurunkan role akunnya sendiri.
- **Manajemen Kategori:** Tambah, edit, dan hapus kategori dengan validasi integritas (mencegah penghapusan kategori yang masih dipakai oleh jadwal harian).
- **Pemantauan Tugas Siswa:** Statistik siswa paling aktif, tugas yang paling sering dicatat, dan tabel daftar seluruh tugas siswa.

---

## Tech Stack

- **Backend:** PHP `^8.1`, Laravel `10.x`, Eloquent ORM, Laravel Policies & FormRequests
- **Database:** MySQL (development/production) & SQLite in-memory (automated testing)
- **Frontend:** Blade Components, Vanilla CSS Design System (`public/css/studybuddy.css`), Vanilla JS (`public/js/studybuddy.js`), Chart.js 4 (panel admin), Google Fonts (`Plus Jakarta Sans` & `JetBrains Mono`)
- **Testing:** PHPUnit 10 (`php artisan test`)

---

## Instalasi & Setup Localhost

### Prasyarat
- PHP >= 8.1 (ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- Composer
- MySQL / MariaDB

### Langkah Instalasi

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone <repository-url>
   cd Studybuddy
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin file environment dan generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi koneksi database di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=studybuddy
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan database `studybuddy` (atau nama yang Anda pilih) sudah dibuat di MySQL.

5. **Jalankan migrasi dan seeder (data demo lokal):**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

### Akun Demo Lokal (Hasil Seeder)
> Seeder data demo otomatis dinonaktifkan ketika `APP_ENV=production`.

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password123` |
| **Siswa** | `ghandi@gmail.com` | `password123` |
| **Siswa** | `andi@gmail.com` | `password123` |

---

## Pengujian Otomatis

Seluruh feature test (autentikasi, otorisasi admin, anti-IDOR, CRUD jadwal/tugas/user/kategori, pencarian, dan task reminder) berjalan di atas SQLite `:memory:` tanpa menyentuh database lokal Anda:

```bash
php artisan test
```

---

## Panduan Deploy Production

1. **Siapkan environment production (`.env`):**
   ```env
   APP_NAME=StudyBuddy
   APP_ENV=production
   APP_DEBUG=false
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id
   APP_URL=https://domain-anda.com
   TRUSTED_PROXIES=*

   SESSION_SECURE_COOKIE=true
   ```
   Gunakan kredensial database dedicated (bukan `root` tanpa password) dan konfigurasi SMTP produksi untuk fitur email reminder.

2. **Install dependensi produksi & optimasi autoloader:**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. **Jalankan migrasi & storage link:**
   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```

4. **Aktifkan cache produksi Laravel:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Arahkan web server (Nginx/Apache) ke direktori `public/`** dan pastikan permission direktori `storage/` dan `bootstrap/cache/` dapat ditulis oleh user web server.

6. *(Opsional)* **Aktifkan Laravel Scheduler via Cron** untuk pengiriman pengingat tugas otomatis (`send:task-reminder`):
   ```cron
   * * * * * cd /path/to/studybuddy && php artisan schedule:run >> /dev/null 2>&1
   ```
