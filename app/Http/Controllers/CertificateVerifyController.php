<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class CertificateVerifyController extends Controller
{
    public function show(string $code)
    {
        $certificate = Certificate::where('certificate_code', strtoupper($code))
            ->with('enrollment.user', 'enrollment.classroom.course')
            ->first();

        return view('certificate.verify', compact('certificate', 'code'));
    }
}
