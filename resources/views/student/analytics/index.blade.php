@extends('layouts.app')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div style="max-width:1100px; margin:auto;">

    {{-- HEADER --}}
    <div class="card" style="padding:25px; margin-bottom:20px;">
        <h1>📊 Skill Analytics Dashboard</h1>
        <p style="color:gray;">Track your progress and job readiness</p>
    </div>

    {{-- TOP STATS --}}
    <div class="grid grid-3" style="margin-bottom:20px;">

        <div class="card" style="text-align:center;">
            <h2>{{ $analytics->overall_percentage ?? 0 }}%</h2>
            <p>Overall Score</p>
        </div>

        <div class="card" style="text-align:center;">
            <h2>{{ $jobScore }}%</h2>
            <p>Job Readiness</p>
        </div>

        <div class="card" style="text-align:center;">
            <h2>{{ $analytics->total_tests ?? 0 }}</h2>
            <p>Tests Taken</p>
        </div>

    </div>

    {{-- SKILL RADAR (BAR STYLE) --}}
    <div class="card" style="padding:20px; margin-bottom:20px;">
        <h3>Skill Breakdown</h3>

        <canvas id="skillChart"></canvas>
    </div>

    {{-- PROGRESS LINE CHART --}}
    <div class="card" style="padding:20px; margin-bottom:20px;">
        <h3>Progress Over Time</h3>
        <canvas id="progressChart"></canvas>
    </div>

    {{-- SKILL CARDS --}}
    <div class="grid grid-2">

        @foreach($skills as $skill => $value)

            <div class="card" style="padding:20px;">

                <h3>{{ $skill }}</h3>

                <h2 style="margin:10px 0;">
                    {{ $value }}%
                </h2>

                <div style="height:8px; background:#eee; border-radius:10px;">
                    <div style="width:{{ $value }}%; height:100%; background:black;"></div>
                </div>

                @if($value < 40)
                    <p style="color:red; margin-top:10px;">Weak Area</p>
                @elseif($value < 70)
                    <p style="color:orange; margin-top:10px;">Average</p>
                @else
                    <p style="color:green; margin-top:10px;">Strong</p>
                @endif

            </div>

        @endforeach

    </div>

</div>

{{-- CHART JS --}}
<script>
    const skillCtx = document.getElementById('skillChart');

    new Chart(skillCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_keys($skills)) !!},
            datasets: [{
                label: 'Skill %',
                data: {!! json_encode(array_values($skills)) !!},
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    const progressCtx = document.getElementById('progressChart');

    new Chart(progressCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Test Score %',
                data: {!! json_encode($scores) !!},
                borderWidth: 2,
                fill: false
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
</script>

@endsection