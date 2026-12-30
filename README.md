<div align="center">

<img src="docs/media/logo.svg" alt="StudyBuddy Logo" width="116" height="116" />

<h1>StudyBuddy</h1>

<p><strong>Ruang kerja akademik terpadu untuk mengelola jadwal harian, prioritas tugas, pengingat tenggat, dan analitik pembelajaran berbasis Laravel 10.</strong></p>

<p>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+" />
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 10.x" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/UI-Blade%20%2B%20Vanilla%20CSS%2FJS-0f766e?style=flat-square" alt="Blade + Vanilla CSS/JS" />
  <img src="https://img.shields.io/badge/PHPUnit%2010-17%20passed%20%7C%20106%20assertions-15803d?style=flat-square&logo=php&logoColor=white" alt="PHPUnit 10: 17 passed" />
  <a href="LICENSE"><img src="https://img.shields.io/badge/License-MIT-0f766e?style=flat-square" alt="License: MIT" /></a>
</p>

<p>
  <a href="#visual-walkthrough">Visual Walkthrough</a> ·
  <a href="#ringkasan--arsitektur">Ringkasan</a> ·
  <a href="#panduan-fitur">Panduan Fitur</a> ·
  <a href="#instalasi--setup-localhost">Instalasi Localhost</a> ·
  <a href="#konfigurasi-env">Konfigurasi</a> ·
  <a href="#struktur-proyek">Struktur Proyek</a> ·
  <a href="#pengujian-otomatis">Pengujian</a> ·
  <a href="#panduan-deploy-production">Deploy Production</a> ·
  <a href="#troubleshooting-faq">Troubleshooting</a>
</p>

</div>

---

## Visual Walkthrough

<sub>Direkam langsung dari localhost (<code>1280×800</code>) dan dikonversi menjadi animated WebP (<code>960×600</code>, looping mulus) dengan data demo hasil seeder.</sub>

<table width="100%">
  <tr>
    <td width="33%" align="center" valign="top">
      <strong>1. Dashboard Siswa &amp; Quick-Toggle Tugas</strong><br /><br />
      <img src="docs/media/demo-student-dashboard.webp" alt="Demo Dashboard Siswa dan Quick-Toggle Status Tugas StudyBuddy" width="100%" /><br />
      <sub>Login siswa, ringkasan KPI harian, jadwal hari ini, tenggat terdekat, dan quick-toggle status tugas dalam satu klik.</sub>
    </td>
    <td width="33%" align="center" valign="top">
      <strong>2. Jadwal Harian &amp; Pencarian Multi-Kriteria</strong><br /><br />
      <img src="docs/media/demo-schedule-search.webp" alt="Demo Jadwal Harian dan Filter Pencarian Multi-Kriteria StudyBuddy" width="100%" /><br />
      <sub>Ubah kategori inline dengan toast umpan balik, tambah jadwal via modal, lalu saring data berdasarkan kata kunci, kategori, status, dan prioritas.</sub>
    </td>
    <td width="33%" align="center" valign="top">
      <strong>3. Panel Admin Pemantau &amp; Analitik Chart.js</strong><br /><br />
      <img src="docs/media/demo-admin-panel.webp" alt="Demo Panel Admin dan Grafik Analitik Chart.js StudyBuddy" width="100%" /><br />
      <sub>Login admin, metrik sistem, grafik distribusi kategori (Chart.js), manajemen pengguna/kategori, dan pemantauan tugas siswa.</sub>
    </td>
  </tr>
</table>

---

## Ringkasan & Arsitektur

**StudyBuddy** membantu siswa maupun mahasiswa menyatukan catatan jadwal harian, daftar tugas berprioritas, dan pengingat tenggat dalam satu antarmuka yang tenang dan bebas distraksi. Aplikasi dibangun menggunakan arsitektur MVC **Laravel 10** dengan **design system Vanilla CSS/JS ringan** (`public/css/studybuddy.css` & `public/js/studybuddy.js`) — tanpa ketergantungan build step frontend yang berat, isolasi data ketat per pengguna, serta siap dijalankan baik di localhost maupun server VPS/hosting produksi.

### Sekilas Modul (At a Glance)

