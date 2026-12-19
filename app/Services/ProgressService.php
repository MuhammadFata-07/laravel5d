<?php

namespace App\Services;

use App\Models\Classroom;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    /**
     * Hitung ulang progress siswa di sebuah kelas
     * (modul selesai dibanding total modul kursus), lalu simpan ke enrollments.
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

        if ($enrollment) {
            $enrollment->progress_percent = $percent;

            if ($percent === 100) {
                $enrollment->status = 'completed';
                $enrollment->completed_at = $enrollment->completed_at ?? now();
            } else {
                $enrollment->status = 'active';
                $enrollment->completed_at = null;
            }

            $enrollment->save();
        }

        return $percent;
    }
}
