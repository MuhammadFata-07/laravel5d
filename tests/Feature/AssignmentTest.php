<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\RuangKelasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssignmentTest extends TestCase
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

    public function test_instructor_assignment_crud_and_tab(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $t = $this->actingAs($this->teacher());

        $t->get("/pengajar/classrooms/{$c->id}")->assertOk()->assertSee('Tugas');
        $t->get("/pengajar/classrooms/{$c->id}/assignments")->assertOk()->assertSee('Tugas 1: Program Hitung Luas');
        $t->get("/pengajar/classrooms/{$c->id}/assignments/create")->assertOk();
        $t->post("/pengajar/classrooms/{$c->id}/assignments", ['title' => '', 'max_points' => 100])->assertSessionHasErrors('title');
        $t->post("/pengajar/classrooms/{$c->id}/assignments", ['title' => 'Tugas 3', 'due_at' => '2027-01-10T10:00', 'max_points' => 50])->assertRedirect();
        $a = Assignment::where('title', 'Tugas 3')->first();
        $t->get("/pengajar/classrooms/{$c->id}/assignments/{$a->id}")->assertOk();
        $t->get("/pengajar/classrooms/{$c->id}/assignments/{$a->id}/edit")->assertOk();
        $t->put("/pengajar/classrooms/{$c->id}/assignments/{$a->id}", ['title' => 'Tugas 3b', 'max_points' => 60])->assertRedirect();
        $this->assertSame(60, $a->fresh()->max_points);
        $t->delete("/pengajar/classrooms/{$c->id}/assignments/{$a->id}")->assertRedirect();

        $t1 = Assignment::where('title', 'like', 'Tugas 1%')->first();
        $t->get("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}")->assertOk()->assertSee('Alexander')->assertSee('Dikirim terlambat')->assertSee('Dinilai: 90/100');

        $other = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($other)->get("/pengajar/classrooms/{$c->id}/assignments")->assertForbidden();
    }

    public function test_grading_and_points(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $t1 = Assignment::where('title', 'like', 'Tugas 1%')->first();
        $bima = $this->student(2);
        $sub = Submission::where('user_id', $bima->id)->first();
        $before = $bima->profile->total_points;
        $t = $this->actingAs($this->teacher());

        $t->get("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}/submissions/{$sub->id}")->assertOk()->assertSee('echo 5 * 3;');
        $t->put("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}/submissions/{$sub->id}", ['action' => 'grade', 'score' => 150])->assertSessionHasErrors('score');
        $t->put("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}/submissions/{$sub->id}", ['action' => 'grade', 'score' => 80, 'feedback' => 'Oke'])->assertRedirect();
        $sub->refresh();
        $this->assertSame('graded', $sub->status);
        $this->assertSame(80, $sub->score);
        $this->assertSame($before + 8, $bima->profile->fresh()->total_points);
        // nilai ulang tidak menambah poin lagi
        $t->put("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}/submissions/{$sub->id}", ['action' => 'grade', 'score' => 100])->assertRedirect();
        $this->assertSame($before + 8, $bima->profile->fresh()->total_points);

        $t->put("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}/submissions/{$sub->id}", ['action' => 'return'])->assertSessionHasErrors('feedback');
        $t->put("/pengajar/classrooms/{$c->id}/assignments/{$t1->id}/submissions/{$sub->id}", ['action' => 'return', 'feedback' => 'Perbaiki'])->assertRedirect();
        $this->assertSame('returned', $sub->fresh()->status);
        $this->assertNull($sub->fresh()->score);
    }

    public function test_student_submission_flow(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $t2 = Assignment::where('title', 'like', 'Tugas 2%')->first();
        $citra = $this->student(3);
        $s = $this->actingAs($citra);

        $s->get("/siswa/classrooms/{$c->id}")->assertOk()->assertSee('Tugas');
        $s->get("/siswa/classrooms/{$c->id}/assignments")->assertOk()->assertSee('Belum dikirim');
        $s->get("/siswa/classrooms/{$c->id}/assignments/{$t2->id}")->assertOk();

        $s->post("/siswa/classrooms/{$c->id}/assignments/{$t2->id}", [])->assertSessionHasErrors('text_answer');
        $s->post("/siswa/classrooms/{$c->id}/assignments/{$t2->id}", ['link_url' => 'bukan-url'])->assertSessionHasErrors('link_url');
        $s->post("/siswa/classrooms/{$c->id}/assignments/{$t2->id}", ['file' => UploadedFile::fake()->create('virus.exe', 10)])->assertSessionHasErrors('file');
        $s->post("/siswa/classrooms/{$c->id}/assignments/{$t2->id}", [
            'text_answer' => 'jawaban saya',
            'link_url' => 'https://github.com/x/y',
            'file' => UploadedFile::fake()->create('tugas.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $sub = Submission::where('user_id', $citra->id)->where('assignment_id', $t2->id)->first();
        $this->assertSame('submitted', $sub->status);
        Storage::disk('local')->assertExists($sub->file_path);
        $this->assertSame('tugas.pdf', $sub->file_name);

        // unduh: pemilik dan pengajar boleh, siswa lain tidak
        $this->actingAs($citra)->get("/submissions/{$sub->id}/file")->assertOk();
        $this->actingAs($this->teacher())->get("/submissions/{$sub->id}/file")->assertOk();
        $this->actingAs($this->student(2))->get("/submissions/{$sub->id}/file")->assertForbidden();

        // kirim ulang tanpa berkas baru: berkas lama tetap
        $this->actingAs($citra)->post("/siswa/classrooms/{$c->id}/assignments/{$t2->id}", ['text_answer' => 'revisi'])->assertRedirect();
        $this->assertSame('revisi', $sub->fresh()->text_answer);
        $this->assertSame('tugas.pdf', $sub->fresh()->file_name);

        // tugas yang lewat tenggat berstatus terlambat
        $late = Assignment::where('title', 'like', 'Tugas 1%')->first();
        $this->actingAs($citra)->post("/siswa/classrooms/{$c->id}/assignments/{$late->id}", ['text_answer' => 'telat'])->assertRedirect();
        $this->assertSame('late', Submission::where('user_id', $citra->id)->where('assignment_id', $late->id)->value('status'));

        // yang sudah dinilai tidak bisa dikirim ulang
        $aulia = $this->student(1);
        $this->actingAs($aulia)->post("/siswa/classrooms/{$c->id}/assignments/{$late->id}", ['text_answer' => 'ubah'])->assertSessionHas('error');
        $this->assertNotSame('ubah', Submission::where('user_id', $aulia->id)->where('assignment_id', $late->id)->value('text_answer'));
        $this->actingAs($aulia)->get("/siswa/classrooms/{$c->id}/assignments/{$late->id}")->assertOk()->assertSee('Bagus! Tambahkan validasi');

        // siswa di luar kelas ditolak
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$c->id}/assignments")->assertForbidden();
    }

    public function test_dashboard_counts(): void
    {
        $this->actingAs($this->teacher())->get('/')->assertOk();
        $this->actingAs($this->student(1))->get('/')->assertOk();
    }
}
