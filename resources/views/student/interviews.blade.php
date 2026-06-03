@extends('layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:15px;
">

    <div>

        <h1 style="
            margin:0;
            font-size:34px;
            font-weight:800;
            letter-spacing:-0.5px;
            color:var(--text);
        ">
            My Interviews
        </h1>

        <p style="
            margin-top:6px;
            color:var(--text-light);
            font-size:15px;
        ">
            Track all your scheduled interview rounds
        </p>

    </div>

</div>

{{-- ================= STATS GRID ================= --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(240px,1fr));
    gap:20px;
    margin-bottom:30px;
">

    <div class="card"
         style="
            border-radius:22px;
            padding:24px;
            border:1px solid var(--border);
         ">

        <p style="
            color:var(--text-light);
            margin-bottom:10px;
            font-size:14px;
            font-weight:600;
        ">
            Total Interviews
        </p>

        <h1 style="
            margin:0;
            font-size:34px;
            font-weight:800;
            color:var(--text);
        ">
            {{ $interviews->count() }}
        </h1>

    </div>

    <div class="card"
         style="
            border-radius:22px;
            padding:24px;
            border:1px solid var(--border);
         ">

        <p style="
            color:var(--text-light);
            margin-bottom:10px;
            font-size:14px;
            font-weight:600;
        ">
            Upcoming
        </p>

        <h1 style="
            margin:0;
            font-size:34px;
            font-weight:800;
            color:var(--text);
        ">
            {{ $interviews->count() }}
        </h1>

    </div>

</div>

{{-- ================= INTERVIEW TABLE ================= --}}
<div class="card"
     style="
        border-radius:26px;
        border:1px solid var(--border);
        overflow:hidden;
        padding:0;
     ">

    {{-- HEADER --}}
    <div style="
        padding:24px;
        border-bottom:1px solid var(--border);
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:10px;
    ">

        <div>

            <h2 style="
                margin:0;
                font-size:24px;
                font-weight:800;
                color:var(--text);
            ">
                Interview Schedule
            </h2>

            <p style="
                margin-top:6px;
                color:var(--text-light);
                font-size:14px;
            ">
                View all your interview details
            </p>

        </div>

    </div>

    {{-- TABLE --}}
    <div style="overflow-x:auto;">

        <table class="interview-table"
               style="
                    width:100%;
                    border-collapse:collapse;
                    min-width:900px;
               ">

            <thead>

                <tr>

                    <th>Job Role</th>

                    <th>Company</th>

                    <th>Date & Time</th>

                    <th>Mode</th>

                    <th>Location / Link</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            @forelse($interviews as $interview)

                <tr>

                    {{-- JOB --}}
                    <td>

                        <div style="
                            font-weight:700;
                            color:var(--text);
                            font-size:15px;
                            line-height:1.5;
                        ">
                            {{ $interview->application->jobPosting->title }}
                        </div>

                    </td>

                    {{-- COMPANY --}}
                    <td>

                        <div style="
                            color:var(--text-light);
                            font-weight:600;
                            line-height:1.5;
                        ">
                            {{ $interview->application->jobPosting->company->name }}
                        </div>

                    </td>

                    {{-- DATE --}}
                    <td>

                        <div style="
                            font-weight:700;
                            color:var(--text);
                            margin-bottom:5px;
                        ">
                            {{ \Carbon\Carbon::parse($interview->interview_date)->format('d M Y') }}
                        </div>

                        <div style="
                            color:var(--text-light);
                            font-size:13px;
                        ">
                            {{ \Carbon\Carbon::parse($interview->interview_date)->format('h:i A') }}
                        </div>

                    </td>

                    {{-- MODE --}}
                    <td>

                        @if(strtolower($interview->mode) == 'online')

                            <span style="
                                background:#111;
                                color:white;
                                padding:8px 14px;
                                border-radius:999px;
                                font-size:12px;
                                font-weight:700;
                                display:inline-block;
                            ">
                                ONLINE
                            </span>

                        @else

                            <span style="
                                background:transparent;
                                color:var(--text);
                                border:1px solid var(--border);
                                padding:8px 14px;
                                border-radius:999px;
                                font-size:12px;
                                font-weight:700;
                                display:inline-block;
                            ">
                                OFFLINE
                            </span>

                        @endif

                    </td>

                    {{-- LOCATION --}}
                    <td style="max-width:240px;">

                        @if(
                            Str::startsWith($interview->location, 'http://') ||
                            Str::startsWith($interview->location, 'https://')
                        )

                            <a href="{{ $interview->location }}"
                               target="_blank"
                               style="
                                    color:var(--text);
                                    font-weight:700;
                                    text-decoration:none;
                                    word-break:break-word;
                               ">
                                Join Meeting
                            </a>

                        @else

                            <div style="
                                color:var(--text-light);
                                line-height:1.6;
                            ">
                                {{ $interview->location }}
                            </div>

                        @endif

                    </td>

                    {{-- STATUS --}}
                    <td>

                        <span style="
                            background:rgba(34,197,94,0.12);
                            color:#22c55e;
                            border:1px solid rgba(34,197,94,0.25);
                            padding:8px 14px;
                            border-radius:999px;
                            font-size:12px;
                            font-weight:700;
                            display:inline-block;
                        ">
                            Scheduled
                        </span>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6"
                        style="
                            text-align:center;
                            padding:70px 20px;
                            color:var(--text-light);
                            font-size:15px;
                        ">

                        No interviews scheduled yet.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<style>

.interview-table thead{
    background:var(--table-head);
}

.interview-table thead th{
    text-align:left;
    padding:18px 20px;
    color:var(--text);
    font-size:13px;
    font-weight:800;
    letter-spacing:0.4px;
    border-bottom:1px solid var(--border);
    white-space:nowrap;
}

.interview-table tbody td{
    padding:20px;
    border-bottom:1px solid var(--border);
    vertical-align:middle;
}

.interview-table tbody tr{
    transition:0.2s ease;
}

.interview-table tbody tr:hover{
    background:rgba(255,255,255,0.03);
}

body.dark-mode .interview-table tbody tr:hover{
    background:rgba(255,255,255,0.02);
}

@media(max-width:900px){

    .interview-table{
        min-width:750px !important;
    }

}

@media(max-width:700px){

    h1{
        font-size:28px !important;
    }

    h2{
        font-size:22px !important;
    }

    .interview-table thead th{
        padding:16px;
        font-size:12px;
    }

    .interview-table tbody td{
        padding:16px;
        font-size:14px;
    }

}

</style>

@endsection