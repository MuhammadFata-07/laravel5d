<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Discussion;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Data contoh yang lebih besar: banyak pengajar, siswa, mata pelajaran (filsafat, sains, matematika,
 * Inggris, Mandarin, ekonomi, sejarah), kelas, kuis, tugas, nilai, dan sertifikat.
 * Dijalankan setelah RuangKelasSeeder. Acak tetapi deterministik (hasil selalu sama).
 */
class DemoContentSeeder extends Seeder
{
    private array $points = [];

    public function run(): void
    {
        mt_srand(2026);
        $subjects = require database_path('seeders/data/subjects.php');

        // ---------- Pengguna ----------
        $teachers = ['aristoteles' => User::where('email', 'aristoteles@ruangkelas.test')->firstOrFail()];
        foreach ([
            ['sari', 'Sari Wulandari', 'Guru matematika yang sabar.'],
            ['david', 'David Chen', 'Pengajar bahasa Inggris dan Mandarin.'],
            ['hendra', 'Hendra Wijaya', 'Praktisi dan pengajar ekonomi.'],
            ['ratna', 'Ratna Kusuma', 'Pengajar sejarah Indonesia.'],
        ] as [$key, $name, $bio]) {
            $teachers[$key] = User::create(['name' => $name, 'email' => "{$key}@ruangkelas.test", 'password' => 'password', 'role' => 'instructor']);
            $teachers[$key]->profile()->create(['bio' => $bio]);
        }

        $admin = User::create(['name' => 'Admin Ruang Kelas', 'email' => 'admin@ruangkelas.test', 'password' => 'password', 'role' => 'admin']);
        $admin->profile()->create(['bio' => 'Pengelola platform Ruang Kelas.']);

        $students = User::where('role', 'student')->orderBy('id')->get()->all();
        $next = count($students) + 1;
        foreach ([
            'Eka Putri', 'Fajar Ramadhan', 'Gita Permata', 'Hana Safitri', 'Irfan Maulana', 'Jihan Azzahra', 'Kevin Wijaya',
            'Larasati', 'Maulana Yusuf', 'Nadia Rahmawati', 'Oscar Pradana', 'Putri Ayu', 'Qori Hidayat', 'Raka Firmansyah',
            'Salsabila', 'Tegar Nugroho', 'Umar Faruq', 'Vina Amelia', 'Wahyu Hidayat', 'Yuli Astuti',
        ] as $name) {
            $student = User::create(['name' => $name, 'email' => 'siswa' . $next++ . '@ruangkelas.test', 'password' => 'password', 'role' => 'student']);
            $student->profile()->create();
            $students[] = $student;
        }

        foreach ($students as $student) {
            $this->points[$student->id] = 0;
        }

        // ---------- Mata pelajaran ----------
        foreach ($subjects as $subject) {
            $category = Category::firstOrCreate(['slug' => $subject['category'][1]], ['name' => $subject['category'][0]]);

            $course = Course::create([
                'instructor_id' => $teachers[$subject['teacher']]->id,
                'category_id' => $category->id,
                'title' => $subject['title'],
                'description' => $subject['description'],
                'is_published' => true,
            ]);

            $modules = [];
            foreach ($subject['modules'] as $i => [$title, $content]) {
                $modules[] = Module::create([
                    'course_id' => $course->id, 'title' => $title, 'content_type' => 'text',
                    'content' => $content, 'sort_order' => $i + 1,
                ]);
            }

            $quizzes = [];
            foreach ($subject['quizzes'] as [$moduleIdx, $remedialIdx, $title, $passing, $questions]) {
                $quiz = Quiz::create([
                    'module_id' => $modules[$moduleIdx]->id,
                    'remedial_module_id' => $modules[$remedialIdx]->id,
                    'title' => $title, 'passing_score' => $passing,
                ]);
                foreach ($questions as [$text, $options, $correct]) {
                    $quiz->questions()->create([
                        'question_text' => $text, 'options' => $options, 'correct_answer' => $options[$correct], 'weight' => 1,
                    ]);
                }
                $quizzes[] = ['quiz' => $quiz, 'moduleIdx' => $moduleIdx, 'questions' => count($questions)];
            }

            foreach ($subject['classes'] as [$className, $code]) {
                $classroom = Classroom::create([
                    'course_id' => $course->id, 'teacher_id' => $course->instructor_id, 'name' => $className,
                    'description' => 'Kelas ' . $subject['title'] . ' bersama ' . $teachers[$subject['teacher']]->name . '.', 'code' => $code,
                ]);

                $this->fillClassroom($classroom, $modules, $quizzes, $subject['assignments'], $students, $teachers[$subject['teacher']]);
            }
        }

        $this->settlePointsAndBadges();
    }

