<?php

namespace App\Console\Commands;

use App\Models\Assignment;
use App\Models\Enrollment;
use App\Services\ProgressService;
use Illuminate\Console\Command;

class DailyMaintenance extends Command
{
    protected $signature = 'ruangkelas:harian';

    protected $description = 'Sinkronkan progress semua siswa (modul bisa bertambah/berkurang) dan ringkas tugas yang lewat tenggat';

    public function handle(): int
    {
        $checked = 0;
        $changed = 0;

        Enrollment::with(['user', 'classroom.course'])->chunkById(100, function ($enrollments) use (&$checked, &$changed) {
            foreach ($enrollments as $enrollment) {
                $before = $enrollment->progress_percent;
                $after = ProgressService::refresh($enrollment->user, $enrollment->classroom);

                $checked++;
                if ($before !== $after) {
                    $changed++;
                }
            }
        });

        $overdue = Assignment::whereNotNull('due_at')->where('due_at', '<', now())->count();

        $this->info("Progress dicek untuk {$checked} keanggotaan kelas, {$changed} berubah.");
        $this->info("Tugas yang sudah lewat tenggat: {$overdue}.");

        return self::SUCCESS;
    }
}
