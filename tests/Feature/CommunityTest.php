<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Classroom;
use App\Models\Discussion;
use App\Models\Enrollment;
use App\Models\User;
use Database\Seeders\RuangKelasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CommunityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RuangKelasSeeder::class);
        Storage::fake('local');
    }

    private function teacher() { return User::where('email', 'aristoteles@ruangkelas.test')->first(); }
    private function student(int $n) { return User::where('email', $n === 1 ? "alexander@ruangkelas.test" : "siswa$n@ruangkelas.test")->first(); }

    public function test_stream(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $t = $this->actingAs($this->teacher());

        $t->get("/pengajar/classrooms/{$c->id}")->assertOk()->assertSee('Pengumuman');
        $t->get("/pengajar/classrooms/{$c->id}/stream")->assertOk()->assertSee('Selamat datang di kelas PHP')->assertSee('Siap, Pak');
        $t->post("/pengajar/classrooms/{$c->id}/stream", ['body' => ''])->assertSessionHasErrors('body');
        $t->post("/pengajar/classrooms/{$c->id}/stream", ['body' => 'Besok kuis ya'])->assertRedirect();
        $post = Discussion::where('body', 'Besok kuis ya')->first();
        $this->assertTrue((bool) $post->is_announcement);

        $s = $this->actingAs($this->student(2));
        $s->get("/siswa/classrooms/{$c->id}/stream")->assertOk()->assertSee('Besok kuis ya');
        $s->post("/siswa/classrooms/{$c->id}/stream/{$post->id}/comments", ['body' => 'Siap!'])->assertRedirect();
        $s->post("/siswa/classrooms/{$c->id}/stream", ['body' => 'Pak, materi apa saja?'])->assertRedirect();
        $q = Discussion::where('body', 'Pak, materi apa saja?')->first();
        $this->assertFalse((bool) $q->is_announcement);
        $comment = Discussion::where('body', 'Siap!')->first();
        $this->assertSame($post->id, $comment->parent_id);

        // siswa tidak boleh menghapus kiriman orang lain; boleh menghapus miliknya
        $s->delete("/siswa/classrooms/{$c->id}/stream/{$post->id}")->assertForbidden();
        $s->delete("/siswa/classrooms/{$c->id}/stream/{$comment->id}")->assertRedirect();
        $this->assertNull(Discussion::find($comment->id));
        // pengajar boleh menghapus apa saja di kelasnya
        $this->actingAs($this->teacher())->delete("/pengajar/classrooms/{$c->id}/stream/{$q->id}")->assertRedirect();

        // siswa di luar kelas ditolak
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$c->id}/stream")->assertForbidden();
        $other = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($other)->get("/pengajar/classrooms/{$c->id}/stream")->assertForbidden();
    }

    public function test_certificate_flow_and_points(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $citra = $this->student(3);
        $s = $this->actingAs($citra);
        $before = $citra->profile->total_points;

        $s->get('/siswa/certificates')->assertOk()->assertSee('Belum ada sertifikat');
        foreach ($c->course->modules as $m) {
            $res = $s->post("/siswa/classrooms/{$c->id}/modules/{$m->id}/toggle");
        }
        $res->assertSessionHas('success', 'Selamat! Semua modul selesai. Sertifikatmu tersedia di menu Sertifikat.');

        $cert = Certificate::first();
        $this->assertNotNull($cert);
        $this->assertStringStartsWith('RK-', $cert->certificate_code);
        $this->assertSame($before + 50, $citra->profile->fresh()->total_points);

        // batalkan lalu selesaikan lagi: tidak ada sertifikat/poin ganda
        $m = $c->course->modules[0];
        $s->post("/siswa/classrooms/{$c->id}/modules/{$m->id}/toggle");
        $s->post("/siswa/classrooms/{$c->id}/modules/{$m->id}/toggle");
        $this->assertSame(1, Certificate::count());
        $this->assertSame($before + 50, $citra->profile->fresh()->total_points);

        $s->get('/siswa/certificates')->assertOk()->assertSee($cert->certificate_code);
        $s->get("/siswa/certificates/{$cert->id}")->assertOk()->assertSee('Citra Lestari')->assertSee('Dasar PHP dan Laravel');
        $this->actingAs($this->student(1))->get("/siswa/certificates/{$cert->id}")->assertForbidden();

        // verifikasi publik tanpa login
        auth()->logout();
        $this->get("/sertifikat/{$cert->certificate_code}")->assertOk()->assertSee('Sertifikat valid')->assertSee('Citra Lestari');
        $this->get('/sertifikat/RK-SALAH')->assertOk()->assertSee('tidak ditemukan');
    }

    public function test_badges_page(): void
    {
        $this->actingAs($this->student(1))->get('/siswa/badges')->assertOk()
            ->assertSee('Koleksi badge')->assertSee('Rajin Belajar')->assertSee('Alexander')->assertSee('Juara Kelas');
        $this->actingAs($this->teacher())->get('/siswa/badges')->assertForbidden();
    }

    public function test_profile(): void
    {
        $u = $this->student(1);
        $s = $this->actingAs($u);
        $s->get('/profil')->assertOk()->assertSee('Foto profil');
        $s->put('/profil', ['name' => '', 'bio' => 'x'])->assertSessionHasErrors('name');
        $s->put('/profil', ['name' => 'Aulia R', 'bio' => 'Suka belajar', 'avatar' => UploadedFile::fake()->image('a.jpg', 100, 100)])->assertRedirect('/profil');
        $this->assertSame('Aulia R', $u->fresh()->name);
        $path = $u->profile->fresh()->avatar;
        Storage::disk('local')->assertExists($path);
        $s->get("/profil/avatar/{$u->id}")->assertOk();
        $s->get('/')->assertOk()->assertSee("profil/avatar/{$u->id}", false);
        $s->put('/profil', ['name' => 'Aulia R', 'remove_avatar' => 1])->assertRedirect();
        $this->assertNull($u->profile->fresh()->avatar);
        $s->get("/profil/avatar/{$u->id}")->assertNotFound();
        $s->put('/profil', ['name' => 'Aulia R', 'avatar' => UploadedFile::fake()->create('x.pdf', 10)])->assertSessionHasErrors('avatar');

        $s->put('/profil/password', ['current_password' => 'salah', 'password' => 'baru123', 'password_confirmation' => 'baru123'])->assertSessionHasErrors('current_password');
        $s->put('/profil/password', ['current_password' => 'password', 'password' => 'baru123', 'password_confirmation' => 'baru123'])->assertRedirect('/profil');
        auth()->logout();
        $this->post('/login', ['email' => 'alexander@ruangkelas.test', 'password' => 'baru123'])->assertRedirect('/');
    }

    public function test_full_journey_with_brand_new_accounts(): void
    {
        // pengajar baru mendaftar dan membangun semuanya dari nol
        $this->post('/register', ['name' => 'Guru Baru', 'email' => 'guru@x.test', 'password' => 'rahasia', 'password_confirmation' => 'rahasia', 'role' => 'instructor'])->assertRedirect('/');
        $this->post('/pengajar/categories', ['name' => 'Matematika'])->assertRedirect();
        $cat = \App\Models\Category::where('slug', 'matematika')->value('id');
        $this->post('/pengajar/courses', ['title' => 'Aljabar', 'category_id' => $cat, 'is_published' => 1])->assertRedirect();
        $course = \App\Models\Course::where('title', 'Aljabar')->first();
        $this->post("/pengajar/courses/{$course->id}/modules", ['title' => 'Bab 1', 'content_type' => 'text', 'content' => 'isi'])->assertRedirect();
        $this->post("/pengajar/courses/{$course->id}/modules", ['title' => 'Bab 2', 'content_type' => 'text', 'content' => 'isi2'])->assertRedirect();
        $this->post('/pengajar/classrooms', ['course_id' => $course->id, 'name' => 'Kelas Aljabar'])->assertRedirect();
        $class = Classroom::where('name', 'Kelas Aljabar')->first();
        $this->post("/pengajar/classrooms/{$class->id}/assignments", ['title' => 'PR 1', 'max_points' => 100])->assertRedirect();
        $mod = $course->modules()->first();
        $this->post('/pengajar/quizzes', ['module_id' => $mod->id, 'title' => 'Kuis 1', 'passing_score' => 50])->assertRedirect();
        $quiz = \App\Models\Quiz::where('title', 'Kuis 1')->first();
        $this->post("/pengajar/quizzes/{$quiz->id}/questions", ['question_text' => '1+1?', 'options' => ['2', '3'], 'correct' => 0, 'weight' => 1])->assertRedirect();
        $this->post('/logout');

        // siswa baru mendaftar, gabung dengan kode, belajar, mengerjakan
        $this->post('/register', ['name' => 'Murid Baru', 'email' => 'murid@x.test', 'password' => 'rahasia', 'password_confirmation' => 'rahasia', 'role' => 'student'])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Kamu belum bergabung');
        $this->post('/siswa/classrooms/join', ['code' => $class->code])->assertRedirect();
        foreach ($course->modules as $m) {
            $this->post("/siswa/classrooms/{$class->id}/modules/{$m->id}/toggle")->assertRedirect();
        }
        $this->assertSame(100, Enrollment::where('classroom_id', $class->id)->value('progress_percent'));
        $this->assertSame(1, Certificate::count());
        $a = \App\Models\Assignment::where('title', 'PR 1')->first();
        $this->post("/siswa/classrooms/{$class->id}/assignments/{$a->id}", ['text_answer' => 'jawab'])->assertRedirect();
        $this->post("/siswa/classrooms/{$class->id}/quizzes/{$quiz->id}", ['answers' => [$quiz->questions->first()->id => '2']])->assertRedirect();
        $this->assertTrue((bool) \App\Models\QuizAttempt::first()->is_passed);
        $this->post("/siswa/classrooms/{$class->id}/stream", ['body' => 'halo'])->assertRedirect();
        $this->get('/siswa/badges')->assertOk();
        $this->get('/')->assertOk()->assertSee('100%');
        $this->post('/logout');

        // pengajar menilai
        $this->post('/login', ['email' => 'guru@x.test', 'password' => 'rahasia'])->assertRedirect('/');
        $sub = \App\Models\Submission::where("assignment_id", $a->id)->first();
        $this->put("/pengajar/classrooms/{$class->id}/assignments/{$a->id}/submissions/{$sub->id}", ['action' => 'grade', 'score' => 95, 'feedback' => 'Hebat'])->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Kelas Aljabar');
        $this->get('/profil')->assertOk();
    }
}
