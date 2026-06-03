@extends('layouts.app')

@section('content')

<h1 style="
    margin-bottom:25px;
    font-size:34px;
    font-weight:800;
    color:var(--text);
    letter-spacing:-0.5px;
">
    Student Dashboard
</h1>

{{-- ================= STATS GRID ================= --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
    gap:20px;
    margin-bottom:30px;
">

    <div class="card dashboard-stat-card">
        <p class="dashboard-stat-label">Total Applications</p>
        <h1 class="dashboard-stat-number">{{ $totalApplications }}</h1>
    </div>

    <div class="card dashboard-stat-card">
        <p class="dashboard-stat-label">Selected</p>
        <h1 class="dashboard-stat-number" style="color:#16a34a;">
            {{ $selectedApplications }}
        </h1>
    </div>

    <div class="card dashboard-stat-card">
        <p class="dashboard-stat-label">Pending</p>
        <h1 class="dashboard-stat-number" style="color:#f59e0b;">
            {{ $pendingApplications }}
        </h1>
    </div>

    <div class="card dashboard-stat-card">
        <p class="dashboard-stat-label">Rejected</p>
        <h1 class="dashboard-stat-number" style="color:#dc2626;">
            {{ $rejectedApplications }}
        </h1>
    </div>

    <div class="card dashboard-stat-card">
        <p class="dashboard-stat-label">Interviews</p>
        <h1 class="dashboard-stat-number">{{ $totalInterviews }}</h1>
    </div>

    {{-- ================= PROFILE COMPLETION ================= --}}
    <div class="card dashboard-stat-card">

        <p class="dashboard-stat-label">
            Profile Completion
        </p>

        <h1 class="dashboard-stat-number">
            {{ $profileCompletion }}%
        </h1>

        <div class="progress-track">

            <div class="progress-fill"
                 style="
                    width:{{ $profileCompletion }}%;
                    background:
                        {{ $profileCompletion > 70 ? '#16a34a' :
                           ($profileCompletion > 40 ? '#f59e0b' : '#dc2626') }};
                 ">
            </div>

        </div>

        <small class="dashboard-small-text">
            Complete your profile to improve job recommendations
        </small>

    </div>

</div>

{{-- ================= RECENT APPLICATIONS TABLE ================= --}}
<div class="card dashboard-table-card"
     style="
        margin-bottom:30px;
        border-radius:24px;
        overflow:hidden;
        padding:0;
     ">

    <div class="dashboard-table-header">

        <div>

            <h2 class="dashboard-table-title">
                Recent Applications
            </h2>

            <p class="dashboard-table-subtitle">
                Latest jobs you applied for
            </p>

        </div>

    </div>

    <div style="overflow-x:auto;">

        <table class="dashboard-table">

            <thead>

                <tr>

                    <th>Job</th>

                    <th>Company</th>

                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            @forelse($applications as $application)

                <tr>

                    <td>

                        <div style="
                            font-weight:700;
                            color:var(--text);
                        ">
                            {{ $application->jobPosting->title }}
                        </div>

                    </td>

                    <td>

                        <div style="
                            color:var(--text-light);
                            font-weight:600;
                        ">
                            {{ $application->jobPosting->company->name }}
                        </div>

                    </td>

                    <td>

                        @if($application->status == 'selected')

                            <span class="status-pill status-success">
                                Selected
                            </span>

                        @elseif($application->status == 'rejected')

                            <span class="status-pill status-danger">
                                Rejected
                            </span>

                        @else

                            <span class="status-pill status-warning">
                                Applied
                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3"
                        style="
                            padding:60px 20px;
                            text-align:center;
                            color:var(--text-light);
                        ">
                        No applications found.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ================= RECENT ACTIVITY ================= --}}
