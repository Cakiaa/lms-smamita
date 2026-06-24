# LMS SMAMITA Enterprise — Laravel 12

LMS Enterprise berbasis web: **Laravel 12 · Bootstrap 5 · MySQL · Sanctum REST API · Queue · Notifikasi (Email + In-App) · RBAC dinamis 6 role**.

> ⚠️ **Status & ekspektasi.** Spesifikasi penuh (CBT anti-cheat lengkap, streaming video berwatermark, payment gateway live, chat realtime, gamifikasi, absensi GPS/selfie, 2FA, analytics) adalah lingkup proyek tim berbulan-bulan. Repo ini adalah **fondasi enterprise yang bisa dijalankan** dengan **skema database lengkap untuk semua domain** dan **4 modul inti yang matang**. Modul lanjutan disediakan di level **skema + model + controller dasar + halaman placeholder**, siap dikembangkan. Lihat `docs/ROADMAP.md` untuk status tiap modul.

---

## ✅ Yang sudah matang (siap pakai)

- **RBAC dinamis** — 6 role (Super Admin, Admin Akademik, Guru, Siswa, Orang Tua, Pengawas Ujian) dengan permission yang dapat diatur per role lewat UI. Gate didaftarkan otomatis dari tabel `permissions`. Middleware `role:` dan `permission:`.
- **Manajemen User** — CRUD, multi-role, foto profil, **import/export Excel**, **export PDF**, reset password, **soft delete + restore**, riwayat aktivitas & login.
- **Kursus & Pembelajaran** — CRUD kursus (kategori, tag, level, thumbnail, banner, SEO, prasyarat, target), hierarki **Kursus → Modul → Bab → Materi** (video/PDF/PPT/audio/link/HTML), enrollment, **tracking progress + resume video**.
- **Kuis / CBT** — bank soal, 7 tipe soal, timer, **auto-save**, **auto-submit**, anti-refresh, **deteksi pindah tab**, blokir copy-paste, auto-grade soal objektif.
- **Sertifikat & Laporan** — generate otomatis, **nomor unik + QR verification** (halaman verifikasi publik), unduh **PDF**; laporan Nilai/Kehadiran/Pendapatan + export PDF/Excel.
- **3 Dashboard dinamis** (Super Admin / Guru / Siswa) dengan Chart.js, **dark/light mode**, responsif.
- **REST API** (Sanctum, prefix `/api/v1`) + **Queue** (job notifikasi) + **Notifikasi Email & In-App**.
- **Docker** (php-fpm + nginx + mysql + redis + worker queue).

## 🧱 Scaffold (skema+model+controller dasar, UI placeholder)

Ujian Online lanjutan (proktoring kamera/screenshot), Tugas, Forum, Chat, Gamifikasi, Absensi (QR/GPS/selfie), Pembayaran (Midtrans/Xendit). Tabel & relasi sudah ada — tinggal lengkapi logika.

---

## 🔑 Akun Demo (password: `password`)

| Role | Email |
|------|-------|
| Super Admin | superadmin@smam1ta.sch.id |
| Admin Akademik | admin@smam1ta.sch.id |
| Guru | guru@smam1ta.sch.id |
| Siswa | siswa@smam1ta.sch.id |
| Orang Tua | ortu@smam1ta.sch.id |
| Pengawas Ujian | pengawas@smam1ta.sch.id |

---

## 🚀 Instalasi (lokal)

```bash
composer install
cp .env.example .env
php artisan key:generate

# Buat database MySQL "lms_enterprise" lalu sesuaikan kredensial di .env
php artisan migrate --seed
php artisan storage:link

npm install && npm run build      # atau npm run dev
php artisan queue:work            # worker antrian (email/notifikasi)
php artisan serve
```

Buka http://localhost:8000.

## 🐳 Instalasi (Docker)

```bash
docker compose up -d --build
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
```

Aplikasi: http://localhost:8000 (lihat `docs/DEPLOYMENT.md`).

---

## 📚 Dokumentasi

- `docs/ERD.md` — diagram relasi database (Mermaid) + daftar tabel.
- `docs/API.md` — dokumentasi REST API.
- `docs/DEPLOYMENT.md` — panduan deploy (VPS & Docker).
- `docs/ROADMAP.md` — status implementasi tiap modul.

## 🔐 Keamanan

CSRF (bawaan Laravel), proteksi XSS (Blade escaping), proteksi SQL injection (Eloquent/Query Builder), **login history**, **audit log** (middleware `LogActivity`), kolom **2FA** pada tabel users (siap diaktifkan), session management. Lihat `docs/ROADMAP.md`.

## 🧪 Test

```bash
php artisan test
```

## 🗂️ Struktur singkat

```
app/
├─ Http/Controllers/{Admin,Auth,Api,...}
├─ Http/Middleware/{EnsureRole,EnsurePermission,LogActivity}
├─ Models/                 # 39 model + relasi
├─ Exports|Imports/        # Excel
├─ Notifications|Jobs/     # Email + In-App + Queue
database/migrations/       # 16 file, skema seluruh domain
database/seeders/          # RolePermissionSeeder + DatabaseSeeder
resources/views/           # Bootstrap 5 (layout, auth, 3 dashboard, modul inti)
routes/{web,api,console}.php
docker/ + Dockerfile + docker-compose.yml
docs/
```
