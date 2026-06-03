<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ResumeRenderController extends Controller
{
    /**
     * =========================
     * RESUME PREVIEW
     * =========================
     */
    public function preview()
    {
        $user = Auth::user();

        // Get selected template (fallback: classic)
        $template = $user->resume_template ?? 'classic';

        // Safety check (prevents invalid template crash)
        $allowedTemplates = ['classic', 'modern', 'minimal'];

        if (!in_array($template, $allowedTemplates)) {
            $template = 'classic';
        }

        return view("student.resume.templates.$template", compact('user'));
    }

    /**
     * =========================
     * RESUME DOWNLOAD (PDF)
     * =========================
     */
    public function download()
    {
        $user = Auth::user();

        // Get selected template (fallback: classic)
        $template = $user->resume_template ?? 'classic';

        // Safety check
        $allowedTemplates = ['classic', 'modern', 'minimal'];

        if (!in_array($template, $allowedTemplates)) {
            $template = 'classic';
        }

        // Load the correct Blade template
        $pdf = Pdf::loadView(
            "student.resume.templates.$template",
            compact('user')
        );

        // Optional: improve PDF rendering quality
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download("resume_{$user->name}.pdf");
    }
}