| Modul | Peran Pengguna | Fitur Inti | Mekanisme / Komponen Utama |
| :--- | :--- | :--- | :--- |
| **Ruang Belajar Siswa** | Siswa (`Role = 0`) & Admin | Dashboard KPI, CRUD jadwal harian, ubah kategori inline, CRUD tugas & quick-toggle | `HomeController`, `CatatanController`, `TugasController`, `CatatanPolicy`, `TugasPolicy` |
| **Pencarian & Pengingat** | Siswa & Admin | Filter multi-kriteria bookmarkable (`GET /search`), pengingat pribadi & daftar tenggat aktif | `SearchController`, `NotifikasiController`, model `Pengingat` & `Tugas` |
| **Panel Admin** | Admin (`Role = 1`) | Analitik sistem + grafik Chart.js, CRUD pengguna & kategori, pemantauan tugas siswa | `AdminMiddleware`, `AdminAnalitiksController`, `AdminUsersController`, `AdminKategoriController`, `AdminTugasController` |
| **Task Reminder Scheduler** | Otomatis (CLI / Cron) | Mengirim email pengingat untuk tugas belum selesai yang jatuh tempo &le; 5 menit | `App\Console\Commands\SendTaskReminder` (`send:task-reminder`) terjadwal `everyMinute()` |

### Sorotan Utama (Highlights)

- **Antarmuka Fokus & Responsif:** Design system kustom *Calm Academic Teal* dengan tipografi `Plus Jakarta Sans` & `JetBrains Mono`, sidebar desktop yang dapat diciutkan (*collapsible*), drawer mobile, dan navigasi bawah pada layar kecil.
- **Quick-Toggle & Edit Inline:** Tandai tugas selesai/belum selesai dalam satu klik dan ganti kategori jadwal langsung dari kartu jadwal tanpa berpindah halaman.
- **Filter Multi-Kriteria Bookmarkable:** `GET /search` mendukung kombinasi kata kunci (`q`), `kategoriFilter`, `statusFilter`, dan `prioritasFilter` sehingga hasil pencarian dapat dibagikan atau disimpan sebagai bookmark.
- **Analitik Visual Admin:** Distribusi pemakaian kategori divisualisasikan secara dinamis menggunakan Chart.js 4 di halaman `/admin` dan `/managekategori`.
- **Isolasi Data Anti-IDOR:** Setiap jadwal, tugas, pencarian, dan pengingat dibatasi pada akun pemilik (`Auth::id()`) dan diverifikasi menggunakan Laravel Policy sebelum aksi baca/ubah/hapus.

---

## Panduan Fitur

<details>
<summary><strong>Ruang Belajar Siswa</strong> (Autentikasi, Dashboard, Jadwal, Tugas, Pencarian, Pengingat)</summary>

<br />

- **Autentikasi & Registrasi Aman** (`/` · `/register/view`): Login berbasis sesi dengan *rate limiting* (`throttle:10,1`), validasi `LoginRequest` / `RegisterRequest`, regenerasi sesi saat login, serta logout aman via `POST /logout` dengan proteksi CSRF.
- **Dashboard & Ringkasan Harian** (`/home`): Menampilkan 4 KPI utama (*Total Jadwal*, *Tugas Aktif*, *Mendekati Tenggat* &le; 48 jam atau terlambat, dan *Tugas Selesai*), panel **Jadwal Hari Ini**, panel **Tenggat Terdekat** dengan quick-toggle, dan chip filter kategori cepat.
- **Jadwal Harian & Catatan** (`/storeCatatan`, `/updateCatatan/{id}`, `/catatan/{id}/update-kategori`, `/deleteCatatan/{id}`): Tambah/edit jadwal melalui modal, ubah kategori langsung secara inline (AJAX + notifikasi toast), serta hapus jadwal beserta seluruh tugas terkait di dalam transaksi database (`DB::transaction`).
- **Tugas & Prioritas** (`/storeTugas`, `/tugas/{id}`, `/deleteTugas/{id}`): Kelola deskripsi tugas, catatan tambahan, tenggat waktu, status (`Belum Selesai` / `Selesai`), serta skala prioritas (`Penting` / `Normal`).
- **Pencarian Multi-Kriteria** (`GET /search`, `POST /search`): Menyaring jadwal dan tugas berdasarkan kata kunci judul/deskripsi/catatan, kategori, status penyelesaian, dan skala prioritas secara kombinasi.
- **Pengingat & Tenggat** (`/notifikasi`): Menampilkan daftar pengingat pribadi yang terurut berdasarkan waktu beserta hingga 10 tugas aktif dengan tenggat paling mendesak.

