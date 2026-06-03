@extends('layouts.app')

@section('content')

<h1 style="margin-bottom:25px;">
    Student Analytics Dashboard
</h1>

{{-- ================= TOP STATS ================= --}}
<div class="grid grid-4">

    <div class="card">
        <h3>Total Students</h3>

        <h1 style="margin-top:10px;">
            {{ $studentsCount }}
        </h1>
    </div>

    <div class="card">
        <h3>Tests Attempted</h3>

        <h1 style="margin-top:10px;">
            {{ $recentAttempts->count() }}
        </h1>
    </div>

    <div class="card">
        <h3>Top Score</h3>

        <h1 style="margin-top:10px;">

            @if($students->count() > 0)
                {{ round($students->max('overall_percentage'), 1) }}%
            @else
                0%
            @endif

        </h1>
    </div>

    <div class="card">
        <h3>Average Performance</h3>

        <h1 style="margin-top:10px;">

            @if($students->count() > 0)
                {{ round($students->avg('overall_percentage'), 1) }}%
            @else
                0%
            @endif

        </h1>
    </div>

</div>

{{-- ================= TOP PERFORMERS ================= --}}
<div class="card">

    <h2 style="margin-bottom:20px;">
        🏆 Top Ranked Students
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Name</th>
                    <th>Overall %</th>
                    <th>Tests</th>
                    <th>Aptitude</th>
                    <th>Logical</th>
                    <th>Verbal</th>
                    <th>Technical</th>
                </tr>
            </thead>

            <tbody>

                @forelse($topPerformers as $index => $student)

                    <tr>

                        <td>
                            <b>#{{ $index + 1 }}</b>
                        </td>

                        <td>
                            {{ $student->user->name ?? 'N/A' }}
                        </td>

                        <td>
                            <b>{{ round($student->overall_percentage, 1) }}%</b>
                        </td>

                        <td>{{ $student->total_tests }}</td>
                        <td>{{ $student->aptitude_score }}%</td>
                        <td>{{ $student->logical_score }}%</td>
                        <td>{{ $student->verbal_score }}%</td>
                        <td>{{ $student->technical_score }}%</td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="8">No analytics found</td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ================= ALL STUDENTS ================= --}}
<div class="card">

    <h2 style="margin-bottom:20px;">
        📊 Full Student Ranking
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student</th>
                    <th>Overall</th>
                    <th>Tests</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($students as $index => $student)

                    <tr>

                        <td>#{{ $index + 1 }}</td>

                        <td>{{ $student->user->name ?? 'N/A' }}</td>

                        <td>
                            <b>{{ round($student->overall_percentage, 1) }}%</b>
                        </td>

                        <td>{{ $student->total_tests }}</td>

                        <td>

                            @if($student->overall_percentage >= 75)
                                <span class="badge badge-selected">Excellent</span>

                            @elseif($student->overall_percentage >= 50)
                                <span class="badge badge-pending">Average</span>

                            @else
                                <span class="badge badge-rejected">Needs Improvement</span>
                            @endif

                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5">No student analytics available</td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ================= RECENT TESTS ================= --}}
<div class="card">

    <h2 style="margin-bottom:20px;">
        🧠 Recent Test Attempts
    </h2>

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>Student</th>
                    <th>Test</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentAttempts as $attempt)

                    <tr>

                        <td>{{ $attempt->user->name ?? 'N/A' }}</td>
                        <td>{{ $attempt->test->title ?? 'N/A' }}</td>
                        <td>{{ $attempt->score }}/{{ $attempt->total_questions }}</td>
                        <td><b>{{ round($attempt->percentage, 1) }}%</b></td>
                        <td>{{ $attempt->created_at->format('d M Y') }}</td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5">No attempts found</td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection