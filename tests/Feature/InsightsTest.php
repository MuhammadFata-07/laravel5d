<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Module;
use App\Models\User;
use Database\Seeders\RuangKelasSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsightsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RuangKelasSeeder::class);
    }

    private function teacher() { return User::where('email', 'aristoteles@ruangkelas.test')->first(); }
    private function student(int $n) { return User::where('email', $n === 1 ? 'alexander@ruangkelas.test' : "siswa$n@ruangkelas.test")->first(); }

    public function test_branding_and_theme_controls(): void
    {
        $this->get('/login')->assertOk()->assertSee('Ruang')->assertSee('data-accent', false)->assertDontSee('Adaptio');
        $this->actingAs($this->teacher())->get('/')->assertOk()
            ->assertSee('Ruang')->assertSee('data-mode="dark"', false)->assertSee('data-accent="rose"', false)
            ->assertSee('sidebar-toggle', false)->assertSee('Analitik')->assertDontSee('Adaptio');
        $this->assertFileExists(public_path('js/theme.js'));
    }

    public function test_seed_accounts(): void
    {
        $this->assertSame('Aristoteles', $this->teacher()->name);
        $this->assertSame('Alexander', $this->student(1)->name);
        $this->post('/login', ['email' => 'alexander@ruangkelas.test', 'password' => 'password'])->assertRedirect('/');
    }

    public function test_instructor_analytics(): void
    {
        $t = $this->actingAs($this->teacher());
        $t->get('/pengajar/analytics')->assertOk()->assertSee('Analitik belajar')->assertSee('PHP Pagi 2026')
            ->assertSee('Siswa yang perlu perhatian')->assertSee('Citra Lestari')->assertSee('chart-progress', false);
        $c = Classroom::where('code', 'UXDASAR')->first();
        $t->get("/pengajar/analytics?classroom={$c->id}")->assertOk()->assertSee('Dimas Saputra');
        $this->actingAs($this->student(1))->get('/pengajar/analytics')->assertForbidden();

        // pengajar tanpa kelas tidak error
        $new = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($new)->get('/pengajar/analytics')->assertOk()->assertSee('Belum ada kelas');
    }

    public function test_gradebook_and_export(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $t = $this->actingAs($this->teacher());

        $t->get("/pengajar/classrooms/{$c->id}")->assertOk()->assertSee('Nilai');
        $t->get("/pengajar/classrooms/{$c->id}/grades")->assertOk()->assertSee('Rekap nilai')->assertSee('Alexander')->assertSee('Tugas 1')->assertSee('Terlambat');
        $csv = $t->get("/pengajar/classrooms/{$c->id}/grades/export");
        $csv->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $body = $csv->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $body);
        $this->assertStringContainsString('Nama;Email;"Progress (%)"', $body);
        $this->assertStringContainsString('Alexander;alexander@ruangkelas.test;60;90', $body);
        $this->assertStringContainsString('Terlambat', $body);

        $other = User::factory()->create(['role' => 'instructor']);
        $this->actingAs($other)->get("/pengajar/classrooms/{$c->id}/grades")->assertForbidden();
        $this->actingAs($other)->get("/pengajar/classrooms/{$c->id}/grades/export")->assertForbidden();
    }

    public function test_student_grades_page(): void
    {
        $c = Classroom::where('code', 'PHP2026')->first();
        $this->actingAs($this->student(1))->get("/siswa/classrooms/{$c->id}/grades")->assertOk()
            ->assertSee('Bagus! Tambahkan validasi')->assertSee('90/100')->assertSee('Kuis Variabel dan Tipe Data')->assertSee('Lulus');
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$c->id}/grades")->assertForbidden();
    }

    public function test_deadline_reminders(): void
    {
        // Alexander sudah mengirim Tugas 1 & belum Tugas 2/3: hanya yang jatuh tempo <= 7 hari muncul
        $this->actingAs($this->student(1))->get('/')->assertOk()
            ->assertSee('Tenggat terdekat')->assertSee('Tugas 3: Fungsi Sederhana');
        // Citra belum mengirim apa pun: tugas 1 sudah lewat tenggat -> ditandai
        $this->actingAs($this->student(3))->get('/')->assertOk()->assertSee('Tugas 1: Program Hitung Luas')->assertSee('Lewat');
        // pengajar melihat daftar menunggu penilaian
        $this->actingAs($this->teacher())->get('/')->assertOk()->assertSee('Menunggu penilaian')->assertSee('Bima Pratama');
    }

    public function test_search(): void
    {
        $t = $this->actingAs($this->teacher());
        $t->get('/pengajar/courses?q=UI')->assertOk()->assertSee('Dasar UI/UX')->assertDontSee('Dasar PHP dan Laravel');
        $t->get('/pengajar/courses?q=zzz')->assertOk()->assertDontSee('Dasar UI/UX');
        $t->get('/pengajar/classrooms?q=Pagi')->assertOk()->assertSee('PHP Pagi 2026')->assertDontSee('UI/UX Dasar A');
        $t->get('/pengajar/classrooms?q=Laravel')->assertOk()->assertSee('PHP Pagi 2026'); // cocok lewat judul kursus
        $s = $this->actingAs($this->student(1));
        $s->get('/siswa/classrooms?q=Pagi')->assertOk()->assertSee('PHP Pagi 2026');
        $s->get('/siswa/classrooms?q=zzz')->assertOk()->assertSee('Tidak ada kelas yang cocok');
    }

    public function test_youtube_embed(): void
    {
        $c = Classroom::where('code', 'UXDASAR')->first();
        $video = Module::where('content_type', 'video')->first();
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$c->id}/modules/{$video->id}")->assertOk()
            ->assertSee('youtube-nocookie.com/embed/aqz-KE-bpKQ', false);
        $video->update(['content_url' => 'https://vimeo.com/123']);
        $this->actingAs($this->student(4))->get("/siswa/classrooms/{$c->id}/modules/{$video->id}")->assertOk()
            ->assertSee('Buka video')->assertDontSee('youtube-nocookie');
    }
}
