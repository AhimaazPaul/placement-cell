<?php

namespace App\Http\Controllers;

use App\Notifications\ApplicationStatusNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationStatusMail;
use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | APPLY FOR JOB
    |--------------------------------------------------------------------------
    */
    public function apply($id)
    {
        $job = JobPosting::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | PREVENT APPLY AFTER DEADLINE
        |--------------------------------------------------------------------------
        */

        if ($job->deadline && now()->gt($job->deadline)) {

            return redirect()->back()
                ->with('error', 'Application deadline has expired.');
        }

        /*
        |--------------------------------------------------------------------------
        | CHECK IF ALREADY APPLIED
        |--------------------------------------------------------------------------
        */

        $alreadyApplied = Application::where('user_id', auth()->id())
            ->where('job_posting_id', $id)
            ->exists();

        if ($alreadyApplied) {

            return redirect()->back()
                ->with('error', 'You already applied for this job.');
        }

        Application::create([

            'user_id' => auth()->id(),

            'job_posting_id' => $id,

            'status' => 'applied',

        ]);

        return redirect()->back()
            ->with('success', 'Application submitted successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | WITHDRAW APPLICATION
    |--------------------------------------------------------------------------
    */
    public function withdraw($id)
    {
        $application = Application::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | PREVENT WITHDRAW AFTER SELECTION
        |--------------------------------------------------------------------------
        */

        if ($application->status === 'selected') {

            return redirect()->back()
                ->with('error', 'Selected applications cannot be withdrawn.');
        }

        $application->delete();

        return redirect()->back()
            ->with('success', 'Application withdrawn successfully!');
    }

    /*
    |--------------------------------------------------------------------------
    | STUDENT - MY APPLICATIONS
    |--------------------------------------------------------------------------
    */
    public function myApplications(Request $request)
    {
        $query = Application::with([
                'jobPosting.company',
                'interview'
            ])
            ->where('user_id', auth()->id());

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->search) {

            $query->whereHas('jobPosting', function ($q) use ($request) {

                $q->where('title', 'like', '%' . $request->search . '%');

            })->orWhereHas('jobPosting.company', function ($q) use ($request) {

                $q->where('name', 'like', '%' . $request->search . '%');

            });

        }

        /*
        |--------------------------------------------------------------------------
        | STATUS FILTER
        |--------------------------------------------------------------------------
        */

        if ($request->status) {

            $query->where('status', $request->status);

        }

        $applications = $query
            ->latest('id')
            ->paginate(5)
            ->withQueryString();

        $stats = Application::where('user_id', auth()->id())
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'selected' THEN 1 ELSE 0 END) as selected,
                SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = 'applied' THEN 1 ELSE 0 END) as pending
            ")
            ->first();

        return view('student.applications', compact('applications', 'stats'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - VIEW APPLICATIONS
    |--------------------------------------------------------------------------
    */
    public function adminIndex(Request $request)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $query = Application::with([
            'user',
            'jobPosting.company'
        ]);

        if ($request->search) {

            $query->whereHas('user', function ($q) use ($request) {

                $q->where('name', 'like', '%' . $request->search . '%');

            });

        }

        if ($request->status) {

            $query->where('status', $request->status);

        }

        $applications = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', compact('applications'));
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN - UPDATE STATUS
    |--------------------------------------------------------------------------
    */
    public function updateStatus(Request $request, $id)
    {
        abort_if(auth()->user()->role !== 'admin', 403);

        $request->validate([

            'status' => 'required|in:applied,shortlisted,selected,rejected',

        ]);

        $application = Application::findOrFail($id);

        $application->update([
            'status' => $request->status
        ]);

        $application->load('user', 'jobPosting.company');

        $application->user->notify(
            new ApplicationStatusNotification($application)
        );

        Mail::to($application->user->email)
            ->send(new ApplicationStatusMail($application));

        return redirect()->back()
            ->with('success', 'Application status updated successfully!');
    }
}