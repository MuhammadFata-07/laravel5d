<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use Illuminate\Support\Facades\Storage;

class SubmissionFileController extends Controller
{
    public function download(Submission $submission)
    {
        $user = auth()->user();
        $teacherId = $submission->assignment->classroom->teacher_id;

        abort_unless($user->id === $submission->user_id || $user->id === $teacherId, 403);
        abort_unless($submission->file_path && Storage::disk('local')->exists($submission->file_path), 404);

        return Storage::disk('local')->download($submission->file_path, $submission->file_name);
    }
}
