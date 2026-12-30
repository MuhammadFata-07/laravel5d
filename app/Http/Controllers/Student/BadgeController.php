<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;

class BadgeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $points = $user->profile->total_points ?? 0;

        $badges = Badge::orderBy('points_required')->get();
        $earned = DB::table('badge_user')->where('user_id', $user->id)->pluck('earned_at', 'badge_id');
        $next = $badges->first(fn ($b) => $b->points_required > $points);

        $leaders = Profile::with('user')
            ->whereHas('user', fn ($q) => $q->where('role', 'student'))
            ->orderByDesc('total_points')
            ->take(5)
            ->get();

        return view('student.badges.index', compact('points', 'badges', 'earned', 'next', 'leaders'));
    }
}
