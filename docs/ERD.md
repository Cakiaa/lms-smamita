# ERD — Database Design

Diagram berikut menggunakan sintaks **Mermaid** (render di GitHub / VS Code / mermaid.live).

## Inti: RBAC, User, Kursus, Pembelajaran

```mermaid
erDiagram
    users ||--o{ role_user : has
    roles ||--o{ role_user : has
    roles ||--o{ permission_role : has
    permissions ||--o{ permission_role : has
    users ||--o{ permission_user : "direct perms"
    permissions ||--o{ permission_user : ""

    users ||--o{ enrollments : enrolls
    courses ||--o{ enrollments : has
    categories ||--o{ courses : groups
    users ||--o{ courses : "instructor_id"
    courses ||--o{ course_tag : ""
    tags ||--o{ course_tag : ""

    courses ||--o{ modules : has
    modules ||--o{ chapters : has
    chapters ||--o{ materials : has
    users ||--o{ material_progress : tracks
    materials ||--o{ material_progress : ""

    users {
        bigint id PK
        string name
        string email UK
        string password
        string avatar
        boolean is_active
        boolean is_online
        text two_factor_secret
        timestamp deleted_at
    }
    roles { bigint id PK  string name UK  string display_name  boolean is_system }
    permissions { bigint id PK  string name UK  string group }
    courses { bigint id PK  string title  string slug UK  enum level  decimal price  enum status }
    enrollments { bigint id PK  bigint user_id FK  bigint course_id FK  tinyint progress  enum status }
```

## Kuis / CBT / Ujian

```mermaid
erDiagram
    question_banks ||--o{ questions : contains
    questions ||--o{ question_options : has
    quizzes ||--o{ quiz_question : has
    questions ||--o{ quiz_question : ""
    quizzes ||--o{ quiz_attempts : has
    users ||--o{ quiz_attempts : takes
    quiz_attempts ||--o{ attempt_answers : has
    quizzes ||--o{ exams : "paket soal"
    exams ||--o{ exam_proctor : "pengawas"
    exams ||--o{ exam_sessions : has
    exam_sessions ||--o{ exam_logs : "proctoring"
```

## Tugas, Sertifikat, Absensi

```mermaid
erDiagram
    assignments ||--o{ assignment_submissions : receives
    users ||--o{ assignment_submissions : submits
    users ||--o{ certificates : earns
    courses ||--o{ certificates : ""
    certificate_templates ||--o{ certificates : uses
    attendance_sessions ||--o{ attendances : records
    users ||--o{ attendances : "checks in"
```

## Forum, Chat, Gamifikasi, Pembayaran, Log

```mermaid
erDiagram
    forum_threads ||--o{ forum_replies : has
    forum_replies ||--o{ forum_likes : ""
    chat_rooms ||--o{ chat_room_user : members
    chat_rooms ||--o{ chat_messages : has
    users ||--o{ user_badges : earns
    badges ||--o{ user_badges : ""
    users ||--o{ point_logs : ""
    invoices ||--o{ payments : "paid by"
    users ||--o{ invoices : ""
    users ||--o{ activity_logs : ""
    users ||--o{ login_histories : ""
```

## Daftar tabel (45)

**RBAC/Auth:** users, roles, permissions, permission_role, role_user, permission_user, password_reset_tokens, sessions, personal_access_tokens
**Sistem:** cache, cache_locks, jobs, job_batches, failed_jobs, activity_logs, login_histories, notifications
**Akademik:** categories, tags, courses, course_tag, modules, chapters, materials, classrooms, classroom_student, guardian_student, schedules
**Belajar:** enrollments, material_progress
**Asesmen:** question_banks, questions, question_options, quizzes, quiz_question, quiz_attempts, attempt_answers, exams, exam_proctor, exam_sessions, exam_logs, assignments, assignment_submissions
**Sertifikat/Absensi:** certificate_templates, certificates, attendance_sessions, attendances
**Sosial:** forum_threads, forum_replies, forum_likes, chat_rooms, chat_room_user, chat_messages
**Gamifikasi:** badges, user_badges, point_logs, achievements, achievement_user
**Pembayaran:** invoices, payments