<div class="card"
     style="
        margin-bottom:30px;
        border-radius:24px;
     ">

    <h2 style="
        margin-bottom:22px;
        color:var(--text);
        font-size:24px;
        font-weight:800;
    ">
        Recent Activity
    </h2>

    @forelse($recentActivity as $activity)

        <div style="
            display:flex;
            align-items:flex-start;
            gap:15px;
            padding:16px 0;
            border-bottom:1px solid var(--border);
        ">

            <div style="
                width:12px;
                height:12px;
                border-radius:50%;
                margin-top:6px;

                background:
                    {{ $activity['status'] == 'selected' ? '#16a34a' :
                       ($activity['status'] == 'rejected' ? '#dc2626' :
                       ($activity['status'] == 'interview' ? '#2563eb' :
                       '#f59e0b')) }};
            "></div>

            <div style="flex:1;">

                <p style="
                    margin:0 0 5px;
                    color:var(--text);
                    font-weight:600;
                    line-height:1.6;
                ">
                    {{ $activity['message'] }}
                </p>

                <small style="
                    color:var(--text-light);
                    font-size:13px;
                ">
                    {{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}
                </small>

            </div>

        </div>

    @empty

        <p style="color:var(--text-light);">
            No recent activity found.
        </p>

    @endforelse

</div>

{{-- ================= INTERVIEWS TABLE ================= --}}
<div class="card dashboard-table-card"
     style="
        border-radius:24px;
        overflow:hidden;
        padding:0;
     ">

    <div class="dashboard-table-header">

        <div>

            <h2 class="dashboard-table-title">
                Upcoming Interviews
            </h2>

            <p class="dashboard-table-subtitle">
                Scheduled interview rounds and meeting details
            </p>

        </div>

    </div>

    <div style="overflow-x:auto;">

        <table class="dashboard-table interview-table">

            <thead>

                <tr>

                    <th>Job</th>

                    <th>Company</th>

                    <th>Date</th>

                    <th>Mode</th>

                    <th>Location</th>

                </tr>

            </thead>

            <tbody>

            @forelse($interviews as $interview)

                <tr>

                    <td>

                        <div style="
                            font-weight:700;
                            color:var(--text);
                            line-height:1.5;
                        ">
                            {{ $interview->application->jobPosting->title }}
                        </div>

                    </td>

                    <td>

                        <div style="
                            color:var(--text-light);
                            font-weight:600;
                        ">
                            {{ $interview->application->jobPosting->company->name }}
                        </div>

                    </td>

                    <td>

                        <div style="
                            color:var(--text);
                            font-weight:700;
                            margin-bottom:4px;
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

                    <td>

                        @if(strtolower($interview->mode) == 'online')

                            <span class="mode-pill mode-online">
                                ONLINE
                            </span>

                        @else

                            <span class="mode-pill mode-offline">
                                OFFLINE
                            </span>

                        @endif

                    </td>

                    <td style="max-width:240px;">

                        <div style="
                            color:var(--text-light);
                            line-height:1.6;
                            word-break:break-word;
                        ">

                            @if(
                                Str::startsWith($interview->location, 'http://') ||
                                Str::startsWith($interview->location, 'https://')
                            )

                                <a href="{{ $interview->location }}"
                                   target="_blank"
                                   style="
                                        color:var(--text);
                                        text-decoration:none;
                                        font-weight:700;
                                   ">
                                    Join Meeting
                                </a>

                            @else

                                {{ $interview->location }}

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5"
                        style="
                            padding:60px 20px;
                            text-align:center;
                            color:var(--text-light);
                        ">

                        No interviews scheduled.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<style>

.dashboard-stat-card{
    border-radius:22px;
    border:1px solid var(--border);
}

.dashboard-stat-label{
    color:var(--text-light);
    margin-bottom:10px;
    font-size:14px;
    font-weight:600;
}

.dashboard-stat-number{
    color:var(--text);
    font-size:34px;
    font-weight:800;
}

.dashboard-small-text{
    color:var(--text-light);
    font-size:12px;
}

.progress-track{
    width:100%;
    height:10px;
    background:var(--border);
    border-radius:20px;
    overflow:hidden;
    margin-top:12px;
    margin-bottom:10px;
}

.progress-fill{
    height:100%;
    border-radius:20px;
}

.dashboard-table-header{
    padding:24px;
    border-bottom:1px solid var(--border);
}

.dashboard-table-title{
    margin:0;
    color:var(--text);
    font-size:24px;
    font-weight:800;
}

.dashboard-table-subtitle{
    margin-top:6px;
    color:var(--text-light);
    font-size:14px;
}

.dashboard-table{
    width:100%;
    border-collapse:collapse;
    min-width:750px;
}

.dashboard-table thead{
    background:var(--table-head);
}

.dashboard-table thead th{
    text-align:left;
    padding:18px 20px;
    color:var(--text);
    font-size:13px;
    font-weight:800;
    letter-spacing:0.4px;
    border-bottom:1px solid var(--border);
    white-space:nowrap;
}

.dashboard-table tbody td{
    padding:20px;
    border-bottom:1px solid var(--border);
    vertical-align:middle;
}

.dashboard-table tbody tr{
    transition:0.2s ease;
}

.dashboard-table tbody tr:hover{
    background:rgba(255,255,255,0.03);
}

body.dark-mode .dashboard-table tbody tr:hover{
    background:rgba(255,255,255,0.02);
}

.status-pill{
    padding:8px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    display:inline-block;
}

.status-success{
    background:rgba(34,197,94,0.12);
    color:#22c55e;
    border:1px solid rgba(34,197,94,0.25);
}

.status-danger{
    background:rgba(239,68,68,0.12);
    color:#ef4444;
    border:1px solid rgba(239,68,68,0.25);
}

.status-warning{
    background:rgba(245,158,11,0.12);
    color:#f59e0b;
    border:1px solid rgba(245,158,11,0.25);
}

.mode-pill{
    padding:8px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
    display:inline-block;
    letter-spacing:0.3px;
}

.mode-online{
    background:#111;
    color:white;
    border:1px solid #111;
}

.mode-offline{
    background:white;
    color:black;
    border:1px solid #d1d5db;
}

body.dark-mode .mode-online{
    background:white;
    color:black;
    border:1px solid white;
}

body.dark-mode .mode-offline{
    background:#111827;
    color:white;
    border:1px solid #374151;
}

@media(max-width:900px){

    h1{
        font-size:28px !important;
    }

}

@media(max-width:700px){

    .card{
        padding:18px !important;
    }

    .dashboard-table-header{
        padding:20px;
    }

    .dashboard-table-title{
        font-size:21px !important;
    }

    .dashboard-table{
        min-width:680px;
    }

    .dashboard-table thead th{
        padding:15px;
        font-size:12px;
    }

    .dashboard-table tbody td{
        padding:15px;
        font-size:14px;
        white-space:nowrap;
    }

}

@media(max-width:500px){

    h1{
        font-size:24px !important;
    }

    .card h2{
        font-size:20px !important;
    }

    .card{
        border-radius:18px !important;
    }

}

</style>

@endsection