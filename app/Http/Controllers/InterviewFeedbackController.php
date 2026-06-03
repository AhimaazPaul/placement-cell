<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Interview;
use App\Models\InterviewFeedback;
use App\Models\Application;

class InterviewFeedbackController extends Controller
{
    // ================= CREATE PAGE =================

    public function create($id)
    {
        $interview = Interview::with([
            'application.user',
            'application.jobPosting.company'
        ])->findOrFail($id);

        return view('admin.feedback.create', compact('interview'));
    }

    // ================= STORE FEEDBACK =================

    public function store(Request $request, $id)
    {
        $request->validate([

            'technical_feedback' => 'required',
            'communication_feedback' => 'required',
            'overall_feedback' => 'required',
            'rating' => 'required|integer|min:1|max:10',
            'result' => 'required'

        ]);

        $interview = Interview::findOrFail($id);

        InterviewFeedback::create([

            'interview_id' => $interview->id,
            'user_id' => $interview->application->user_id,

            'technical_feedback' => $request->technical_feedback,

            'communication_feedback' => $request->communication_feedback,

            'overall_feedback' => $request->overall_feedback,

            'rating' => $request->rating,

            'result' => $request->result

        ]);

        // UPDATE APPLICATION STATUS

        $application = Application::find($interview->application_id);

        if ($application) {

            $application->update([
                'status' => $request->result
            ]);
        }

        return redirect('/admin/interviews')
            ->with('success', 'Interview feedback submitted successfully.');
    }
}