<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ResumeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\InterviewFeedbackController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\SavedJobController;
use App\Http\Controllers\CertificateController;

use App\Http\Controllers\Auth\QuickPasswordResetController;

use App\Http\Controllers\MockTestController;
use App\Http\Controllers\AdminMockTestController;

use App\Models\User;
use App\Models\Company;
use App\Models\JobPosting;
use App\Models\Application;
use App\Models\Interview;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| STUDENT DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', function () {

    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    return view('admin.dashboard', [

        'students' => User::where('role', 'student')->count(),
        'companies' => Company::count(),
        'jobs' => JobPosting::count(),
        'applications' => Application::count(),
        'selected' => Application::where('status', 'selected')->count(),
        'rejected' => Application::where('status', 'rejected')->count(),
        'interviews' => Interview::count(),

        'recentApplications' => Application::with([
            'user',
            'jobPosting.company'
        ])->latest()->take(5)->get(),

        'recentInterviews' => Interview::with([
            'application.user',
            'application.jobPosting.company'
        ])->latest()->take(5)->get(),
    ]);

})->middleware('auth');

/*
|--------------------------------------------------------------------------
| COMPANY MODULE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/companies', [CompanyController::class, 'index']);
    Route::get('/admin/companies/create', [CompanyController::class, 'create']);
    Route::post('/admin/companies/store', [CompanyController::class, 'store']);
    Route::get('/admin/companies/edit/{id}', [CompanyController::class, 'edit']);
    Route::post('/admin/companies/update/{id}', [CompanyController::class, 'update']);
    Route::post('/admin/companies/delete/{id}', [CompanyController::class, 'destroy']);
     /*
 |--------------------------------------------------------------------------
 | RESUME BUILDER MODULE
 |--------------------------------------------------------------------------
 */

Route::get('/student/resume/builder', [ResumeController::class, 'builder']);

    Route::post('/student/resume/template', [ResumeController::class, 'saveTemplate']);

    Route::post('/student/resume/education/save', [ResumeController::class, 'saveEducation']);

    Route::post('/student/resume/experience/save', [ResumeController::class, 'saveExperience']);

    Route::post('/student/resume/certification/save', [ResumeController::class, 'saveCertification']);

    Route::get('/student/resume/preview', [ResumeController::class, 'preview']);

});

/*
|--------------------------------------------------------------------------
| JOB MODULE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/jobs/create', [JobPostingController::class, 'create']);
    Route::post('/admin/jobs/store', [JobPostingController::class, 'store']);
    Route::get('/admin/jobs', [JobPostingController::class, 'adminIndex']);

});

/*
|--------------------------------------------------------------------------
| STUDENT JOBS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/student/jobs', [JobPostingController::class, 'index']);

});

/*
|--------------------------------------------------------------------------
| APPLICATION SYSTEM
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/apply/{id}', [ApplicationController::class, 'apply']);
    Route::post('/student/application/{id}/withdraw', [ApplicationController::class, 'withdraw']);
    Route::get('/student/applications', [ApplicationController::class, 'myApplications']);

});

/*
|--------------------------------------------------------------------------
| ADMIN APPLICATIONS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/applications', [ApplicationController::class, 'adminIndex']);
    Route::post('/admin/applications/update/{id}', [ApplicationController::class, 'updateStatus']);

});

/*
|--------------------------------------------------------------------------
| SAVED JOBS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/save-job/{id}', [SavedJobController::class, 'toggle']);
    Route::get('/student/saved-jobs', [SavedJobController::class, 'index']);

});

/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

Route::get('/student/notifications', [NotificationController::class, 'index'])
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| INTERVIEWS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/interview/create/{id}', [InterviewController::class, 'create']);
    Route::post('/admin/interview/store', [InterviewController::class, 'store']);
    Route::get('/admin/interviews', [InterviewController::class, 'index']);
    Route::get('/admin/interview/{id}/feedback', [InterviewFeedbackController::class, 'create']);
    Route::post('/admin/interview/{id}/feedback/store', [InterviewFeedbackController::class, 'store']);

});

/*
|--------------------------------------------------------------------------
| STUDENT INTERVIEWS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/student/interviews', [InterviewController::class, 'myInterviews']);

});

/*
|--------------------------------------------------------------------------
| SHORTLISTED
|--------------------------------------------------------------------------
*/

Route::get('/admin/shortlisted', function () {

    if (auth()->user()->role !== 'admin') {
        abort(403);
    }

    $applications = Application::with(['user','jobPosting.company'])
        ->where('status', 'selected')
        ->latest()
        ->get();

    return view('admin.applications.shortlisted', compact('applications'));

})->middleware('auth');

