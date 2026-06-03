<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\ResumeTemplate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\StudentCertification;

class ResumeController extends Controller
{
    // =========================
    // SHOW RESUME BUILDER PAGE
    // =========================
    public function builder()
    {
        $user = Auth::user();

        return view('student.resume.builder', [
            'templates' => ResumeTemplate::where('is_active', 1)->get(),
            'educations' => Education::where('user_id', $user->id)->get(),
            'experiences' => Experience::where('user_id', $user->id)->get(),
            'certifications' => StudentCertification::where('user_id', $user->id)->get(),
        ]);
    }

    // =========================
    // SAVE TEMPLATE SELECTION
    // =========================
    public function saveTemplate(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:resume_templates,id'
        ]);

        $user = Auth::user();
        $user->resume_template_id = $request->template_id;
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Template selected'
        ]);
    }

    // =========================
    // AUTO SAVE EDUCATION
    // =========================
    public function saveEducation(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'id' => 'nullable|exists:educations,id',
            'institution' => 'required|string',
            'degree' => 'required|string',
            'start_year' => 'nullable|string',
            'end_year' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        $data['user_id'] = $user->id;

        Education::updateOrCreate(
            ['id' => $request->id],
            $data
        );

        return response()->json(['status' => 'success']);
    }

    // =========================
    // AUTO SAVE EXPERIENCE
    // =========================
    public function saveExperience(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'id' => 'nullable|exists:experiences,id',
            'company' => 'required|string',
            'role' => 'required|string',
            'start_date' => 'nullable|string',
            'end_date' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        $data['user_id'] = $user->id;

        Experience::updateOrCreate(
            ['id' => $request->id],
            $data
        );

        return response()->json(['status' => 'success']);
    }

    // =========================
    // AUTO SAVE CERTIFICATIONS
    // =========================
    public function saveCertification(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'id' => 'nullable|exists:student_certifications,id',
            'name' => 'required|string',
            'issued_by' => 'nullable|string',
            'year' => 'nullable|string'
        ]);

        $data['user_id'] = $user->id;

        StudentCertification::updateOrCreate(
            ['id' => $request->id],
            $data
        );

        return response()->json(['status' => 'success']);
    }

    // =========================
    // RESUME PREVIEW PAGE
    // =========================
    public function preview()
    {
        $user = Auth::user();

        return view('student.resume.preview', [
            'user' => $user,
            'template' => ResumeTemplate::find($user->resume_template_id),
            'educations' => Education::where('user_id', $user->id)->get(),
            'experiences' => Experience::where('user_id', $user->id)->get(),
            'certifications' => StudentCertification::where('user_id', $user->id)->get(),
        ]);
    }
}