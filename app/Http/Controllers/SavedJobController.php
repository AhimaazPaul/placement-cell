<?php

namespace App\Http\Controllers;

use App\Models\SavedJob;
use Illuminate\Http\Request;

class SavedJobController extends Controller
{
    public function toggle($jobId)
    {
        $userId = auth()->id();

        $saved = SavedJob::where('user_id', $userId)
            ->where('job_posting_id', $jobId)
            ->first();

        if ($saved) {
            $saved->delete();
            return back()->with('success', 'Job removed from saved list.');
        }

        SavedJob::create([
            'user_id' => $userId,
            'job_posting_id' => $jobId
        ]);

        return back()->with('success', 'Job saved successfully.');
    }

    public function index()
    {
        $savedJobs = SavedJob::with('job.company')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.saved-jobs', compact('savedJobs'));
    }
}
