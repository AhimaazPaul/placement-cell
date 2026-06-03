<?php

namespace App\Http\Controllers;


use App\Models\ResumeTemplate;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PROFILE PAGE
    |--------------------------------------------------------------------------
    */
    public function show()
    {
        $certificates = Certificate::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.profile.show', compact('certificates'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PROFILE
    |--------------------------------------------------------------------------
    */
    public function edit()
    {
        return view('student.profile.edit');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFILE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request)
    {
        $user = auth()->user();
        

        $request->validate([

            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'address' => 'nullable|string',

            'college' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:50',
            'cgpa' => 'nullable|string|max:20',

            'skills' => 'nullable|string',
            'soft_skills' => 'nullable|string',

            'github' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'portfolio' => 'nullable|string|max:255',

            /*
            |--------------------------------------------------------------------------
            | NEW RESUME BUILDER FIELDS
            |--------------------------------------------------------------------------
            */
            'career_objective' => 'nullable|string',
            'projects' => 'nullable|string',
            'achievements' => 'nullable|string',
            'languages' => 'nullable|string',
            'hobbies' => 'nullable|string',

            /*
            |--------------------------------------------------------------------------
            | PROFILE PHOTO
            |--------------------------------------------------------------------------
            */
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            /*
            |--------------------------------------------------------------------------
            | RESUME UPLOAD
            |--------------------------------------------------------------------------
            */
            'resume' => 'nullable|mimes:pdf,doc,docx|max:5120',

        ]);

        /*
        |--------------------------------------------------------------------------
        | PROFILE PHOTO
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('profile_photo')) {

            if (
                $user->profile_photo &&
                Storage::disk('public')->exists($user->profile_photo)
            ) {

                Storage::disk('public')->delete($user->profile_photo);
            }

            $photoPath = $request->file('profile_photo')
                ->store('profile_photos', 'public');

            $user->profile_photo = $photoPath;
        }

        /*
        |--------------------------------------------------------------------------
        | RESUME UPLOAD
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('resume')) {

            if (
                $user->resume &&
                Storage::disk('public')->exists($user->resume)
            ) {

                Storage::disk('public')->delete($user->resume);
            }

            $resumePath = $request->file('resume')
                ->store('resumes', 'public');

            $user->resume = $resumePath;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE USER DATA
        |--------------------------------------------------------------------------
        */
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->dob = $request->dob;
        $user->address = $request->address;

        $user->college = $request->college;
        $user->department = $request->department;
        $user->year = $request->year;
        $user->cgpa = $request->cgpa;

        $user->skills = $request->skills;
        $user->soft_skills = $request->soft_skills;

        $user->github = $request->github;
        $user->linkedin = $request->linkedin;
        $user->portfolio = $request->portfolio;

        /*
        |--------------------------------------------------------------------------
        | NEW RESUME BUILDER DATA
        |--------------------------------------------------------------------------
        */
        $user->career_objective = $request->career_objective;
        $user->projects = $request->projects;
        $user->achievements = $request->achievements;
        $user->languages = $request->languages;
        $user->hobbies = $request->hobbies;

        
        $user->save();

        return redirect('/student/profile')
            ->with('success', 'Profile updated successfully!');
    }

    public function autoSave(Request $request)
{
    $user = auth()->user();

    $user->fill($request->only([

        'name',
        'phone',
        'dob',
        'address',
        'college',
        'department',
        'year',
        'cgpa',
        'skills',
        'soft_skills',
        'github',
        'linkedin',
        'portfolio',
        'career_objective',
        'projects',
        'achievements',
        'languages',
        'hobbies',

    ]));

    $user->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Auto-saved successfully'
    ]);
}


public function previewResume()
{
    $user = auth()->user();

    $certificates = Certificate::where('user_id', $user->id)
        ->where('status', 'approved')
        ->get();

    $template = $user->resume_template_slug ?? 'modern';

    return view('student.resume.preview', compact(
        'user',
        'certificates',
        'template'
    ));
}
    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD GENERATED RESUME PDF
    |--------------------------------------------------------------------------
    */
    

public function downloadResume()
{
    $user = auth()->user();

    $certificates = Certificate::where('user_id', $user->id)
        ->where('status', 'approved')
        ->latest()
        ->get();

    // get selected template
    $templateSlug = $user->resume_template_slug ?? 'modern';

    // fallback safety
    $templateView = 'student.resume.templates.' . $templateSlug;

    if (!view()->exists($templateView)) {
        $templateView = 'student.resume.templates.modern';
    }

    $pdf = Pdf::loadView($templateView, [
        'user' => $user,
        'certificates' => $certificates
    ]);

    return $pdf->download($user->name . '_Resume.pdf');
}

    /*
    |--------------------------------------------------------------------------
    | UPLOAD CERTIFICATE
    |--------------------------------------------------------------------------
    */
    public function uploadCertificate(Request $request)
    {
        $request->validate([

            'title' => 'required|string|max:255',

            'file' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',

        ]);

        $filePath = $request->file('file')
            ->store('certificates', 'public');

        Certificate::create([

            'user_id' => auth()->id(),

            'title' => $request->title,

            'file_path' => $filePath,

            'status' => 'pending',

        ]);

        return redirect()->back()
            ->with('success', 'Certificate uploaded successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE CERTIFICATE
    |--------------------------------------------------------------------------
    */
    public function deleteCertificate($id)
    {
        $certificate = Certificate::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (Storage::disk('public')->exists($certificate->file_path)) {

            Storage::disk('public')->delete($certificate->file_path);
        }

        $certificate->delete();

        return redirect()->back()
            ->with('success', 'Certificate deleted successfully!');
    }
}