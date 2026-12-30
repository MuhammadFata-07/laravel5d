<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Module;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\RuangKelasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RuangKelasSeeder::class);
    }

    private function teacher() { return User::where('email', 'aristoteles@ruangkelas.test')->first(); }
    private function student(int $n) { return User::where('email', $n === 1 ? "alexander@ruangkelas.test" : "siswa$n@ruangkelas.test")->first(); }

    public function test_instructor_quiz_and_question_crud(): void
    {
        $t = $this->actingAs($this->teacher());
        $php = Module::where('title', 'Fungsi dan Array')->first();
        $intro = Module::where('title', 'Pengenalan PHP')->first();
        $ux = Module::where('title', 'Apa itu UI dan UX')->first();

        $t->get('/pengajar/quizzes')->assertOk()->assertSee('Kuis Variabel dan Tipe Data');
        $t->get('/pengajar/quizzes/create')->assertOk();
        $t->post('/pengajar/quizzes', ['module_id' => $php->id, 'title' => 'K', 'passing_score' => 0])->assertSessionHasErrors('passing_score');
        $t->post('/pengajar/quizzes', ['module_id' => $php->id, 'remedial_module_id' => $ux->id, 'title' => 'K', 'passing_score' => 60])->assertSessionHasErrors('remedial_module_id');
        $t->post('/pengajar/quizzes', ['module_id' => $php->id, 'remedial_module_id' => $intro->id, 'title' => 'Kuis Fungsi', 'passing_score' => 60])->assertRedirect();
        $quiz = Quiz::where('title', 'Kuis Fungsi')->first();

        $t->get("/pengajar/quizzes/{$quiz->id}")->assertOk()->assertSee('Belum ada soal');
        $t->get("/pengajar/quizzes/{$quiz->id}/questions/create")->assertOk();
        $t->post("/pengajar/quizzes/{$quiz->id}/questions", ['question_text' => 'Q?', 'options' => ['a', '', '', ''], 'correct' => 0, 'weight' => 1])->assertSessionHasErrors('options.1');
        $t->post("/pengajar/quizzes/{$quiz->id}/questions", ['question_text' => 'Q?', 'options' => ['a', 'b', '', ''], 'correct' => 3, 'weight' => 1])->assertSessionHasErrors('correct');
        $t->post("/pengajar/quizzes/{$quiz->id}/questions", ['question_text' => 'Q?', 'options' => ['a', 'a', '', ''], 'correct' => 0, 'weight' => 1])->assertSessionHasErrors('options');
        $t->post("/pengajar/quizzes/{$quiz->id}/questions", ['question_text' => 'Apa itu fungsi?', 'options' => ['blok kode', 'variabel', '', 'tipe'], 'correct' => 3, 'weight' => 2])->assertRedirect();
        $q = Question::where('quiz_id', $quiz->id)->first();
        $this->assertSame(['blok kode', 'variabel', 'tipe'], $q->options);
        $this->assertSame('tipe', $q->correct_answer);
        $t->get("/pengajar/quizzes/{$quiz->id}/questions/{$q->id}/edit")->assertOk()->assertSee('blok kode');
        $t->put("/pengajar/quizzes/{$quiz->id}/questions/{$q->id}", ['question_text' => 'Apa itu fungsi?', 'options' => ['blok kode', 'variabel'], 'correct' => 0, 'weight' => 1])->assertRedirect();
        $this->assertSame('blok kode', $q->fresh()->correct_answer);
        $t->get("/pengajar/quizzes/{$quiz->id}")->assertOk()->assertSee('Apa itu fungsi?');
        $t->get("/pengajar/quizzes/{$quiz->id}/edit")->assertOk();
        $t->put("/pengajar/quizzes/{$quiz->id}", ['module_id' => $php->id, 'title' => 'Kuis Fungsi 2', 'passing_score' => 50])->assertRedirect();
        $this->assertNull($quiz->fresh()->remedial_module_id);
        $t->delete("/pengajar/quizzes/{$quiz->id}/questions/{$q->id}")->assertRedirect();

        $other = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($other)->get("/pengajar/quizzes/{$quiz->id}")->assertForbidden();
        $this->actingAs($other)->post("/pengajar/quizzes/{$quiz->id}/questions", ['question_text' => 'x', 'options' => ['a', 'b'], 'correct' => 0, 'weight' => 1])->assertForbidden();

        $this->actingAs($this->teacher())->delete("/pengajar/quizzes/{$quiz->id}")->assertRedirect('/pengajar/quizzes');
    }

    public function test_student_fail_gets_remedial_then_pass_earns_points(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $quiz = Quiz::where('title', 'Kuis Variabel dan Tipe Data')->first();
        $citra = $this->student(3);
        $s = $this->actingAs($citra);
        $pointsBefore = $citra->profile->total_points;

        $s->get("/siswa/classrooms/{$c->id}")->assertOk()->assertSee('Kuis');
        $s->get("/siswa/classrooms/{$c->id}/quizzes")->assertOk()->assertSee('Kuis Variabel dan Tipe Data')->assertSee('Belum dikerjakan');
        $s->get("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}")->assertOk()->assertSee('Variabel di PHP diawali');

        // belum menjawab semua
        $s->post("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}", ['answers' => []])->assertSessionHas('error');

        // jawaban salah semua -> tidak lulus -> diarahkan ke modul remedial (Pengenalan PHP)
        $wrong = [];
        foreach ($quiz->questions as $qq) {
            $wrong[$qq->id] = collect($qq->options)->first(fn ($o) => $o !== $qq->correct_answer);
        }
        $resp = $s->post("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}", ['answers' => $wrong]);
        $attempt = QuizAttempt::where('user_id', $citra->id)->first();
        $resp->assertRedirect("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}/attempts/{$attempt->id}");
        $this->assertSame(0, $attempt->score);
        $this->assertFalse($attempt->is_passed);
        $this->followRedirects($resp)->assertSee('Belum lulus')->assertSee('Pengenalan PHP')->assertSee('Pembahasan');
        $s->get("/siswa/classrooms/{$c->id}/quizzes")->assertSee('Saran belajar')->assertSee('Pengenalan PHP');
        $this->assertSame($pointsBefore, $citra->profile->fresh()->total_points);

        // jawaban benar semua -> lulus -> +20 poin sekali saja
        $right = $quiz->questions->mapWithKeys(fn ($qq) => [$qq->id => $qq->correct_answer])->all();
        $s->post("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}", ['answers' => $right])->assertRedirect();
        $this->assertSame($pointsBefore + 20, $citra->profile->fresh()->total_points);
        $s->post("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}", ['answers' => $right])->assertRedirect();
        $this->assertSame($pointsBefore + 20, $citra->profile->fresh()->total_points);
        $this->assertSame(3, QuizAttempt::where('user_id', $citra->id)->count());
        $s->get("/siswa/classrooms/{$c->id}/quizzes")->assertSee('Lulus (terbaik 100)');

        // sebagian benar: 2 dari 3 soal berbobot sama = 67 -> lulus karena batas 70? (67 < 70 -> tidak lulus)
        $partial = $right;
        $firstId = array_key_first($partial);
        $partial[$firstId] = collect($quiz->questions->first()->options)->first(fn ($o) => $o !== $quiz->questions->first()->correct_answer);
        $s->post("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}", ['answers' => $partial]);
        $last = QuizAttempt::where('user_id', $citra->id)->latest('id')->first();
        $this->assertSame(67, $last->score);
        $this->assertFalse($last->is_passed);

        // hasil milik siswa lain tidak boleh dilihat; kelas lain ditolak
        $this->actingAs($this->student(1))->get("/siswa/classrooms/{$c->id}/quizzes/{$quiz->id}/attempts/{$attempt->id}")->assertNotFound();
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$c->id}/quizzes")->assertForbidden();
    }

    public function test_instructor_sees_attempts(): void
    {
        $quiz = Quiz::where('title', 'Kuis Variabel dan Tipe Data')->first();
        $this->actingAs($this->teacher())->get("/pengajar/quizzes/{$quiz->id}")->assertOk()->assertSee('Alexander')->assertSee('Bima Pratama')->assertSee('Belum lulus');
        $this->actingAs($this->teacher())->get('/')->assertOk();
        $this->actingAs($this->student(1))->get('/pengajar/quizzes')->assertForbidden();
    }
}
