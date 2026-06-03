@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:25px;">
    Interview Feedback
</h1>

<div class="card">

    {{-- HEADER --}}
    <div style="margin-bottom:25px;">

        <h2 style="font-size:20px;">
            {{ $interview->application->user->name }}
        </h2>

        <p style="color:gray; margin-top:8px;">
            {{ $interview->application->jobPosting->title }}
            -
            {{ $interview->application->jobPosting->company->name }}
        </p>

    </div>

    {{-- FORM --}}
    <form method="POST"
          action="/admin/interview/{{ $interview->id }}/feedback/store">

        @csrf

        {{-- TECHNICAL --}}
        <div style="margin-bottom:15px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">
                Technical Feedback
            </label>

            <textarea name="technical_feedback"
                      rows="4"
                      required
                      style="
                        width:100%;
                        padding:12px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                      "></textarea>
        </div>

        {{-- COMMUNICATION --}}
        <div style="margin-bottom:15px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">
                Communication Feedback
            </label>

            <textarea name="communication_feedback"
                      rows="4"
                      required
                      style="
                        width:100%;
                        padding:12px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                      "></textarea>
        </div>

        {{-- OVERALL --}}
        <div style="margin-bottom:20px;">
            <label style="font-weight:600; display:block; margin-bottom:6px;">
                Overall Feedback
            </label>

            <textarea name="overall_feedback"
                      rows="5"
                      required
                      style="
                        width:100%;
                        padding:12px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                      "></textarea>
        </div>

        {{-- RATING + RESULT (SAME ROW) --}}
        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
            margin-bottom:25px;
        ">

            {{-- RATING --}}
            <div>
                <label style="font-weight:600; display:block; margin-bottom:6px;">
                    Rating (1-10)
                </label>

                <input type="number"
                       name="rating"
                       min="1"
                       max="10"
                       required
                       style="
                        width:100%;
                        padding:12px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                       ">
            </div>

            {{-- RESULT --}}
            <div>
                <label style="font-weight:600; display:block; margin-bottom:6px;">
                    Final Result
                </label>

                <select name="result"
                        required
                        style="
                            width:100%;
                            padding:12px;
                            border:1px solid #e5e7eb;
                            border-radius:10px;
                            outline:none;
                            font-size:14px;
                        ">

                    <option value="selected">Selected</option>
                    <option value="rejected">Rejected</option>
                    <option value="pending">Hold</option>

                </select>
            </div>

        </div>

        {{-- SUBMIT --}}
        <button class="btn">
            Submit Feedback
        </button>

    </form>

</div>

@endsection