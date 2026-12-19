<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PointsService
{
    /**
     * Tambah poin ke profil siswa, lalu berikan badge yang syarat poinnya sudah terpenuhi.
     */
    public static function award(User $user, int $points): void
    {
        if ($points <= 0) {
            return;
        }

        $profile = $user->profile ?? $user->profile()->create();
        $profile->increment('total_points', $points);

        $owned = DB::table('badge_user')->where('user_id', $user->id)->pluck('badge_id');

        Badge::where('points_required', '<=', $profile->total_points)
            ->whereNotIn('id', $owned)
            ->get()
            ->each(fn (Badge $badge) => DB::table('badge_user')->insert([
                'user_id' => $user->id,
                'badge_id' => $badge->id,
                'earned_at' => now(),
            ]));
    }
}
