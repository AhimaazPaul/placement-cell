@extends('layouts.app')

@section('content')

<div style="max-width:900px; margin:auto;">

    {{-- TOP CARD --}}
    <div class="card" style="margin-bottom:20px; padding:20px;">

        <div style="display:flex; justify-content:space-between; flex-wrap:wrap;">

            <div>

                <h2>{{ $test->title }}</h2>

                <p style="color:gray;">
                    Question {{ $page }} of {{ $total }}
                </p>

                {{-- TIMER --}}
                <div id="timer"
                     style="
                        margin-top:10px;
                        font-weight:700;
                        color:#dc2626;
                     ">
                </div>

            </div>

        </div>

        <div style="
            margin-top:10px;
            height:8px;
            background:#eee;
            border-radius:10px;
        ">

            <div style="
                width: {{ ($page/$total)*100 }}%;
                height:100%;
                background:black;
            "></div>

        </div>

    </div>

    {{-- QUESTION --}}
    <div class="card" style="padding:25px;">

        <h3 style="margin-bottom:20px;">
            {{ $question->question }}
        </h3>

        <form method="POST"
              action="/student/test/{{ $test->id }}/submit">

            @csrf

            <input type="hidden"
                   name="question_id"
                   value="{{ $question->id }}">

            <input type="hidden"
                   name="attempt_id"
                   value="{{ $attemptId }}">

            <input type="hidden"
                   name="page"
                   value="{{ $page }}">

            {{-- OPTIONS --}}
            <div style="
                display:flex;
                flex-direction:column;
                gap:12px;
            ">

                @foreach(['A','B','C','D'] as $option)

                    <label style="
                        padding:12px;
                        border:1px solid #ddd;
                        border-radius:10px;
                        cursor:pointer;
                    ">

                        <input type="radio"
                               name="selected_option"
                               value="{{ $option }}"
                               required>

                        <b>{{ $option }}.</b>

                        {{ $question->{'option_' . strtolower($option)} }}

                    </label>

                @endforeach

            </div>

            {{-- BUTTON --}}
            <div style="
                margin-top:20px;
                display:flex;
                justify-content:space-between;
            ">

                @if($page == $total)

    <button type="submit" class="btn">
        Finish Test
    </button>

@else

    <button type="submit" class="btn">
        Save & Next →
    </button>

@endif

            </div>

        </form>

    </div>

</div>

<script>

const endTime = {{ $endTime }} * 1000;

function updateTimer() {

    const now = new Date().getTime();

    const distance = endTime - now;

    if (distance <= 0) {

        window.location.href =
            "/student/test/{{ $test->id }}/finish?attempt={{ $attemptId }}";

        return;
    }

    const minutes =
        Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

    const seconds =
        Math.floor((distance % (1000 * 60)) / 1000);

    document.getElementById('timer').innerHTML =
        "Time Left: " + minutes + "m " + seconds + "s";

}

setInterval(updateTimer, 1000);

updateTimer();

</script>

@endsection