<?php

namespace App\Http\Controllers;

use App\Notifications\InterviewScheduledNotification;
use App\Models\Interview;
use App\Models\Application;
use Illuminate\Http\Request;

class InterviewController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ADMIN - OPEN SCHEDULE PAGE
    |--------------------------------------------------------------------------
    */
    public function create($id)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $application = Application::with([
            'user',
            'jobPosting.company'
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | ONLY SELECTED STUDENTS
        |--------------------------------------------------------------------------
        */

        if ($application->status !== 'selected') {

            return redirect()->back()
                ->with('error', 'Only selected students can receive interviews.');
        }

        /*
        |--------------------------------------------------------------------------
        | PREVENT MULTIPLE INTERVIEWS
        |--------------------------------------------------------------------------
        */

        if ($application->interview) {

            return redirect()->back()
                ->with('error', 'Interview already scheduled.');
        }

        return view('admin.interviews.create', compact('application'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE INTERVIEW
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'interview_date' => 'required|date',
            'mode' => 'required|in:online,offline',
            'location' => 'nullable|string',
        ]);

        $application = Application::with('interview')
            ->findOrFail($request->application_id);

        /*
        |--------------------------------------------------------------------------
        | ONLY SELECTED APPLICATIONS
        |--------------------------------------------------------------------------
        */

        if ($application->status !== 'selected') {

            return redirect()->back()
                ->with('error', 'Interview can only be scheduled for selected students.');
        }

        /*
        |--------------------------------------------------------------------------
        | PREVENT DUPLICATE INTERVIEWS
        |--------------------------------------------------------------------------
        */

        if ($application->interview) {

            return redirect()->back()
                ->with('error', 'Interview already scheduled.');
        }

        $interview = Interview::create([
            'application_id' => $request->application_id,
            'interview_date' => $request->interview_date,
            'mode' => strtolower($request->mode),
            'location' => $request->location,
        ]);

        $interview->load([
            'application.user',
            'application.jobPosting.company'
        ]);

        $interview->application->user->notify(
            new InterviewScheduledNotification($interview)
        );

        return redirect('/admin/interviews')
            ->with('success', 'Interview scheduled successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - VIEW INTERVIEWS
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $interviews = Interview::with([
            'application.user',
            'application.jobPosting.company'
        ])
        ->latest()
        ->paginate(10);

        return view('admin.interviews.index', compact('interviews'));
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENT - VIEW INTERVIEWS
    |--------------------------------------------------------------------------
    */
    public function myInterviews()
    {
        $interviews = Interview::with('application.jobPosting.company')
            ->whereHas('application', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('student.interviews', compact('interviews'));
    }
}