</details>

<details>
<summary><strong>Panel Admin</strong> (<code>Role = 1</code> — Analitik, Pengguna, Kategori, Tugas Siswa)</summary>

<br />

- **Analitik Sistem** (`/admin`): Menampilkan jumlah akun siswa (`Role = 0`), total jadwal harian, total tugas, kategori aktif, 5 pengguna terbaru, dan grafik batang horizontal distribusi penggunaan kategori berbasis **Chart.js 4**.
- **Manajemen Pengguna** (`/manageusers`): Tambah, edit (termasuk ubah role dan reset password opsional), serta hapus akun melalui modal AJAX. Dilengkapi proteksi agar admin tidak dapat menghapus atau menurunkan `Role` akunnya sendiri.
- **Manajemen Kategori** (`/managekategori`): Tambah, edit, dan hapus kategori catatan dengan statistik frekuensi pemakaian (grafik Chart.js). Penghapusan kategori otomatis ditolak (`422`) apabila masih digunakan oleh jadwal harian.
- **Pemantauan Tugas Siswa** (`/managetugas`): Menampilkan peringkat 3 siswa paling aktif, daftar tugas yang paling sering dicatat, dan tabel seluruh tugas siswa beserta jadwal, tenggat waktu, dan prioritas.

</details>

<details>
<summary><strong>Pengingat Otomatis</strong> (<code>send:task-reminder</code> &amp; Laravel Scheduler)</summary>

<br />

- Perintah Artisan `php artisan send:task-reminder` memindai seluruh tugas berstatus belum selesai (`STATUS = 0`) yang memiliki `reminded_at IS NULL` dan `TENGGAT_WAKTU` berada dalam rentang **0–5 menit ke depan**.
- Mengirim email pengingat via `Mail::raw` ke alamat email pemilik tugas lalu menandai kolom `reminded_at` agar tidak terkirim ganda (*idempotent*).
- Terjadwal otomatis setiap menit (`everyMinute()`) di `app/Console/Kernel.php` — cukup aktifkan satu entri Cron `schedule:run` di server produksi.
- Kegagalan pengiriman dicatat ke log aplikasi (`Log::error`) tanpa menghentikan pemrosesan tugas lainnya.

</details>

---

## Tech Stack

| Layer | Teknologi |
| :--- | :--- |
| **Backend** | PHP `^8.1`, Laravel `10.x`, Eloquent ORM, Laravel Policies & FormRequests, Artisan Scheduler |
| **Database** | MySQL / MariaDB (lokal & produksi), SQLite `:memory:` (pengujian otomatis) |
| **Frontend & UI** | Blade Components, Vanilla CSS Design System (`public/css/studybuddy.css`), Vanilla JS (`public/js/studybuddy.js`), Google Fonts (`Plus Jakarta Sans` & `JetBrains Mono`) |
| **Visualisasi Data** | Chart.js `4.4.1` (distribusi penggunaan kategori pada Panel Admin) |
| **Testing** | PHPUnit `10.x` (`php artisan test`), Laravel Pint (opsional dev) |

---

## Instalasi & Setup Localhost

### Prasyarat

- **PHP >= 8.1** dengan ekstensi: `pdo_mysql`, `pdo_sqlite` (untuk test), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- **Composer** (v2.x)
- **MySQL** atau **MariaDB**

### Langkah Instalasi

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/andiakhsanul/Studybuddy.git
   cd Studybuddy
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment dan generate `APP_KEY`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan koneksi database di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=studybuddy
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Pastikan database `studybuddy` (atau nama yang Anda tentukan) sudah dibuat di MySQL/MariaDB.

5. **Jalankan migrasi dan seeder data demo:**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui `http://127.0.0.1:8000`.

### Akun Demo Lokal

> Data demo hanya diisi pada lingkungan non-produksi. `MahasiswaSeeder` otomatis dilewati saat `APP_ENV=production` kecuali `ALLOW_DEMO_SEED=true` ditetapkan secara eksplisit.

| Role | Nama | Email | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | Admin StudyBuddy | `admin@gmail.com` | `password123` |
| **Siswa** | Muhamad Ghandi | `ghandi@gmail.com` | `password123` |
| **Siswa** | Andi Akhsanul | `andi@gmail.com` | `password123` |

*(Seeder juga menambahkan 3 akun siswa tambahan: `siti@gmail.com`, `budi@gmail.com`, dan `rina@gmail.com` dengan password default yang sama.)*

