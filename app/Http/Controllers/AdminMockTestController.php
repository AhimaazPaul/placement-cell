<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MockTest;
use App\Models\Question;

class AdminMockTestController extends Controller
{
    // ================= LIST TESTS =================
    public function index()
    {
        $tests = MockTest::withCount('questions')->latest()->get();
        return view('admin.tests.index', compact('tests'));
    }

    // ================= CREATE PAGE =================
    public function create()
    {
        return view('admin.tests.create');
    }

    // ================= STORE TEST =================
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'time_limit' => 'required|integer'
    ]);

    $test = MockTest::create($request->all());

    return redirect("/admin/tests/{$test->id}/questions")
        ->with('success', 'Test created successfully! Add questions now.');
}

    // ================= EDIT =================
    public function edit($id)
    {
        $test = MockTest::findOrFail($id);
        return view('admin.tests.edit', compact('test'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $test = MockTest::findOrFail($id);
        $test->update($request->all());

        return redirect('/admin/tests')->with('success', 'Test updated');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        MockTest::findOrFail($id)->delete();

        return back()->with('success', 'Test deleted');
    }

    // ================= QUESTION PAGE =================
    public function questions($id)
    {
        $test = MockTest::with('questions')->findOrFail($id);

        return view('admin.tests.questions', compact('test'));
    }

    // ================= ADD QUESTION =================
    public function storeQuestion(Request $request, $id)
    {
        $request->validate([
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_option' => 'required',
            'skill_tag' => 'required'
        ]);

        Question::create([
            'mock_test_id' => $id,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_option' => $request->correct_option,
            'skill_tag' => $request->skill_tag
        ]);

        return back()->with('success', 'Question added');
    }
}