    private function fillClassroom(Classroom $classroom, array $modules, array $quizzes, array $assignmentDefs, array $students, User $teacher): void
    {
        $assignments = [];
        foreach ($assignmentDefs as [$title, $instructions, $offsetDays]) {
            $assignments[] = Assignment::create([
                'classroom_id' => $classroom->id, 'title' => $title, 'instructions' => $instructions,
                'due_at' => now()->addDays($offsetDays), 'max_points' => 100,
            ]);
        }

        $members = collect($students)->shuffle(mt_rand(1, 99999))->take(mt_rand(7, 14));
        $total = count($modules);

        foreach ($members as $student) {
            $done = $this->completedCount($total);
            $percent = (int) round($done / $total * 100);

            $enrollment = Enrollment::create([
                'user_id' => $student->id, 'classroom_id' => $classroom->id, 'progress_percent' => $percent,
                'status' => $done === $total ? 'completed' : 'active',
                'enrolled_at' => now()->subDays(mt_rand(10, 40)),
                'completed_at' => $done === $total ? now()->subDays(mt_rand(0, 6)) : null,
            ]);

            DB::table('module_user')->insertOrIgnore(collect(range(0, $done - 1))->filter(fn () => $done > 0)->map(fn ($i) => [
                'user_id' => $student->id, 'module_id' => $modules[$i]->id, 'completed_at' => now()->subDays(mt_rand(0, 20)),
            ])->all());

            if ($done === $total) {
                Certificate::create([
                    'enrollment_id' => $enrollment->id,
                    'certificate_code' => 'RK-' . strtoupper(Str::random(8)),
                    'issued_at' => $enrollment->completed_at,
                ]);
                $this->points[$student->id] += 50;
            }

            foreach ($quizzes as $q) {
                if ($q['moduleIdx'] < $done) {
                    $this->quizAttempts($student, $q['quiz'], $q['questions']);
                }
            }

            foreach ($assignments as $assignment) {
                $this->submission($student, $assignment);
            }
        }

        // Pengumuman dan komentar
        $announcement = Discussion::create([
            'classroom_id' => $classroom->id, 'user_id' => $teacher->id, 'is_announcement' => true,
            'body' => 'Selamat datang di ' . $classroom->name . '! Kerjakan modul secara berurutan dan jangan lupa tugasnya ya.',
        ]);
        Discussion::create(['classroom_id' => $classroom->id, 'user_id' => $members->first()->id, 'parent_id' => $announcement->id, 'body' => 'Siap, terima kasih!']);
        $question = Discussion::create(['classroom_id' => $classroom->id, 'user_id' => $members->last()->id, 'body' => 'Apakah kuis boleh diulang kalau belum lulus?']);
        Discussion::create(['classroom_id' => $classroom->id, 'user_id' => $teacher->id, 'parent_id' => $question->id, 'body' => 'Boleh, silakan pelajari modul remedial lalu coba lagi.']);
    }

    private function completedCount(int $total): int
    {
        $r = mt_rand(1, 100);

        return match (true) {
            $r <= 12 => 0,
            $r <= 40 => mt_rand(1, max(1, intdiv($total, 2))),
            $r <= 75 => mt_rand((int) ceil($total / 2), $total - 1),
            default => $total,
        };
    }

    private function correctCount(): int
    {
        $r = mt_rand(1, 100);

        return match (true) {
            $r <= 35 => 4, $r <= 65 => 3, $r <= 85 => 2, $r <= 95 => 1, default => 0,
        };
    }

    private function quizAttempts(User $student, Quiz $quiz, int $questions): void
    {
        $correct = min($questions, $this->correctCount());
        $rows = [$correct];

        if ($correct / $questions * 100 < $quiz->passing_score && mt_rand(1, 100) <= 60) {
            $rows[] = min($questions, $correct + mt_rand(1, 3));
        }

        $passedBefore = false;
        foreach ($rows as $i => $c) {
            $score = (int) round($c / $questions * 100);
            $passed = $score >= $quiz->passing_score;

            DB::table('quiz_attempts')->insert([
                'user_id' => $student->id, 'quiz_id' => $quiz->id, 'score' => $score, 'is_passed' => $passed,
                'taken_at' => now()->subDays(mt_rand(0, 12))->subMinutes($i),
            ]);

            if ($passed && ! $passedBefore) {
                $this->points[$student->id] += 20;
                $passedBefore = true;
            }
        }
    }

    private function submission(User $student, Assignment $assignment): void
    {
        $overdue = $assignment->due_at->isPast();

        if (mt_rand(1, 100) > ($overdue ? 80 : 45)) {
            return;
        }

        $submittedAt = $overdue
            ? $assignment->due_at->copy()->addHours(mt_rand(-72, 40))
            : now()->subHours(mt_rand(1, 48));

        $status = $submittedAt->greaterThan($assignment->due_at) ? 'late' : 'submitted';
        $score = null;
        $feedback = null;
        $gradedAt = null;

        if ($overdue && mt_rand(1, 100) <= 65) {
            $score = mt_rand(55, 100);
            $feedback = ['Bagus, pertahankan!', 'Sudah baik, perhatikan ketelitian.', 'Jawabanmu lengkap dan rapi.', 'Perlu lebih banyak contoh.'][mt_rand(0, 3)];
            $status = 'graded';
            $gradedAt = $submittedAt->copy()->addDay()->min(now());
            $this->points[$student->id] += intdiv($score, 10);
        }

        DB::table('submissions')->insert([
            'assignment_id' => $assignment->id, 'user_id' => $student->id,
            'text_answer' => 'Jawaban ' . $student->name . ' untuk ' . $assignment->title . '.',
            'link_url' => mt_rand(1, 100) <= 30 ? 'https://example.com/' . Str::slug($student->name) : null,
            'status' => $status, 'submitted_at' => $submittedAt, 'score' => $score, 'feedback' => $feedback, 'graded_at' => $gradedAt,
            'created_at' => $submittedAt, 'updated_at' => $submittedAt,
        ]);
    }

    private function settlePointsAndBadges(): void
    {
        $badges = Badge::orderBy('points_required')->get();

        foreach ($this->points as $userId => $earned) {
            if ($earned <= 0) {
                continue;
            }

            DB::table('profiles')->where('user_id', $userId)->increment('total_points', $earned);
            $total = DB::table('profiles')->where('user_id', $userId)->value('total_points');

            foreach ($badges->where('points_required', '<=', $total) as $badge) {
                DB::table('badge_user')->insertOrIgnore(['user_id' => $userId, 'badge_id' => $badge->id, 'earned_at' => now()]);
            }
        }
    }
}