---

## Konfigurasi (.env)

Variabel inti yang paling sering disesuaikan saat setup lokal:

```env
APP_NAME=StudyBuddy
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=studybuddy
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@studybuddy.local"

DEMO_DEFAULT_PASSWORD=password123
```

<details>
<summary><strong>Lihat seluruh variabel konfigurasi <code>.env</code></strong> (sesuai <code>.env.example</code>)</summary>

<br />

| Variabel | Default | Fungsi |
| :--- | :--- | :--- |
| `APP_NAME` | `StudyBuddy` | Nama aplikasi dan pengirim default email |
| `APP_ENV` | `local` | Lingkungan runtime (`local`, `testing`, `production`) |
| `APP_KEY` | *(kosong)* | Kunci enkripsi aplikasi (diisi lewat `php artisan key:generate`) |
| `APP_DEBUG` | `true` | Menampilkan detail error; wajib `false` di produksi |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu perhitungan tenggat & scheduler |
| `APP_LOCALE` | `id` | Bahasa default aplikasi & format tanggal Carbon |
| `APP_URL` | `http://localhost:8000` | Base URL aplikasi |
| `TRUSTED_PROXIES` | *(kosong)* | Daftar IP proxy tepercaya (set `*` di belakang Nginx/Cloudflare/PaaS) |
| `LOG_CHANNEL` | `stack` | Channel pencatatan log Laravel |
| `LOG_DEPRECATIONS_CHANNEL` | `null` | Channel log peringatan deprecations |
| `LOG_LEVEL` | `debug` | Level log minimum (`debug`, `info`, `error`, dll.) |
| `DB_CONNECTION` | `mysql` | Driver database (`mysql`, `sqlite`, dll.) |
| `DB_HOST` | `127.0.0.1` | Host server database |
| `DB_PORT` | `3306` | Port koneksi database |
| `DB_DATABASE` | `studybuddy` | Nama database |
| `DB_USERNAME` | `root` | Username database |
| `DB_PASSWORD` | *(kosong)* | Password database |
| `BROADCAST_DRIVER` | `log` | Driver event broadcasting |
| `CACHE_DRIVER` | `file` | Backend cache aplikasi |
| `FILESYSTEM_DISK` | `local` | Disk penyimpanan file default |
| `QUEUE_CONNECTION` | `sync` | Driver antrean pekerjaan |
| `SESSION_DRIVER` | `file` | Backend penyimpanan sesi pengguna |
| `SESSION_LIFETIME` | `120` | Durasi sesi aktif (menit) |
| `SESSION_SECURE_COOKIE` | `false` | Wajib `true` saat berjalan di atas HTTPS produksi |
| `MEMCACHED_HOST` | `127.0.0.1` | Host Memcached (opsional) |
| `REDIS_HOST` | `127.0.0.1` | Host Redis (opsional) |
| `REDIS_PASSWORD` | `null` | Password Redis (opsional) |
| `REDIS_PORT` | `6379` | Port Redis (opsional) |
| `MAIL_MAILER` | `smtp` | Driver pengiriman email reminder |
| `MAIL_HOST` | `127.0.0.1` | Host server SMTP |
| `MAIL_PORT` | `1025` | Port server SMTP |
| `MAIL_USERNAME` | `null` | Username autentikasi SMTP |
| `MAIL_PASSWORD` | `null` | Password autentikasi SMTP |
| `MAIL_ENCRYPTION` | `null` | Enkripsi SMTP (`tls` / `ssl`) |
| `MAIL_FROM_ADDRESS` | `noreply@studybuddy.local` | Alamat email pengirim |
| `MAIL_FROM_NAME` | `${APP_NAME}` | Nama pengirim email |
| `DEMO_DEFAULT_PASSWORD` | `password123` | Password default akun demo lokal (nonaktif otomatis di produksi) |

</details>

---

## Struktur Proyek

