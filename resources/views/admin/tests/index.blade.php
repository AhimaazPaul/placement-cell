@extends('layouts.app')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">

    <div>
        <h1 style="font-size:30px; font-weight:700;">
            MCQ Tests
        </h1>

        <p style="color:#666; margin-top:6px;">
            Manage all assessment tests
        </p>
    </div>

    <a href="/admin/tests/create" class="btn">
        + Create Test
    </a>

</div>

@if($tests->count() == 0)

    <div class="card">

        <h2 style="margin-bottom:10px;">
            No Tests Found
        </h2>

        <p style="color:gray;">
            Create your first mock test.
        </p>

    </div>

@endif

@foreach($tests as $test)

<div class="card">

    <div style="display:flex; justify-content:space-between; gap:20px; flex-wrap:wrap;">

        <div>

            <h2 style="margin-bottom:10px;">
                {{ $test->title }}
            </h2>

            <p style="color:gray; margin-bottom:15px;">
                {{ $test->description }}
            </p>

            <div style="display:flex; gap:20px; flex-wrap:wrap;">

                <div>
                    <b>Questions:</b>
                    {{ $test->questions_count }}
                </div>

                <div>
                    <b>Time Limit:</b>
                    {{ $test->time_limit }} mins
                </div>

            </div>

        </div>

        <div style="display:flex; gap:10px; align-items:start; flex-wrap:wrap;">

            <a href="/admin/tests/{{ $test->id }}/questions"
               class="btn">

                Manage Questions

            </a>

            <a href="/admin/tests/{{ $test->id }}/edit"
               class="btn btn-outline">

                Edit

            </a>

            <form method="POST"
                  action="/admin/tests/{{ $test->id }}/delete">

                @csrf

                <button class="btn btn-outline">
                    Delete
                </button>

            </form>

        </div>

    </div>

</div>

@endforeach

@endsection