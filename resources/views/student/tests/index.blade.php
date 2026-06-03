@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:20px;">
    Skill Assessments
</h1>

@if($tests->count())

<div class="grid grid-2">

    @foreach($tests as $test)

    <div class="card">

        <h2 style="margin-bottom:10px;">
            {{ $test->title }}
        </h2>

        <p style="color:gray; margin-bottom:15px;">
            {{ $test->description }}
        </p>

        <div style="margin-bottom:20px;">

            <p>
                Questions:
                <b>{{ $test->questions_count }}</b>
            </p>

            <p>
                Time Limit:
                <b>{{ $test->time_limit }} mins</b>
            </p>

        </div>

        <a href="/student/test/{{ $test->id }}/start"
           class="btn">

            Start Test

        </a>

    </div>

    @endforeach

</div>

@else

<div class="card">

    <h2>No Tests Available</h2>

    <p style="margin-top:10px; color:gray;">
        Admin has not created any tests yet.
    </p>

</div>

@endif

@endsection