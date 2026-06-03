@extends('layouts.app')

@section('content')

<div class="card" style="max-width:800px; margin:auto; text-align:center; padding:30px;">

    <h1 style="margin-bottom:10px;">
        🎉 Test Completed
    </h1>

    <h2 style="margin-bottom:20px;">
        Score: {{ $score }} / {{ $total }}
    </h2>

    <h3 style="margin-bottom:25px; color:gray;">
        Percentage: {{ round($percentage, 2) }}%
    </h3>

    {{-- SKILL BREAKDOWN --}}
    <div style="text-align:left; margin-top:20px;">

        <h3 style="margin-bottom:15px;">Skill Analysis</h3>

        @foreach($skillBreakdown as $skill => $value)

            <div style="margin-bottom:12px;">

                <div style="display:flex; justify-content:space-between;">
                    <span>{{ ucfirst($skill) }}</span>
                    <span><b>{{ $value }}%</b></span>
                </div>

                <div style="background:#eee; height:8px; border-radius:10px;">
                    <div style="
                        width: {{ $value }}%;
                        background:black;
                        height:100%;
                        border-radius:10px;
                    "></div>
                </div>

            </div>

        @endforeach

    </div>

    <a href="/student/tests" class="btn" style="margin-top:25px;">
        Back to Tests
    </a>

</div>

@endsection