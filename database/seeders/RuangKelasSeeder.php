<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Badge;
use App\Models\Category;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Discussion;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh Ruang Kelas.
 * Semua akun memakai kata sandi: password
 *   aristoteles@ruangkelas.test (pengajar)
 *   alexander@ruangkelas.test (siswa)
 *   siswa2@ruangkelas.test ... siswa4@ruangkelas.test
 */
class RuangKelasSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Pengguna ----------
        $teacher = User::create([
            'name' => 'Aristoteles',
            'email' => 'aristoteles@ruangkelas.test',
            'password' => 'password',
            'role' => 'instructor',
        ]);
        $teacher->profile()->create(['bio' => 'Pengajar yang suka membuat belajar jadi menyenangkan.']);

        $students = collect([
            ['Alexander', 60],
            ['Bima Pratama', 10],
            ['Citra Lestari', 0],
            ['Dimas Saputra', 20],
        ])->map(function ($data, $i) {
            $student = User::create([
                'name' => $data[0],
                'email' => $i === 0 ? 'alexander@ruangkelas.test' : 'siswa' . ($i + 1) . '@ruangkelas.test',
                'password' => 'password',
                'role' => 'student',
            ]);
            $student->profile()->create(['total_points' => $data[1]]);

            return $student;
        });
        [$alexander, $bima, $citra, $dimas] = $students->all();

        // ---------- Kategori ----------
        $programming = Category::create(['name' => 'Pemrograman', 'slug' => 'pemrograman']);
        $design = Category::create(['name' => 'Desain', 'slug' => 'desain']);
        Category::create(['name' => 'Bahasa', 'slug' => 'bahasa']);

        // ---------- Kursus dan modul ----------
        $php = Course::create([
            'instructor_id' => $teacher->id,
            'category_id' => $programming->id,
            'title' => 'Dasar PHP dan Laravel',
            'description' => 'Belajar PHP dari nol sampai membuat aplikasi web sederhana dengan Laravel.',
            'is_published' => true,
        ]);

        $phpModules = [];
        foreach ([
            'Pengenalan PHP' => 'PHP adalah bahasa pemrograman yang berjalan di sisi server. Kode PHP ditulis di dalam tag <?php ... ?>.',
            'Variabel dan Tipe Data' => 'Variabel di PHP diawali tanda $. Tipe data dasar: string, integer, float, boolean, dan array.',
            'Percabangan dan Perulangan' => 'Gunakan if, else, dan switch untuk percabangan. Gunakan for, while, dan foreach untuk perulangan.',
            'Fungsi dan Array' => 'Fungsi dibuat dengan kata kunci function. Array menyimpan banyak nilai dalam satu variabel.',
            'Pengenalan Laravel' => 'Laravel adalah framework PHP dengan pola MVC: Model, View, dan Controller.',
        ] as $title => $content) {
            $phpModules[] = Module::create([
                'course_id' => $php->id,
                'title' => $title,
                'content_type' => 'text',
                'content' => $content,
                'sort_order' => count($phpModules) + 1,
            ]);
        }

        $uiux = Course::create([
            'instructor_id' => $teacher->id,
            'category_id' => $design->id,
            'title' => 'Dasar UI/UX',
            'description' => 'Prinsip dasar desain antarmuka dan pengalaman pengguna.',
            'is_published' => true,
        ]);

        $uiuxModules = [];
        foreach ([
            ['Apa itu UI dan UX', 'text', 'UI adalah tampilan, UX adalah pengalaman menggunakan produk.', null],
            ['Prinsip Desain Visual', 'video', null, 'https://www.youtube.com/watch?v=aqz-KE-bpKQ'],
            ['Wireframe dan Prototipe', 'text', 'Wireframe adalah sketsa kasar tata letak sebelum desain akhir dibuat.', null],
        ] as [$title, $type, $content, $url]) {
            $uiuxModules[] = Module::create([
                'course_id' => $uiux->id,
                'title' => $title,
                'content_type' => $type,
                'content' => $content,
                'content_url' => $url,
                'sort_order' => count($uiuxModules) + 1,
            ]);
        }

        // ---------- Kuis (opsi jawaban disimpan sebagai teks, jawaban benar = teks opsi) ----------
        $quizVariable = Quiz::create([
            'module_id' => $phpModules[1]->id,
            'remedial_module_id' => $phpModules[0]->id, // kalau tidak lulus -> baca ulang Pengenalan PHP
            'title' => 'Kuis Variabel dan Tipe Data',
            'passing_score' => 70,
        ]);
        foreach ([
            ['Variabel di PHP diawali dengan tanda...', ['$', '#', '@', '&'], '$'],
            ['Tipe data untuk teks adalah...', ['integer', 'string', 'boolean', 'float'], 'string'],
            ['Nilai true atau false disebut tipe...', ['array', 'string', 'boolean', 'integer'], 'boolean'],
        ] as [$text, $options, $answer]) {
            $quizVariable->questions()->create([
                'question_text' => $text,
                'options' => $options,
                'correct_answer' => $answer,
                'weight' => 1,
            ]);
        }

        $quizLoop = Quiz::create([
            'module_id' => $phpModules[2]->id,
            'remedial_module_id' => $phpModules[1]->id,
            'title' => 'Kuis Percabangan dan Perulangan',
            'passing_score' => 70,
        ]);
        foreach ([
            ['Perulangan yang cocok untuk array adalah...', ['foreach', 'switch', 'if', 'echo'], 'foreach'],
            ['Kata kunci untuk kondisi alternatif adalah...', ['loop', 'else', 'print', 'new'], 'else'],
        ] as [$text, $options, $answer]) {
            $quizLoop->questions()->create([
                'question_text' => $text,
                'options' => $options,
                'correct_answer' => $answer,
                'weight' => 1,
            ]);
        }

        // ---------- Kelas ----------
        $classPhp = Classroom::create([
            'course_id' => $php->id,
            'teacher_id' => $teacher->id,
            'name' => 'PHP Pagi 2026',
            'description' => 'Kelas PHP untuk pemula, setiap Senin pagi.',
            'code' => 'PHP2026',
        ]);
        $classUx = Classroom::create([
            'course_id' => $uiux->id,
            'teacher_id' => $teacher->id,
            'name' => 'UI/UX Dasar A',
            'description' => 'Kelas pengenalan UI/UX.',
            'code' => 'UXDASAR',
        ]);

        // ---------- Anggota kelas dan progress (dihitung dari modul yang selesai) ----------
        $completed = [
            [$alexander, $classPhp, [0, 1, 2], $phpModules],
            [$bima, $classPhp, [0], $phpModules],
            [$citra, $classPhp, [], $phpModules],
            [$dimas, $classUx, [0, 1], $uiuxModules],
        ];
        foreach ($completed as [$student, $classroom, $doneIndexes, $modules]) {
            Enrollment::create([
                'user_id' => $student->id,
                'classroom_id' => $classroom->id,
                'progress_percent' => (int) round(count($doneIndexes) / count($modules) * 100),
                'status' => 'active',
            ]);
            foreach ($doneIndexes as $index) {
                DB::table('module_user')->insert([
                    'user_id' => $student->id,
                    'module_id' => $modules[$index]->id,
                    'completed_at' => now(),
                ]);
            }
        }

        // ---------- Percobaan kuis: Alexander lulus, Bima tidak lulus ----------
        QuizAttempt::create(['user_id' => $alexander->id, 'quiz_id' => $quizVariable->id, 'score' => 100, 'is_passed' => true, 'taken_at' => now()->subDays(2)]);
        QuizAttempt::create(['user_id' => $bima->id, 'quiz_id' => $quizVariable->id, 'score' => 33, 'is_passed' => false, 'taken_at' => now()->subDay()]);

        // ---------- Tugas dan pengumpulan ----------
        $task1 = Assignment::create([
            'classroom_id' => $classPhp->id,
            'title' => 'Tugas 1: Program Hitung Luas',
            'instructions' => 'Buat program PHP sederhana untuk menghitung luas persegi panjang. Kirim kodenya sebagai teks, link GitHub, atau file.',
            'due_at' => now()->subDays(3),
            'max_points' => 100,
        ]);
        $task2 = Assignment::create([
            'classroom_id' => $classPhp->id,
            'title' => 'Tugas 2: Daftar Belanja dengan Array',
            'instructions' => 'Buat daftar belanja memakai array dan tampilkan dengan foreach.',
            'due_at' => now()->addDays(7),
            'max_points' => 100,
        ]);

        Assignment::create([
            'classroom_id' => $classPhp->id,
            'title' => 'Tugas 3: Fungsi Sederhana',
            'instructions' => 'Buat sebuah fungsi PHP yang menjumlahkan dua angka lalu tampilkan hasilnya.',
            'due_at' => now()->addDays(2),
            'max_points' => 100,
        ]);

        Submission::create([
            'assignment_id' => $task1->id,
            'user_id' => $alexander->id,
            'text_answer' => '<?php $p = 5; $l = 3; echo $p * $l;',
            'link_url' => 'https://github.com/contoh/hitung-luas',
            'status' => 'graded',
            'submitted_at' => now()->subDays(4),
            'score' => 90,
            'feedback' => 'Bagus! Tambahkan validasi input ya.',
            'graded_at' => now()->subDays(3),
        ]);
        Submission::create([
            'assignment_id' => $task1->id,
            'user_id' => $bima->id,
            'text_answer' => 'echo 5 * 3;',
            'status' => 'late',
            'submitted_at' => now()->subDay(),
        ]);

        // ---------- Pengumuman dan komentar ----------
        $announcement = Discussion::create([
            'classroom_id' => $classPhp->id,
            'user_id' => $teacher->id,
            'body' => 'Selamat datang di kelas PHP! Tugas 1 sudah dibuka, silakan dikerjakan.',
            'is_announcement' => true,
        ]);
        Discussion::create([
            'classroom_id' => $classPhp->id,
            'user_id' => $alexander->id,
            'parent_id' => $announcement->id,
            'body' => 'Siap, Pak. Terima kasih!',
        ]);

        // ---------- Badge ----------
        $starter = Badge::create(['name' => 'Pemula', 'description' => 'Mencapai 10 poin pertama.', 'points_required' => 10]);
        $diligent = Badge::create(['name' => 'Rajin Belajar', 'description' => 'Mencapai 50 poin.', 'points_required' => 50]);
        Badge::create(['name' => 'Juara Kelas', 'description' => 'Mencapai 100 poin.', 'points_required' => 100]);

        DB::table('badge_user')->insert([
            ['user_id' => $alexander->id, 'badge_id' => $starter->id, 'earned_at' => now()],
            ['user_id' => $alexander->id, 'badge_id' => $diligent->id, 'earned_at' => now()],
            ['user_id' => $bima->id, 'badge_id' => $starter->id, 'earned_at' => now()],
        ]);
    }
}