```text
Studybuddy/
├── app/
│   ├── Console/
│   │   ├── Commands/SendTaskReminder.php   # Command pengingat tugas otomatis (send:task-reminder)
│   │   └── Kernel.php                      # Penjadwalan everyMinute()
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Web/HomeController.php      # Dashboard KPI & daftar jadwal siswa
│   │   │   ├── Admin*Controller.php        # Analitik, Pengguna, Kategori, Tugas Siswa
│   │   │   ├── CatatanController.php       # CRUD jadwal & update kategori inline
│   │   │   ├── TugasController.php         # CRUD & quick-toggle status tugas
│   │   │   ├── SearchController.php        # Filter multi-kriteria GET/POST /search
│   │   │   ├── NotifikasiController.php    # Pengingat pribadi & tenggat terdekat
│   │   │   ├── LoginController.php         # Login sesi & POST /logout
│   │   │   └── RegisterController.php      # Registrasi akun siswa
│   │   ├── Middleware/                     # AdminMiddleware, UsersMiddleware, TrustProxies, dll.
│   │   └── Requests/                       # 11 FormRequest validasi input & otorisasi
│   ├── Models/                             # Users, Catatan, Tugas, Kategori, Pengingat
│   └── Policies/                           # CatatanPolicy & TugasPolicy (Anti-IDOR)
├── database/
│   ├── migrations/                         # Skema tabel users, kategori, jadwalharian, tugas, pengingat
│   └── seeders/                            # Seeder demo lokal (terproteksi di production)
├── docs/
│   └── media/                              # Logo SVG & 3 animated WebP untuk README
├── public/
│   ├── css/studybuddy.css                  # Design system Calm Academic Teal
│   └── js/studybuddy.js                    # Interaksi UI vanilla JS (modal, toast, toggle, AJAX)
├── resources/views/
│   ├── components/                         # badge, catatan-card, empty-state, flash-alerts, icon, modal
│   ├── errors/                             # Halaman error 403, 404, 500
│   ├── layouts/                            # guest, app (siswa), admin
│   ├── pages/                              # Index (login/registrasi), users, admin
│   └── partials/                           # confirm-modal & user-modals
├── routes/web.php                          # Definisi seluruh route aplikasi
└── tests/
    ├── Feature/                            # Feature test alur utama, keamanan, admin, reminder
    └── Unit/                               # Unit test dasar
```

---

## Pengujian Otomatis

Seluruh suite pengujian (**17 test, 106 assertion**) berjalan lulus menggunakan **SQLite `:memory:`** sesuai konfigurasi `phpunit.xml`, sehingga tidak memodifikasi database MySQL lokal Anda:

```bash
php artisan test
```

| Modul Test | Cakupan |
| :--- | :--- |
| `tests/Feature/AuthAndSecurityTest.php` | Akses halaman tamu, blokir log viewer publik, alur registrasi/login/`POST /logout`, redirect role admin, password tidak di-flash ke session, proteksi mass-assignment `Role`, blokir tamu & siswa dari route terproteksi/admin (8 test) |
| `tests/Feature/AdminFlowTest.php` | Akses semua halaman admin, CRUD pengguna + guard hapus/turunkan role diri sendiri, CRUD kategori + guard hapus kategori yang sedang dipakai (3 test) |
| `tests/Feature/CatatanAndTugasFlowTest.php` | CRUD penuh jadwal & tugas milik sendiri, pencarian multi-kriteria (kata kunci, status, prioritas), serta isolasi data lintas akun / Anti-IDOR (3 test) |
| `tests/Feature/SendTaskReminderTest.php` | Pengiriman email pengingat satu kali untuk tugas jatuh tempo &le; 5 menit dan pengisian `reminded_at` (1 test) |
| `tests/Feature/ExampleTest.php` | Smoke test respons awal aplikasi (1 test) |
| `tests/Unit/ExampleTest.php` | Sanity check PHPUnit unit suite (1 test) |

---

## Panduan Deploy Production

1. **Siapkan file `.env` produksi:**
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
   Gunakan user database khusus (bukan `root` tanpa password) dan kredensial SMTP produksi untuk fitur email pengingat.

2. **Install dependensi produksi tanpa package dev:**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. **Jalankan migrasi dan tautkan storage:**
   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```

4. **Aktifkan cache konfigurasi, route, dan view:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. **Konfigurasi document root & permission:** arahkan virtual host Nginx/Apache ke direktori `public/`, serta pastikan `storage/` dan `bootstrap/cache/` dapat ditulis oleh user web server.

6. *(Opsional)* **Aktifkan Cron Laravel Scheduler** agar `send:task-reminder` berjalan otomatis setiap menit:
   ```cron
   * * * * * cd /path/to/studybuddy && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## Troubleshooting (FAQ)

