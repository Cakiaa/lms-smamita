# REST API Documentation

Base URL: `http://localhost:8000/api/v1`
Autentikasi: **Laravel Sanctum** (Bearer token). Sertakan header:

```
Accept: application/json
Authorization: Bearer <token>
```

## Auth

### POST `/login`
Body:
```json
{ "email": "siswa@smam1ta.sch.id", "password": "password", "device_name": "mobile" }
```
Response `200`:
```json
{
  "token": "1|xxxxxxxx...",
  "user": { "id": 4, "name": "Siswa Andi", "email": "...", "roles": [ { "name": "siswa", "display_name": "Siswa" } ] }
}
```

### GET `/me`  *(auth)*
Mengembalikan profil user beserta role.

### POST `/logout`  *(auth)*
Menghapus token aktif.

## Dashboard

### GET `/dashboard/stats`  *(auth)*
```json
{ "users": 62, "courses": 12, "certificates": 0, "online": 3 }
```

## Courses

### GET `/courses?search=&per_page=15`  *(auth)*
Daftar kursus published (paginated).

### GET `/courses/{id}`  *(auth)*
Detail kursus + modul → bab → materi.

### POST `/courses/{id}/enroll`  *(auth)*
Mendaftarkan user ke kursus. Response `201` berisi objek enrollment.

## Users  *(auth, izin `users.view`)*

### GET `/users?search=&per_page=15`
Daftar user + role (paginated).

### GET `/users/{id}`
Detail user.

---

## Contoh cURL

```bash
# Login
curl -X POST http://localhost:8000/api/v1/login \
  -H "Accept: application/json" \
  -d "email=siswa@smam1ta.sch.id&password=password&device_name=cli"

# Pakai token
curl http://localhost:8000/api/v1/courses \
  -H "Accept: application/json" \
  -H "Authorization: Bearer 1|XXXX"
```

## Kode status

| Kode | Arti |
|------|------|
| 200 | OK |
| 201 | Created (enroll) |
| 401 | Belum terautentikasi / token tidak valid |
| 403 | Tidak punya izin (RBAC) |
| 422 | Validasi gagal |

> Endpoint lanjutan (quiz attempt, submission, payment callback, dsb.) dapat ditambahkan mengikuti pola di `routes/api.php` dan `app/Http/Controllers/Api`.
