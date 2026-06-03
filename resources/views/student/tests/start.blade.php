@extends('layouts.app')

@section('content')

<div class="card" style="max-width:700px; margin:auto; padding:30px; text-align:center;">

    <h1 style="margin-bottom:10px;">
        {{ $test->title }}
    </h1>

    <p style="color:gray; margin-bottom:20px;">
        {{ $test->description }}
    </p>

    <div style="margin-bottom:20px;">
        <p><b>Total Questions:</b> {{ $test->questions_count }}</p>
        <p><b>Time Limit:</b> {{ $test->time_limit }} minutes</p>
    </div>

    <p style="color:#666; font-size:14px; margin-bottom:25px;">
        ⚠️ Once started, you cannot restart the test.
    </p>

    {{-- FIXED FLOW --}}
    <form method="POST" action="/student/test/{{ $test->id }}/begin">
        @csrf

        <button class="btn" style="width:100%;">
            Start Test
        </button>

    </form>

</div>

@endsection