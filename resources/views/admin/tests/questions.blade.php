@extends('layouts.app')

@section('content')

<div style="margin-bottom:20px;">

    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:10px;
    ">

        <div>
            <h1 style="font-size:28px; margin-bottom:6px;">
                {{ $test->title }}
            </h1>

            <p style="color:gray;">
                Add MCQ Questions
            </p>
        </div>

        {{-- BACK / CANCEL BUTTON --}}
        <div>
            <a href="/admin/tests"
               style="
                    display:inline-block;
                    padding:10px 16px;
                    background:#6b7280;
                    color:white;
                    border-radius:10px;
                    text-decoration:none;
                    font-size:14px;
                    font-weight:600;
               ">
                ← Back to Tests
            </a>
        </div>

    </div>

</div>

{{-- ================= ADD QUESTION FORM ================= --}}
<div class="card">

    <form method="POST" action="/admin/tests/{{ $test->id }}/questions/store">
        @csrf

        {{-- QUESTION --}}
        <div style="margin-bottom:18px;">
            <label style="font-weight:600; font-size:15px; display:block; margin-bottom:8px;">
                Question
            </label>

            <textarea name="question" required
                style="
                    width:100%;
                    padding:12px;
                    border:1px solid #ddd;
                    border-radius:10px;
                    outline:none;
                    font-size:14px;
                    resize:vertical;
                    min-height:90px;
                "></textarea>
        </div>

        {{-- OPTIONS GRID --}}
        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
            margin-bottom:18px;
        ">

            <div>
                <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">
                    Option A
                </label>
                <input type="text" name="option_a" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;">
            </div>

            <div>
                <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">
                    Option B
                </label>
                <input type="text" name="option_b" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;">
            </div>

            <div>
                <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">
                    Option C
                </label>
                <input type="text" name="option_c" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;">
            </div>

            <div>
                <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">
                    Option D
                </label>
                <input type="text" name="option_d" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;">
            </div>

        </div>

        {{-- DROPDOWNS --}}
        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
            margin-bottom:20px;
        ">

            <div>
                <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">
                    Correct Option
                </label>

                <select name="correct_option" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;">
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>

            <div>
                <label style="font-weight:600; font-size:14px; display:block; margin-bottom:6px;">
                    Skill Tag
                </label>

                <select name="skill_tag" required
                    style="width:100%; padding:10px; border:1px solid #ddd; border-radius:10px;">
                    <option value="aptitude">Aptitude</option>
                    <option value="verbal">Verbal</option>
                    <option value="logical">Logical</option>
                    <option value="technical">Technical</option>
                </select>
            </div>

        </div>

        <button class="btn" style="width:100%; padding:12px; font-size:15px;">
            Add Question
        </button>

    </form>

</div>

{{-- ================= EXISTING QUESTIONS ================= --}}
@if($test->questions->count())

<div class="card" style="margin-top:20px;">

    <h2 style="margin-bottom:15px;">
        Existing Questions
    </h2>

    @foreach($test->questions as $question)

        <div style="
            padding:15px;
            border:1px solid #eee;
            border-radius:12px;
            margin-bottom:12px;
            background:#fafafa;
        ">

            <div style="font-weight:600; margin-bottom:10px;">
                {{ $question->question }}
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px; font-size:14px;">

                <div>A. {{ $question->option_a }}</div>
                <div>B. {{ $question->option_b }}</div>
                <div>C. {{ $question->option_c }}</div>
                <div>D. {{ $question->option_d }}</div>

            </div>

            <div style="margin-top:10px; display:flex; gap:15px; flex-wrap:wrap; font-size:13px;">

                <span style="
                    background:#dcfce7;
                    color:#166534;
                    padding:4px 10px;
                    border-radius:20px;
                ">
                    Correct: {{ $question->correct_option }}
                </span>

                <span style="
                    background:#e0f2fe;
                    color:#075985;
                    padding:4px 10px;
                    border-radius:20px;
                ">
                    {{ ucfirst($question->skill_tag) }}
                </span>

            </div>

        </div>

    @endforeach

</div>

@endif

@endsection