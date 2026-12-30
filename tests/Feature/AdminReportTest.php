<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Certificate;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\RuangKelasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RuangKelasSeeder::class);
    }

    private function admin() { return User::factory()->create(['role' => 'admin', 'name' => 'Admin Uji']); }
    private function teacher() { return User::where('email', 'aristoteles@ruangkelas.test')->first(); }
    private function student(int $n) { return User::where('email', $n === 1 ? 'alexander@ruangkelas.test' : "siswa$n@ruangkelas.test")->first(); }

    public function test_admin_dashboard_and_access_rules(): void
    {
        $this->actingAs($this->admin())->get('/')->assertOk()->assertSee('Pengguna terbaru')->assertSee('Pengguna');
        $this->actingAs($this->teacher())->get('/admin/users')->assertForbidden();
        $this->actingAs($this->student(1))->get('/admin/users')->assertForbidden();
        $this->post('/logout');
        $this->get('/admin/users')->assertRedirect('/login');
        // admin tidak boleh mendaftar sendiri
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.test', 'password' => 'rahasia', 'password_confirmation' => 'rahasia', 'role' => 'admin'])->assertSessionHasErrors('role');
    }

    public function test_user_management(): void
    {
        $a = $this->actingAs($this->admin());
        $a->get('/admin/users')->assertOk()->assertSee('Alexander');
        $a->get('/admin/users?q=Alexander')->assertOk()->assertSee('Alexander')->assertDontSee('Dimas Saputra');
        $a->get('/admin/users?role=instructor')->assertOk()->assertSee('Aristoteles')->assertDontSee('Dimas Saputra');
        $a->get('/admin/users/create')->assertOk();
        $a->post('/admin/users', ['name' => 'Baru', 'email' => 'alexander@ruangkelas.test', 'role' => 'student', 'password' => 'rahasia'])->assertSessionHasErrors('email');
        $a->post('/admin/users', ['name' => 'Pengguna Baru', 'email' => 'baru@x.test', 'role' => 'instructor', 'password' => 'rahasia'])->assertRedirect('/admin/users');
        $u = User::where('email', 'baru@x.test')->first();
        $this->assertSame('instructor', $u->role);
        $this->assertNotNull($u->profile);
        $a->get("/admin/users/{$u->id}/edit")->assertOk();
        $a->put("/admin/users/{$u->id}", ['name' => 'Pengguna B', 'email' => 'baru@x.test', 'role' => 'student', 'password' => ''])->assertRedirect('/admin/users');
        $this->assertSame('student', $u->fresh()->role);
        $this->post('/logout');
        $this->post('/login', ['email' => 'baru@x.test', 'password' => 'rahasia'])->assertRedirect('/');   // sandi lama tetap
        $this->post('/logout');

        $admin = User::where('name', 'Admin Uji')->first();
        $b = $this->actingAs($admin);
        $b->delete("/admin/users/{$admin->id}")->assertSessionHas('error');                              // tidak bisa hapus diri sendiri
        $b->put("/admin/users/{$admin->id}", ['name' => 'Admin Uji', 'email' => $admin->email, 'role' => 'student'])->assertSessionHasErrors('role'); // admin terakhir
        $b->delete("/admin/users/{$u->id}")->assertRedirect('/admin/users');
        $this->assertNull(User::find($u->id));
    }

    public function test_pdf_reports(): void
    {
        $class = Classroom::where('code', 'PHP2026')->first();

        $res = $this->actingAs($this->teacher())->get("/pengajar/classrooms/{$class->id}/grades/pdf");
        $res->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $res->getContent());
        $this->actingAs(User::factory()->create(['role' => 'instructor']))->get("/pengajar/classrooms/{$class->id}/grades/pdf")->assertForbidden();

        $res = $this->actingAs($this->student(1))->get("/siswa/classrooms/{$class->id}/grades/pdf");
        $res->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $res->getContent());
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$class->id}/grades/pdf")->assertForbidden();

        $enrollment = Enrollment::where('user_id', $this->student(1)->id)->first();
        $cert = Certificate::create(['enrollment_id' => $enrollment->id, 'certificate_code' => 'RK-TESTPDF1', 'issued_at' => now()]);
        $res = $this->actingAs($this->student(1))->get("/siswa/certificates/{$cert->id}/pdf");
        $res->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $res->getContent());
        $this->actingAs($this->student(2))->get("/siswa/certificates/{$cert->id}/pdf")->assertForbidden();

        $admin = $this->admin();
        foreach (['/admin/laporan/pengguna', '/admin/laporan/ringkasan'] as $url) {
            $res = $this->actingAs($admin)->get($url);
            $res->assertOk()->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $res->getContent());
        }
        $this->actingAs($this->teacher())->get('/admin/laporan/pengguna')->assertForbidden();
    }

    public function test_daily_command_and_schedule(): void
    {
        $class = Classroom::where('code', 'PHP2026')->first();
        $this->assertSame(60, Enrollment::where('user_id', $this->student(1)->id)->value('progress_percent'));

        // pengajar menambah 2 modul: progress siswa jadi basi sampai perintah harian jalan
        Module::create(['course_id' => $class->course_id, 'title' => 'Baru 1', 'content_type' => 'text', 'content' => 'x', 'sort_order' => 6]);
        Module::create(['course_id' => $class->course_id, 'title' => 'Baru 2', 'content_type' => 'text', 'content' => 'x', 'sort_order' => 7]);
        $this->assertSame(60, Enrollment::where('user_id', $this->student(1)->id)->value('progress_percent'));

        $this->artisan('ruangkelas:harian')->assertSuccessful();
        $this->assertSame(43, Enrollment::where('user_id', $this->student(1)->id)->value('progress_percent')); // 3 dari 7 modul

        Artisan::call('schedule:list');
        $this->assertStringContainsString('ruangkelas:harian', Artisan::output());
    }

    public function test_factories_relations_and_validation_language(): void
    {
        foreach ([\App\Models\Category::class, Course::class, Module::class, Classroom::class, Enrollment::class,
                  \App\Models\Quiz::class, Question::class, \App\Models\QuizAttempt::class, Assignment::class,
                  \App\Models\Submission::class, \App\Models\Discussion::class, Certificate::class,
                  \App\Models\Badge::class, \App\Models\Profile::class] as $model) {
            $this->assertNotNull($model::factory()->create()->getKey(), $model);
        }

        // Has-Many-Through: modul milik pengajar melalui kursus
        $this->assertGreaterThan(0, $this->teacher()->modules()->count());

        app()->setLocale('id');
        $message = validator([], ['nama' => 'required'])->errors()->first();
        $this->assertStringContainsString('wajib diisi', $message);
    }
}
