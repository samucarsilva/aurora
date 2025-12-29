<?php

namespace App\Http\Controllers;

use App\Http\Requests\CertificateRequest;
use App\Models\Aurora;
use App\Models\Certificate;
use App\Models\Course;

use Barryvdh\DomPDF\Facade\Pdf as PDF;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CertificateController extends Controller
{

    /**
     * Show certificate verification form.
     */

    public function show(): View
    {
        return view('verify');
    }

    /**
     * Verify certificate code and display result.
     */

    public function verify(CertificateRequest $request): View
    {
        $certificate = Certificate::where('unique_code', $request->input('certificate_code'))
            ->with('user', 'course')
            ->first();

        if (!$certificate) {
            return view('verify')
                ->with('error', trans('messages.certificate-not-found'));
        }

        return view('verify', compact('certificate'));
    }

    /**
     * Download certificate PDF for authenticated user.
     */

    public function download(Course $course): Response
    {
        $user = Auth::user();

        $certificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->firstOrFail();

        $settings = $this->getSettings();

        $data = [
            'user' => $user,
            'course' => $course,
            'date' => $certificate->issued_at,
            'certificate_code' => $certificate->unique_code,
            'platform_name' => $settings['site_name'],
        ];

        $pdf = PDF::loadView('aurora.templates.certificate', compact('data'));

        return $pdf->download("{$user->username}-{$course->slug}-certificate.pdf");
    }

    /**
     * Get cached platform settings.
     */

    private function getSettings(): array
    {
        $dbSettings = cache()->remember('platform_settings', 3600, function () {
            return Aurora::pluck('value', 'key')->all();
        });

        return array_merge([
            'site_name' => config('app.name', trans('aurora.platform.name')),
            'logo_path' => null,
        ], $dbSettings);
    }

}