<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\RuangKelasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RuangKelasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RuangKelasSeeder::class);
    }

    private function teacher() { return User::where('email', 'aristoteles@ruangkelas.test')->first(); }
    private function student(int $n) { return User::where('email', $n === 1 ? "alexander@ruangkelas.test" : "siswa$n@ruangkelas.test")->first(); }

    public function test_guest_redirected_and_auth_pages(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_login_register_logout(): void
    {
        $this->post('/login', ['email' => 'aristoteles@ruangkelas.test', 'password' => 'password'])->assertRedirect('/');
        $this->post('/logout')->assertRedirect('/login');
        $this->post('/login', ['email' => 'aristoteles@ruangkelas.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/register', ['name' => 'Baru', 'email' => 'baru@x.test', 'password' => 'rahasia', 'password_confirmation' => 'rahasia', 'role' => 'student'])->assertRedirect('/');
        $this->assertDatabaseHas('profiles', ['user_id' => User::where('email', 'baru@x.test')->value('id')]);
    }

    public function test_dashboards(): void
    {
        $this->actingAs($this->teacher())->get('/')->assertOk()->assertSee('Perlu dinilai')->assertSee('PHP Pagi 2026');
        $this->actingAs($this->student(1))->get('/')->assertOk()->assertSee('Rata-rata progress')->assertSee('60%');
        $this->actingAs(User::factory()->create(['role' => 'student']))->get('/')->assertOk();
    }

    public function test_role_protection(): void
    {
        $this->actingAs($this->student(1))->get('/pengajar/courses')->assertForbidden();
        $this->actingAs($this->student(1))->get('/pengajar/classrooms')->assertForbidden();
        $this->actingAs($this->teacher())->get('/siswa/classrooms')->assertForbidden();
    }

    public function test_instructor_catalog_crud(): void
    {
        $t = $this->actingAs($this->teacher());

        $t->get('/pengajar/categories')->assertOk()->assertSee('Pemrograman');
        $t->post('/pengajar/categories', ['name' => 'Data Science'])->assertRedirect('/pengajar/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'data-science']);
        $t->post('/pengajar/categories', ['name' => 'Data Science'])->assertSessionHasErrors('slug');
        $cat = Category::where('slug', 'data-science')->first();
        $t->get("/pengajar/categories/{$cat->id}/edit")->assertOk();
        $t->put("/pengajar/categories/{$cat->id}", ['name' => 'Sains Data'])->assertRedirect();
        $t->delete("/pengajar/categories/{$cat->id}")->assertRedirect();

        $t->get('/pengajar/courses')->assertOk()->assertSee('Dasar PHP dan Laravel');
        $t->get('/pengajar/courses/create')->assertOk();
        $t->post('/pengajar/courses', ['title' => 'Kursus Baru', 'category_id' => 1, 'is_published' => 1])->assertRedirect();
        $course = Course::where('title', 'Kursus Baru')->first();
        $this->assertSame($this->teacher()->id, $course->instructor_id);
        $t->get("/pengajar/courses/{$course->id}")->assertOk();
        $t->get("/pengajar/courses/{$course->id}/edit")->assertOk();
        $t->put("/pengajar/courses/{$course->id}", ['title' => 'Kursus Baru 2', 'category_id' => 1])->assertRedirect();
        $this->assertFalse($course->fresh()->is_published);

        $t->get("/pengajar/courses/{$course->id}/modules/create")->assertOk();
        $t->post("/pengajar/courses/{$course->id}/modules", ['title' => 'M1', 'content_type' => 'text'])->assertSessionHasErrors('content');
        $t->post("/pengajar/courses/{$course->id}/modules", ['title' => 'M1', 'content_type' => 'text', 'content' => 'isi'])->assertRedirect();
        $t->post("/pengajar/courses/{$course->id}/modules", ['title' => 'M2', 'content_type' => 'video', 'content_url' => 'https://x.test/v'])->assertRedirect();
        $this->assertSame([1, 2], $course->modules()->pluck('sort_order')->all());
        $m = $course->modules()->first();
        $t->get("/pengajar/courses/{$course->id}/modules/{$m->id}/edit")->assertOk();
        $t->put("/pengajar/courses/{$course->id}/modules/{$m->id}", ['title' => 'M1b', 'content_type' => 'pdf', 'content_url' => 'https://x.test/a.pdf'])->assertRedirect();
        $this->assertNull($m->fresh()->content);
        $t->delete("/pengajar/courses/{$course->id}/modules/{$m->id}")->assertRedirect();

        // kursus milik pengajar lain tidak boleh disentuh
        $other = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($other)->get("/pengajar/courses/{$course->id}")->assertForbidden();
        $this->actingAs($other)->post("/pengajar/courses/{$course->id}/modules", ['title' => 'x', 'content_type' => 'text', 'content' => 'x'])->assertForbidden();

        $this->actingAs($this->teacher())->delete("/pengajar/courses/{$course->id}")->assertRedirect('/pengajar/courses');
    }

    public function test_instructor_classrooms(): void
    {
        $t = $this->actingAs($this->teacher());
        $c = Classroom::where('code', 'PHP2026')->first();

        $t->get('/pengajar/classrooms')->assertOk()->assertSee('PHP2026');
        $t->get("/pengajar/classrooms/{$c->id}")->assertOk()->assertSee('Alexander')->assertSee('60%');
        $t->get('/pengajar/classrooms/create')->assertOk();
        $unpub = Course::create(['instructor_id' => $this->teacher()->id, 'category_id' => 1, 'title' => 'Draf', 'is_published' => false]);
        $t->post('/pengajar/classrooms', ['course_id' => $unpub->id, 'name' => 'X'])->assertSessionHasErrors('course_id');
        $t->post('/pengajar/classrooms', ['course_id' => 1, 'name' => 'Kelas Baru'])->assertRedirect();
        $new = Classroom::where('name', 'Kelas Baru')->first();
        $this->assertSame(6, strlen($new->code));
        $old = $new->code;
        $t->post("/pengajar/classrooms/{$new->id}/code")->assertRedirect();
        $this->assertNotSame($old, $new->fresh()->code);
        $t->get("/pengajar/classrooms/{$new->id}/edit")->assertOk();
        $t->put("/pengajar/classrooms/{$new->id}", ['name' => 'Kelas Baru B'])->assertRedirect();
        $this->assertFalse($new->fresh()->is_active);
        $t->delete("/pengajar/classrooms/{$c->id}/students/" . $this->student(3)->id)->assertRedirect();
        $this->assertDatabaseMissing('enrollments', ['user_id' => $this->student(3)->id, 'classroom_id' => $c->id]);
        $t->delete("/pengajar/classrooms/{$new->id}")->assertRedirect('/pengajar/classrooms');

        $outsider = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($outsider)->get("/pengajar/classrooms/{$c->id}")->assertForbidden();
    }

    public function test_student_join_and_progress(): void
    {
        $s4 = $this->student(4);
        $c = Classroom::where('code', 'PHP2026')->first();

        $this->actingAs($s4)->get('/siswa/classrooms')->assertOk()->assertSee('UI/UX Dasar A');
        $this->actingAs($s4)->get("/siswa/classrooms/{$c->id}")->assertForbidden();
        $this->actingAs($s4)->post('/siswa/classrooms/join', ['code' => 'SALAH1'])->assertSessionHasErrors('code');
        $this->actingAs($s4)->post('/siswa/classrooms/join', ['code' => ' php2026 '])->assertRedirect("/siswa/classrooms/{$c->id}");
        $this->actingAs($s4)->post('/siswa/classrooms/join', ['code' => 'PHP2026'])->assertRedirect();
        $this->assertSame(1, Enrollment::where('user_id', $s4->id)->where('classroom_id', $c->id)->count());

        $this->actingAs($s4)->get("/siswa/classrooms/{$c->id}")->assertOk()->assertSee('Pengenalan PHP')->assertSee('Materi');
        $m = $c->course->modules[0];
        $this->actingAs($s4)->get("/siswa/classrooms/{$c->id}/modules/{$m->id}")->assertOk();
        $this->actingAs($s4)->post("/siswa/classrooms/{$c->id}/modules/{$m->id}/toggle")->assertRedirect();
        $this->assertSame(20, Enrollment::where('user_id', $s4->id)->where('classroom_id', $c->id)->value('progress_percent'));
        foreach ($c->course->modules->skip(1) as $mod) {
            $this->actingAs($s4)->post("/siswa/classrooms/{$c->id}/modules/{$mod->id}/toggle");
        }
        $e = Enrollment::where('user_id', $s4->id)->where('classroom_id', $c->id)->first();
        $this->assertSame(100, $e->progress_percent);
        $this->assertSame('completed', $e->status);
        $this->actingAs($s4)->post("/siswa/classrooms/{$c->id}/modules/{$m->id}/toggle");
        $this->assertSame(80, $e->fresh()->progress_percent);
        $this->assertSame('active', $e->fresh()->status);

        $otherModule = Module::where('course_id', '!=', $c->course_id)->first();
        $this->actingAs($s4)->get("/siswa/classrooms/{$c->id}/modules/{$otherModule->id}")->assertNotFound();

        $this->actingAs($s4)->delete("/siswa/classrooms/{$c->id}")->assertRedirect('/siswa/classrooms');
    }
}
