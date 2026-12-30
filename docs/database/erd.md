# Database Design: Entity Relationship Diagram

Ruang Kelas: Sistem E-Learning Adaptif ala Google Classroom dengan Tracking Progress Belajar Siswa (Laravel).

> Versi final. Dibanding rancangan awal (14 tabel), ditambah tabel `classrooms`, `assignments`, dan `submissions`.
> `enrollments` dan `discussions` kini terhubung ke kelas (`classroom_id`), bukan langsung ke kursus.

Gambar: [`erd.png`](./erd.png) (ekspor ulang dari diagram di bawah)

## 1. Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o| PROFILES : "has one"
    USERS ||--o{ COURSES : "creates"
    CATEGORIES ||--o{ COURSES : "groups"
    COURSES ||--o{ MODULES : "contains"
    COURSES ||--o{ CLASSROOMS : "used by"
    USERS ||--o{ CLASSROOMS : "teaches"
    USERS ||--o{ ENROLLMENTS : "joins"
    CLASSROOMS ||--o{ ENROLLMENTS : "has students"
    ENROLLMENTS ||--o| CERTIFICATES : "issues"
    USERS ||--o{ MODULE_USER : "completes"
    MODULES ||--o{ MODULE_USER : "completed by"
    MODULES ||--o{ QUIZZES : "has"
    MODULES |o--o{ QUIZZES : "remedial for"
    QUIZZES ||--o{ QUESTIONS : "has"
    USERS ||--o{ QUIZ_ATTEMPTS : "takes"
    QUIZZES ||--o{ QUIZ_ATTEMPTS : "attempted in"
    CLASSROOMS ||--o{ ASSIGNMENTS : "has"
    ASSIGNMENTS ||--o{ SUBMISSIONS : "receives"
    USERS ||--o{ SUBMISSIONS : "submits"
    CLASSROOMS ||--o{ DISCUSSIONS : "has stream"
    USERS ||--o{ DISCUSSIONS : "posts"
    DISCUSSIONS |o--o{ DISCUSSIONS : "replies to"
    USERS ||--o{ BADGE_USER : "earns"
    BADGES ||--o{ BADGE_USER : "awarded via"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "student / instructor / admin"
    }
    PROFILES {
        bigint id PK
        bigint user_id FK "unique"
        text bio
        string avatar
        int total_points
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
    }
    COURSES {
        bigint id PK
        bigint instructor_id FK "users.id"
        bigint category_id FK
        string title
        text description
        boolean is_published
    }
    MODULES {
        bigint id PK
        bigint course_id FK
        string title
        string content_type "text / video / pdf"
        longtext content
        string content_url
        int sort_order
    }
    CLASSROOMS {
        bigint id PK
        bigint course_id FK
        bigint teacher_id FK "users.id"
        string name
        text description
        string code UK
        boolean is_active
    }
    ENROLLMENTS {
        bigint id PK
        bigint user_id FK
        bigint classroom_id FK
        tinyint progress_percent
        string status "active / completed"
        timestamp enrolled_at
        timestamp completed_at "nullable"
    }
    MODULE_USER {
        bigint user_id FK
        bigint module_id FK
        timestamp completed_at
    }
    QUIZZES {
        bigint id PK
        bigint module_id FK
        bigint remedial_module_id FK "nullable"
        string title
        int passing_score
    }
    QUESTIONS {
        bigint id PK
        bigint quiz_id FK
        text question_text
        json options
        string correct_answer
        int weight
    }
    QUIZ_ATTEMPTS {
        bigint id PK
        bigint user_id FK
        bigint quiz_id FK
        int score
        boolean is_passed
        timestamp taken_at
    }
    ASSIGNMENTS {
        bigint id PK
        bigint classroom_id FK
        string title
        text instructions
        timestamp due_at "nullable"
        int max_points
    }
    SUBMISSIONS {
        bigint id PK
        bigint assignment_id FK
        bigint user_id FK
        text text_answer
        string link_url
        string file_path
        string file_name
        string status "submitted / late / graded / returned"
        timestamp submitted_at
        int score "nullable"
        text feedback
        timestamp graded_at
    }
    DISCUSSIONS {
        bigint id PK
        bigint classroom_id FK
        bigint user_id FK
        bigint parent_id FK "nullable"
        text body
        boolean is_announcement
    }
    CERTIFICATES {
        bigint id PK
        bigint enrollment_id FK "unique"
        string certificate_code UK
        timestamp issued_at
    }
    BADGES {
        bigint id PK
        string name
        text description
        int points_required
    }
    BADGE_USER {
        bigint user_id FK
        bigint badge_id FK
        timestamp earned_at
    }
```

## 2. Ringkasan Relasi

| Jenis | Relasi | Eloquent |
| --- | --- | --- |
| One-to-One | `User` ↔ `Profile` | `hasOne` / `belongsTo` |
| One-to-One | `Enrollment` ↔ `Certificate` | `hasOne` / `belongsTo` |
| One-to-Many | `User` (pengajar) → `Course`, `Classroom` | `hasMany` / `belongsTo` |
| One-to-Many | `Category` → `Course` | `hasMany` / `belongsTo` |
| One-to-Many | `Course` → `Module`, `Classroom` | `hasMany` / `belongsTo` |
| One-to-Many | `Classroom` → `Assignment`, `Discussion` | `hasMany` / `belongsTo` |
| One-to-Many | `Assignment` → `Submission` | `hasMany` / `belongsTo` |
| One-to-Many | `Module` → `Quiz`; `Quiz` → `Question` | `hasMany` / `belongsTo` |
| One-to-Many | `User` / `Quiz` → `QuizAttempt` | `hasMany` / `belongsTo` |
| Self-referencing | `Discussion` → `Discussion` (balasan lewat `parent_id`) | `hasMany` / `belongsTo` |
| Has-Many-Through | `User` (pengajar) → `Module` melalui `Course` | `hasManyThrough` |
| Many-to-Many + pivot data | `User` ↔ `Classroom` (pivot `enrollments`: `progress_percent`, `status`) | `belongsToMany` + `withPivot` |
| Many-to-Many + pivot data | `User` ↔ `Module` (pivot `module_user`: `completed_at`) | `belongsToMany` + `withPivot` |
| Many-to-Many + pivot data | `User` ↔ `Badge` (pivot `badge_user`: `earned_at`) | `belongsToMany` + `withPivot` |

## 3. Catatan Desain

- **Peran:** `student`, `instructor`, dan `admin`. Admin mengelola pengguna dan laporan; pengajar mengelola kursus, kelas, dan penilaian.
- **Kursus vs kelas:** kursus berisi materi (modul dan kuis) yang bisa dipakai banyak kelas; kelas punya kode gabung, anggota, tugas, dan pengumuman, seperti Google Classroom.
- **Pembelajaran adaptif (rule-based):** jika `quiz_attempts.score` < `quizzes.passing_score`, siswa diarahkan ke `quizzes.remedial_module_id` (atau ke modul kuis itu jika remedial belum diatur).
- **Progress belajar:** `module_user` mencatat modul yang selesai; `enrollments.progress_percent` dihitung dari modul selesai dibanding total modul kursus.
- **Tugas:** jawaban siswa dapat berupa teks, link, dan/atau berkas (`submissions`). Status: `submitted`, `late` (lewat tenggat), `graded`, atau `returned` (revisi).
- **Gamifikasi:** `profiles.total_points` bertambah dari tugas yang dinilai (1 poin per 10 nilai), lulus kuis (20 poin), dan menyelesaikan kursus (50 poin). `badges.points_required` menentukan badge otomatis lewat `badge_user`.
- **Sertifikat:** dibuat otomatis saat `enrollments.progress_percent` mencapai 100; dapat dicetak dan diverifikasi publik lewat `certificate_code`.
- **Unique constraint:** `users.email`, `profiles.user_id`, `categories.slug`, `classrooms.code`, `certificates.enrollment_id`, `certificates.certificate_code`, (`enrollments.user_id`, `enrollments.classroom_id`), dan (`submissions.assignment_id`, `submissions.user_id`).
- **Opsi jawaban soal** disimpan sebagai kolom JSON `questions.options`.
