# Roadmap & Status Implementasi

Legenda: ✅ matang · 🟡 sebagian (skema+model+controller dasar/placeholder) · ⬜ skema saja

| Modul | Status | Catatan |
|-------|:--:|---------|
| Autentikasi (login/register/forgot/reset) | ✅ | Breeze-style, Bootstrap 5. Login history dicatat. |
| RBAC dinamis (6 role + permission) | ✅ | UI atur permission per role; Gate otomatis; middleware `role`/`permission`. |
| Manajemen User | ✅ | CRUD, multi-role, foto, import/export Excel, export PDF, reset pw, soft delete+restore, aktivitas. |
| Dashboard Super Admin/Guru/Siswa | ✅ | Chart.js, dark/light, responsif, monitoring online. |
| Kursus (CRUD, kategori, tag, level, SEO) | ✅ | Lengkap. |
| Struktur Kursus→Modul→Bab→Materi | ✅ | Skema+tampilan. 🟡 builder drag-drop modul/materi via form belum (CRUD nested dasar). |
| Pembelajaran + progress + resume video | ✅ | Tracking durasi & resume; rekalkulasi progress kursus. |
| Video learning (YouTube/upload) | 🟡 | Player + resume ada. Vimeo/streaming internal/watermark = field tersedia, encoder belum. |
| Kuis / CBT (7 tipe soal) | ✅ | Timer, autosave, auto-submit, anti-refresh, deteksi tab, blok copy-paste, auto-grade objektif. |
| Ujian Online (proktoring) | 🟡 | Skema token/kamera/screenshot/log lengkap; UI proktoring & capture kamera belum. |
| Tugas / Assignment | 🟡 | Skema rubrik/feedback/revisi lengkap; UI submit/nilai belum. |
| Sertifikat (QR, nomor unik, PDF) | ✅ | Generate, template, verifikasi publik, unduh PDF + QR. |
| Laporan (nilai/kehadiran/pendapatan) | ✅ | Tabel + export PDF/Excel. |
| Absensi (QR/GPS/selfie) | 🟡 | Skema lengkap (lat/long/radius/selfie); UI scan & validasi GPS belum. |
| Forum Diskusi | 🟡 | Skema thread/reply/like/mention/moderasi; UI belum. |
| Chat (private/group/file) | 🟡 | Skema room/message; realtime (broadcast) & UI belum. |
| Gamifikasi (point/badge/leaderboard) | 🟡 | Skema + total poin di model User; UI leaderboard belum. |
| Pembayaran (Midtrans/Xendit) | 🟡 | Skema invoice/payment + config services; integrasi callback gateway belum. |
| Notifikasi Email + In-App | ✅ | `GeneralNotification` (mail+database) via Queue; halaman in-app. WhatsApp/Push = config disiapkan. |
| Queue | ✅ | `SendNotificationJob`, koneksi database/redis. |
| REST API (Sanctum) | ✅ | `/api/v1` auth, courses, users, dashboard. |
| Keamanan (CSRF/XSS/SQLi) | ✅ | Bawaan framework + audit log + login history. |
| 2FA | 🟡 | Kolom `two_factor_*` tersedia; alur enroll/verify belum (gunakan Laravel Fortify bila perlu). |
| Docker | ✅ | php-fpm + nginx + mysql + redis + worker. |
| ERD / Migration / Seeder / Factory | ✅ | 16 migration (45 tabel), seeder RBAC + demo, factory user/course. |

## Saran langkah berikutnya

1. Lengkapi UI builder materi (drag-drop) untuk modul/bab/materi.
2. Implementasi proktoring kamera (getUserMedia → upload snapshot ke `exam_logs`).
3. Integrasi pembayaran: webhook Midtrans/Xendit → update `payments`/`invoices`.
4. Broadcast realtime (Laravel Reverb/Pusher) untuk chat & notifikasi.
5. Aktifkan 2FA via Laravel Fortify.
