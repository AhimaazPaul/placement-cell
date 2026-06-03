<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MockTest;
use App\Models\Question;
use App\Models\TestAttempt;
use App\Models\TestAnswer;
use App\Models\SkillAnalytics;

class MockTestController extends Controller
{
    // ================= LIST TESTS =================
    public function index()
    {
        $tests = MockTest::withCount('questions')->latest()->get();

        return view('student.tests.index', compact('tests'));
    }

    // ================= START PAGE =================
    public function start($id)
    {
        $test = MockTest::withCount('questions')->findOrFail($id);

        return view('student.tests.start', compact('test'));
    }

    // ================= BEGIN ATTEMPT =================
    public function begin(Request $request, $id)
    {
        $test = MockTest::withCount('questions')->findOrFail($id);

        if ($test->questions_count == 0) {

            return back()->with('error', 'This test has no questions.');

        }

        // prevent duplicate unfinished attempts
        $existingAttempt = TestAttempt::where('user_id', auth()->id())
            ->where('mock_test_id', $test->id)
            ->where('is_completed', false)
            ->first();

        if ($existingAttempt) {

            return redirect(
                "/student/test/$id/question?attempt={$existingAttempt->id}&page=1"
            );

        }

        $attempt = TestAttempt::create([
            'user_id' => auth()->id(),
            'mock_test_id' => $test->id,
            'score' => 0,
            'total_questions' => $test->questions_count,
            'percentage' => 0,
            'is_completed' => false,
            'started_at' => now()
        ]);

        return redirect(
            "/student/test/$id/question?attempt={$attempt->id}&page=1"
        );
    }

    // ================= QUESTION PAGE =================
    public function question(Request $request, $id)
    {
        $attempt = TestAttempt::where('id', $request->attempt)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($attempt->is_completed) {

            return redirect('/student/tests')
                ->with('error', 'Test already completed.');

        }

        $test = MockTest::with([
            'questions' => function ($q) {
                $q->orderBy('id');
            }
        ])->findOrFail($id);

        // ================= TIMER VALIDATION =================
        // fallback for old attempts
if (!$attempt->started_at) {

    $attempt->started_at = $attempt->created_at;

    $attempt->save();

}

$endTime = $attempt->started_at
    ->copy()
    ->addMinutes($test->time_limit);

        if (now()->greaterThan($endTime)) {

            return redirect(
                "/student/test/$id/finish?attempt={$attempt->id}"
            );

        }

        $page = max(1, (int) $request->page);

        $questions = $test->questions;

        if ($page > $questions->count()) {

            return redirect(
                "/student/test/$id/finish?attempt={$attempt->id}"
            );

        }

        $question = $questions[$page - 1];

        return view('student.tests.question', [
            'test' => $test,
            'question' => $question,
            'attemptId' => $attempt->id,
            'page' => $page,
            'total' => $questions->count(),
            'endTime' => $endTime->timestamp
        ]);
    }

    // ================= SUBMIT ANSWER =================
    public function submit(Request $request, $id)
    {
        $request->validate([

            'question_id' => 'required|exists:questions,id',

            'selected_option' => 'required|in:A,B,C,D',

            'attempt_id' => 'required|exists:test_attempts,id',

            'page' => 'required|integer|min:1'

        ]);

        $attempt = TestAttempt::where('id', $request->attempt_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($attempt->is_completed) {

            return redirect('/student/tests');

        }

        $question = Question::findOrFail($request->question_id);

        // security validation
        if ($question->mock_test_id != $id) {
            abort(403);
        }

        $isCorrect =
            $question->correct_option === $request->selected_option;

        TestAnswer::updateOrCreate(

            [
                'test_attempt_id' => $attempt->id,
                'question_id' => $question->id,
            ],

            [
                'selected_option' => $request->selected_option,
                'is_correct' => $isCorrect
            ]
        );

        $nextPage = (int) $request->page + 1;

        return redirect(
            "/student/test/$id/question?attempt={$attempt->id}&page={$nextPage}"
        );
    }

    // ================= FINISH TEST =================
    public function finish(Request $request, $id)
    {
        $attempt = TestAttempt::with('answers.question')
            ->where('id', $request->attempt)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $total = $attempt->total_questions;

        // already completed
        if ($attempt->is_completed) {

            return view('student.tests.result', [
                'attempt' => $attempt,
                'score' => $attempt->score,
                'total' => $total,
                'percentage' => $attempt->percentage,
                'skillBreakdown' => [
                    'aptitude' => 0,
                    'verbal' => 0,
                    'logical' => 0,
                    'technical' => 0
                ]
            ]);

        }

        $score = $attempt->answers
            ->where('is_correct', true)
            ->count();

        $percentage = $total > 0
            ? round(($score / $total) * 100, 2)
            : 0;

        $attempt->update([
            'score' => $score,
            'percentage' => $percentage,
            'is_completed' => true,
            'completed_at' => now()
        ]);

        // ================= SKILL BREAKDOWN =================
        $skillBreakdown = [
            'aptitude' => 0,
            'verbal' => 0,
            'logical' => 0,
            'technical' => 0,
        ];

        $skillCount = [
            'aptitude' => 0,
            'verbal' => 0,
            'logical' => 0,
            'technical' => 0,
        ];

        foreach ($attempt->answers as $answer) {

            $skill = strtolower($answer->question->skill_tag ?? '');

            if (isset($skillBreakdown[$skill])) {

                $skillCount[$skill]++;

                if ($answer->is_correct) {

                    $skillBreakdown[$skill]++;

                }

            }

        }

        foreach ($skillBreakdown as $key => $value) {

            if ($skillCount[$key] > 0) {

                $skillBreakdown[$key] =
                    round(($value / $skillCount[$key]) * 100, 2);

            }

        }

        // ================= ANALYTICS =================
        $analytics = SkillAnalytics::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'aptitude_score' => 0,
                'verbal_score' => 0,
                'logical_score' => 0,
                'technical_score' => 0,
                'total_tests' => 0,
                'overall_percentage' => 0
            ]
        );

        $analytics->update([

            'aptitude_score' => $skillBreakdown['aptitude'],

            'verbal_score' => $skillBreakdown['verbal'],

            'logical_score' => $skillBreakdown['logical'],

            'technical_score' => $skillBreakdown['technical'],

            'total_tests' => $analytics->total_tests + 1,

            'overall_percentage' =>
                (
                    ($analytics->overall_percentage * $analytics->total_tests)
                    + $percentage
                )
                / ($analytics->total_tests + 1)

        ]);

        return view('student.tests.result', compact(
            'attempt',
            'score',
            'total',
            'percentage',
            'skillBreakdown'
        ));
    }
}