<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application;
use App\Models\Interview;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ================= APPLICATION STATS (OPTIMIZED: single query) =================
        $applicationStats = Application::where('user_id', $user->id)
            ->selectRaw("
                COUNT(*) as total,
                SUM(status = 'selected') as selected,
                SUM(status = 'rejected') as rejected,
                SUM(status = 'applied') as pending
            ")
            ->first();

        // ================= RECENT APPLICATIONS (EAGER LOADING ONLY ONCE) =================
        $applications = Application::with(['jobPosting.company'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // ================= INTERVIEWS (OPTIMIZED RELATION QUERY) =================
        $interviews = Interview::with(['application.jobPosting.company'])
            ->whereHas('application', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        $totalInterviews = $interviews->count();

        // ================= PROFILE COMPLETION =================
        $profileCompletion = $this->calculateProfileCompletion($user);

        // ================= RECENT ACTIVITY =================
        $recentActivity = collect();

        foreach ($applications as $application) {

            $recentActivity->push([
                'type' => 'application',
                'message' =>
                    'Applied for ' .
                    $application->jobPosting->title .
                    ' at ' .
                    $application->jobPosting->company->name,
                'status' => $application->status,
                'time' => $application->created_at,
            ]);

            if ($application->status === 'selected') {
                $recentActivity->push([
                    'type' => 'selected',
                    'message' =>
                        'Selected for ' .
                        $application->jobPosting->title .
                        ' at ' .
                        $application->jobPosting->company->name,
                    'status' => 'selected',
                    'time' => $application->updated_at,
                ]);
            }

            if ($application->status === 'rejected') {
                $recentActivity->push([
                    'type' => 'rejected',
                    'message' =>
                        'Application rejected for ' .
                        $application->jobPosting->title .
                        ' at ' .
                        $application->jobPosting->company->name,
                    'status' => 'rejected',
                    'time' => $application->updated_at,
                ]);
            }
        }

        foreach ($interviews as $interview) {
            $recentActivity->push([
                'type' => 'interview',
                'message' =>
                    'Interview scheduled with ' .
                    $interview->application->jobPosting->company->name,
                'status' => 'interview',
                'time' => $interview->created_at,
            ]);
        }

        $recentActivity = $recentActivity
            ->sortByDesc('time')
            ->take(10)
            ->values();

        // ================= RETURN VIEW =================
        return view('student.dashboard', [
            'totalApplications' => $applicationStats->total ?? 0,
            'selectedApplications' => $applicationStats->selected ?? 0,
            'rejectedApplications' => $applicationStats->rejected ?? 0,
            'pendingApplications' => $applicationStats->pending ?? 0,

            'applications' => $applications,
            'interviews' => $interviews,
            'totalInterviews' => $totalInterviews,
            'profileCompletion' => $profileCompletion,
            'recentActivity' => $recentActivity,
        ]);
    }

    // ================= PROFILE COMPLETION =================
    private function calculateProfileCompletion($user)
    {
        $fields = [
            $user->name,
            $user->email,
            $user->phone,
            $user->department,
            $user->skills,
            $user->resume,
            $user->github,
            $user->linkedin,
            $user->portfolio,
        ];

        $filled = 0;
        $total = count($fields);

        foreach ($fields as $field) {
            if (!empty($field)) {
                $filled++;
            }
        }

        return round(($filled / $total) * 100);
    }
}