| Masalah | Solusi |
| :--- | :--- |
| **`No application encryption key has been specified`** | Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`. |
| **Error `could not find driver` saat migrasi atau `php artisan test`** | Aktifkan ekstensi `pdo_mysql` (untuk database lokal) dan `pdo_sqlite` / `sqlite3` (untuk PHPUnit `:memory:`) pada file `php.ini`. |
| **Port `8000` sudah digunakan saat `php artisan serve`** | Jalankan di port lain: `php artisan serve --port=8080`, atau hentikan proses PHP lama yang masih memakai port `8000`. |
| **Perubahan `.env` tidak langsung terbaca** | Bersihkan cache konfigurasi dengan `php artisan config:clear` dan `php artisan cache:clear`. |
| **Error izin tulis di `storage/` atau `bootstrap/cache/`** | Berikan hak tulis pada kedua direktori tersebut (di Linux/VPS: `chown -R www-data:www-data storage bootstrap/cache && chmod -R 775 storage bootstrap/cache`). |
| **Akun demo tidak muncul setelah seeding di server** | Periksa `APP_ENV`; `MahasiswaSeeder` sengaja diblokir saat `APP_ENV=production` demi keamanan. |

---

## Keamanan & Integritas Data

- **Isolasi Data (Anti-IDOR):** Seluruh query siswa terikat pada `Auth::id()` dan setiap operasi baca/ubah/hapus dilindungi oleh `CatatanPolicy` dan `TugasPolicy`.
- **Proteksi CSRF & Sesi:** Semua endpoint mutasi termasuk `POST /logout` dilindungi token CSRF, diikuti invalidasi sesi serta regenerasi token; cookie `SESSION_SECURE_COOKIE` siap diaktifkan di HTTPS.
- **Rate Limiting & Validasi Ketat:** Route login dan registrasi dibatasi `throttle:10,1`, password tidak pernah di-flash ke session saat validasi gagal, dan seluruh input divalidasi melalui 11 class `FormRequest`.
- **Anti Privilege Escalation:** Kolom `Role` tidak dimasukkan ke `$fillable` model `Users` sehingga tidak dapat dimanipulasi via mass assignment; seluruh route `/admin*` dan `/manage*` dijaga ketat oleh `AdminMiddleware` (`Role === 1`).
- **Transaksi & Guard Data:** Penghapusan jadwal beserta tugas anaknya dibungkus dalam `DB::transaction`; admin diblokir dari menghapus atau menurunkan role akunnya sendiri; kategori yang masih terpakai tidak dapat dihapus.
- **Keamanan Produksi:** Seeder demo otomatis nonaktif ketika `APP_ENV=production`, dan akses publik ke log viewer ditutup (terverifikasi di `AuthAndSecurityTest`).

---

## Roadmap & Tim Pengembang

### Roadmap

- [x] Autentikasi sesi aman, rate limiting, CSRF `POST /logout`, dan isolasi data Anti-IDOR
- [x] Dashboard siswa dengan KPI harian, quick-toggle tugas, dan edit kategori inline
- [x] Pencarian & filter multi-kriteria bookmarkable (`GET /search`)
- [x] Panel Admin lengkap dengan analitik Chart.js, CRUD pengguna/kategori, dan pantauan tugas siswa
- [x] Scheduler pengingat email otomatis (`send:task-reminder`)
- [x] Suite pengujian otomatis PHPUnit 10 di SQLite `:memory:` (17 passed, 106 assertions)
- [ ] Ekspor jadwal & tenggat tugas ke format kalender `.ics` (Google Calendar / Apple Calendar)
- [ ] Dukungan toggle *dark mode* pada design system StudyBuddy
- [ ] Kustomisasi preferensi pengingat pengguna (mis. H-1 hari / H-1 jam / WhatsApp notification)

### Tim Pengembang

Proyek ini dikembangkan oleh kontributor pada repositori [andiakhsanul/Studybuddy](https://github.com/andiakhsanul/Studybuddy):

- **Muhamad Ghandi Nur Setiawan** (`ghandi`) — arsitektur, redesign UI/UX, keamanan, pengujian, dan dokumentasi
- **Andi Akhsanul** (`andiakhsanul`) — pengembangan fitur inti & repositori proyek

### Lisensi

Proyek ini dirilis di bawah lisensi **[MIT License](LICENSE)** — selaras dengan ekosistem Laravel (`"license": "MIT"` pada `composer.json`).