/*
|--------------------------------------------------------------------------
| STUDENT PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/student/profile', [StudentProfileController::class, 'show']);

    Route::get('/student/profile/edit', [StudentProfileController::class, 'edit']);

    Route::post('/student/profile/update', [StudentProfileController::class, 'update']);

    Route::post('/student/profile/autosave', [StudentProfileController::class, 'autoSave']);

    /*
    |--------------------------------------------------------------------------
    | RESUME BUILDER
    |--------------------------------------------------------------------------
    */

    Route::get('/student/resume/preview', [StudentProfileController::class, 'previewResume']);

    Route::get(
        '/student/resume/download',
        [StudentProfileController::class, 'downloadResume']
    );

    /*
    |--------------------------------------------------------------------------
    | CERTIFICATES
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/student/certificates',
        [StudentProfileController::class, 'uploadCertificate']
    );

    Route::delete(
        '/student/certificates/{id}',
        [StudentProfileController::class, 'deleteCertificate']
    );

});

/*
|--------------------------------------------------------------------------
| STUDENT ANALYTICS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/student/analytics', function () {

        $analytics = auth()->user()->skillAnalytics;

        $skills = [
            'Aptitude' => $analytics->aptitude_score ?? 0,
            'Programming' => $analytics->programming_score ?? 0,
            'Communication' => $analytics->communication_score ?? 0,
            'Logical Reasoning' => $analytics->logical_score ?? 0,
        ];

        $jobScore = round(array_sum($skills) / count($skills));

        $attempts = \App\Models\TestAttempt::where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get()
            ->reverse();

        $labels = [];
        $scores = [];

        foreach ($attempts as $attempt) {
            $labels[] = 'Test '.$attempt->mock_test_id;
            $scores[] = $attempt->score_percentage ?? 0;
        }

        return view('student.analytics.index', compact(
            'analytics',
            'skills',
            'jobScore',
            'labels',
            'scores'
        ));

    });

    // ✅ ADDED ADMIN ANALYTICS (FIX FOR YOUR 404)
    Route::get('/admin/analytics', function () {

        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $students = User::where('role', 'student')->count();
        $applications = Application::count();
        $selected = Application::where('status', 'selected')->count();
        $rejected = Application::where('status', 'rejected')->count();
        $interviews = Interview::count();

        return view('admin.analytics.index', compact(
            'students',
            'applications',
            'selected',
            'rejected',
            'interviews'
        ));

    })->middleware('auth');

});

/*
|--------------------------------------------------------------------------
| MOCK TEST SYSTEM
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/student/tests', [MockTestController::class, 'index']);
    Route::get('/student/test/{id}/start', [MockTestController::class, 'start']);
    Route::post('/student/test/{id}/begin', [MockTestController::class, 'begin']);
    Route::get('/student/test/{id}/question', [MockTestController::class, 'question']);
    Route::post('/student/test/{id}/submit', [MockTestController::class, 'submit']);
    Route::get('/student/test/{id}/finish', [MockTestController::class, 'finish']);

});

/*
|--------------------------------------------------------------------------
| ADMIN TEST BUILDER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/tests', [AdminMockTestController::class, 'index']);
    Route::get('/admin/tests/create', [AdminMockTestController::class, 'create']);
    Route::post('/admin/tests/store', [AdminMockTestController::class, 'store']);
    Route::get('/admin/tests/{id}/edit', [AdminMockTestController::class, 'edit']);
    Route::post('/admin/tests/{id}/update', [AdminMockTestController::class, 'update']);
    Route::post('/admin/tests/{id}/delete', [AdminMockTestController::class, 'destroy']);
    Route::get('/admin/tests/{id}/questions', [AdminMockTestController::class, 'questions']);
    Route::post('/admin/tests/{id}/questions/store', [AdminMockTestController::class, 'storeQuestion']);

});

/*
|--------------------------------------------------------------------------
| ADMIN CERTIFICATE VERIFICATION
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/admin/certificates', [CertificateController::class, 'index']);
    Route::post('/admin/certificates/{id}/approve', [CertificateController::class, 'approve']);
    Route::post('/admin/certificates/{id}/reject', [CertificateController::class, 'reject']);

});

/*
|--------------------------------------------------------------------------
| QUICK PASSWORD RESET
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/quick-reset-password', [QuickPasswordResetController::class, 'show'])
        ->name('quick.password.request');

    Route::post('/quick-reset-password', [QuickPasswordResetController::class, 'reset'])
        ->name('quick.password.reset');

});

/*
|--------------------------------------------------------------------------
| DEFAULT DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';