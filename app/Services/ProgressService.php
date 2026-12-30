<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProgressService
{
    /**
     * Hitung ulang progress siswa di sebuah kelas (modul selesai dibanding total modul kursus).
     * Saat mencapai 100% untuk pertama kali: terbitkan sertifikat dan beri 50 poin.
     */
    public static function refresh(User $user, Classroom $classroom): int
    {
        $moduleIds = $classroom->course->modules()->pluck('id');
        $total = $moduleIds->count();

        $done = DB::table('module_user')
            ->where('user_id', $user->id)
            ->whereIn('module_id', $moduleIds)
            ->count();

        $percent = $total > 0 ? (int) round($done / $total * 100) : 0;

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('classroom_id', $classroom->id)
            ->first();

        if (! $enrollment) {
            return $percent;
        }

        $enrollment->progress_percent = $percent;

        if ($percent === 100) {
            $enrollment->status = 'completed';
            $enrollment->completed_at = $enrollment->completed_at ?? now();
        } else {
            $enrollment->status = 'active';
            $enrollment->completed_at = null;
        }

        $enrollment->save();

        if ($percent === 100 && ! $enrollment->certificate()->exists()) {
            do {
                $code = 'RK-' . strtoupper(Str::random(8));
            } while (\App\Models\Certificate::where('certificate_code', $code)->exists());

            $enrollment->certificate()->create(['certificate_code' => $code, 'issued_at' => now()]);
            PointsService::award($user, 50);
        }

        return $percent;
    }
}
