@extends('layouts.app')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
    margin-bottom:30px;
">

    <div>

        <h1 style="
            font-size:36px;
            font-weight:800;
            margin-bottom:8px;
            color:var(--text);
            letter-spacing:-0.5px;
        ">
            Admin Dashboard
        </h1>

        <p style="
            color:var(--text-light);
            font-size:15px;
        ">
            Placement system overview, analytics and certificate verification
        </p>

    </div>

    <div style="
        background:var(--card);
        border:1px solid var(--border);
        padding:14px 18px;
        border-radius:18px;
        font-weight:700;
        box-shadow:var(--shadow);
    ">
        Admin Panel
    </div>

</div>

{{-- ================= QUICK ACTIONS ================= --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:28px;
">

    <a href="/admin/companies/create"
       class="card"
       style="
            text-decoration:none;
            transition:0.2s ease;
       ">

        <div style="font-size:32px;margin-bottom:12px;">🏢</div>

        <h3 style="margin-bottom:8px;color:var(--text);">
            Add Company
        </h3>

        <p style="color:var(--text-light);font-size:14px;">
            Create and manage recruiting companies
        </p>

    </a>

    <a href="/admin/jobs/create"
       class="card"
       style="
            text-decoration:none;
            transition:0.2s ease;
       ">

        <div style="font-size:32px;margin-bottom:12px;">💼</div>

        <h3 style="margin-bottom:8px;color:var(--text);">
            Post Jobs
        </h3>

        <p style="color:var(--text-light);font-size:14px;">
            Publish placement opportunities for students
        </p>

    </a>

    <a href="/admin/tests/create"
       class="card"
       style="
            text-decoration:none;
            transition:0.2s ease;
       ">

        <div style="font-size:32px;margin-bottom:12px;">📝</div>

        <h3 style="margin-bottom:8px;color:var(--text);">
            Create Test
        </h3>

        <p style="color:var(--text-light);font-size:14px;">
            Build mock tests and skill assessments
        </p>

    </a>

    <a href="/admin/certificates"
       class="card"
       style="
            text-decoration:none;
            transition:0.2s ease;
       ">

        <div style="font-size:32px;margin-bottom:12px;">📄</div>

        <h3 style="margin-bottom:8px;color:var(--text);">
            Verify Certificates
        </h3>

        <p style="color:var(--text-light);font-size:14px;">
            Approve or reject uploaded student certificates
        </p>

    </a>

</div>

{{-- ================= STATS ================= --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
">

    {{-- STUDENTS --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        ">

            <div>

                <p style="
                    color:var(--text-light);
                    font-size:14px;
                    margin-bottom:6px;
                ">
                    Total Students
                </p>

                <h1 style="
                    font-size:34px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $students }}
                </h1>

            </div>

            <div style="
                width:58px;
                height:58px;
                border-radius:18px;
                background:#111;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:24px;
            ">
                👨‍🎓
            </div>

        </div>

        <p style="color:var(--text-light);font-size:13px;">
            Registered students in the system
        </p>

    </div>

    {{-- COMPANIES --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        ">

            <div>

                <p style="color:var(--text-light);font-size:14px;margin-bottom:6px;">
                    Companies
                </p>

                <h1 style="
                    font-size:34px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $companies }}
                </h1>

            </div>

            <div style="
                width:58px;
                height:58px;
                border-radius:18px;
                background:#1f2937;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:24px;
            ">
                🏢
            </div>

        </div>

        <p style="color:var(--text-light);font-size:13px;">
            Companies actively recruiting
        </p>

    </div>

    {{-- JOBS --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        ">

            <div>

                <p style="color:var(--text-light);font-size:14px;margin-bottom:6px;">
                    Total Jobs
                </p>

                <h1 style="
                    font-size:34px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $jobs }}
                </h1>

            </div>

            <div style="
                width:58px;
                height:58px;
                border-radius:18px;
                background:#374151;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:24px;
            ">
                💼
            </div>

        </div>

        <p style="color:var(--text-light);font-size:13px;">
            Jobs posted by companies
        </p>

    </div>

    {{-- APPLICATIONS --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        ">

            <div>

                <p style="color:var(--text-light);font-size:14px;margin-bottom:6px;">
                    Applications
                </p>

                <h1 style="
                    font-size:34px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $applications }}
                </h1>

            </div>

            <div style="
                width:58px;
                height:58px;
                border-radius:18px;
                background:#4b5563;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:24px;
            ">
                📨
            </div>

        </div>

        <p style="color:var(--text-light);font-size:13px;">
            Total student applications
        </p>

    </div>

    {{-- SELECTED --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        ">

            <div>

                <p style="color:var(--text-light);font-size:14px;margin-bottom:6px;">
                    Selected Students
                </p>

                <h1 style="
                    font-size:34px;
                    font-weight:800;
                    color:#16a34a;
                ">
                    {{ $selected }}
                </h1>

            </div>

            <div style="
                width:58px;
                height:58px;
                border-radius:18px;
                background:#16a34a;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:24px;
            ">
                ✅
            </div>

        </div>

        <p style="color:var(--text-light);font-size:13px;">
            Students shortlisted by companies
        </p>

    </div>

    {{-- INTERVIEWS --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        ">

            <div>

                <p style="color:var(--text-light);font-size:14px;margin-bottom:6px;">
                    Interviews
                </p>

                <h1 style="
                    font-size:34px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $interviews }}
                </h1>

            </div>

            <div style="
                width:58px;
                height:58px;
                border-radius:18px;
                background:#6b7280;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:24px;
            ">
                🎤
            </div>

        </div>

        <p style="color:var(--text-light);font-size:13px;">
            Interviews scheduled so far
        </p>

    </div>

</div>

{{-- ================= ANALYTICS ================= --}}
<div class="card" style="margin-bottom:25px;">

    <h2 style="
        margin-bottom:18px;
        font-size:24px;
        color:var(--text);
    ">
        Placement Insights
    </h2>

    <p style="
        color:var(--text-light);
        line-height:1.9;
        font-size:15px;
    ">

        Your placement system currently manages
        <b>{{ $students }}</b> students,
        <b>{{ $companies }}</b> companies,
        and <b>{{ $jobs }}</b> active jobs.

        Students have submitted
        <b>{{ $applications }}</b> applications,
        while <b>{{ $selected }}</b> students were shortlisted.

        @if($applications > 0)

            Current selection rate:
            <b>{{ round(($selected / $applications) * 100, 1) }}%</b>

        @endif

    </p>

</div>

{{-- ================= TABLE SECTION ================= --}}
<div style="
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
">

    {{-- APPLICATIONS --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:18px;
        ">

            <h2>
                Recent Applications
            </h2>

            <a href="/admin/applications"
               class="btn btn-outline">
                View All
            </a>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>Student</th>

                        <th>Company</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($recentApplications as $app)

                    <tr>

                        <td>
                            {{ $app->user->name }}
                        </td>

                        <td>
                            {{ $app->jobPosting->company->name }}
                        </td>

                        <td>

                            @if($app->status == 'selected')

                                <span class="badge success">
                                    Selected
                                </span>

                            @elseif($app->status == 'rejected')

                                <span class="badge danger">
                                    Rejected
                                </span>

                            @else

                                <span class="badge warning">
                                    Pending
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3">
                            No applications found
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- INTERVIEWS --}}
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:18px;
        ">

            <h2>
                Upcoming Interviews
            </h2>

            <a href="/admin/interviews"
               class="btn btn-outline">
                View All
            </a>

        </div>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>Student</th>

                        <th>Company</th>

                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($recentInterviews as $interview)

                    <tr>

                        <td>
                            {{ $interview->application->user->name }}
                        </td>

                        <td>
                            {{ $interview->application->jobPosting->company->name }}
                        </td>

                        <td>
                            {{ $interview->interview_date ?? 'Not Scheduled' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3">
                            No interviews scheduled
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<style>

.card:hover{
    transform:translateY(-2px);
    transition:0.2s ease;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:14px;
    background:var(--table-head);
    color:var(--text-light);
    font-size:13px;
}

td{
    padding:14px;
    border-top:1px solid var(--border);
    color:var(--text);
}

.badge{
    padding:6px 10px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
}

.success{
    background:#dcfce7;
    color:#166534;
}

.warning{
    background:#fef3c7;
    color:#92400e;
}

.danger{
    background:#fee2e2;
    color:#991b1b;
}

@media(max-width:900px){

    div[style*="grid-template-columns:1fr 1fr"]{
        grid-template-columns:1fr !important;
    }

}

</style>

@endsection