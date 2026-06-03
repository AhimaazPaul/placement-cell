@extends('layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:32px;
    flex-wrap:wrap;
    gap:18px;
">

    <div>

        <div style="
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(37,99,235,0.10);
            color:#2563eb;
            font-size:13px;
            font-weight:700;
            margin-bottom:14px;
        ">
            🚀 Career Opportunities
        </div>

        <h1 style="
            margin-bottom:8px;
            font-size:36px;
            font-weight:800;
            letter-spacing:-1px;
            color:var(--text);
            line-height:1.1;
        ">
            Available Job Postings
        </h1>

        <p style="
            color:var(--text-light);
            font-size:15px;
            max-width:650px;
            line-height:1.7;
        ">
            Explore job opportunities, apply instantly and discover roles that match your skills and career goals
        </p>

    </div>

    <a href="/student/saved-jobs"
       class="btn"
       style="
            width:auto;
            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            padding:14px 20px;
            border-radius:16px;
            font-weight:700;
            box-shadow:0 10px 25px rgba(0,0,0,0.10);
       ">
        ⭐ Saved Jobs
    </a>

</div>

{{-- ================= FILTER CARD ================= --}}
<div class="card jobs-filter-card"
     style="
        margin-bottom:34px;
        padding:30px;
        border-radius:28px;
        border:1px solid var(--border);
        position:relative;
        overflow:hidden;
     ">

    <div style="
        position:absolute;
        top:-80px;
        right:-80px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:rgba(37,99,235,0.06);
    "></div>

    <form method="GET" action="/student/jobs" style="position:relative;z-index:2;">

        {{-- FILTER HEADER --}}
        <div style="
            margin-bottom:22px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:10px;
        ">

            <div>

                <h3 style="
                    margin:0;
                    font-size:22px;
                    font-weight:800;
                    color:var(--text);
                ">
                    Filter Jobs
                </h3>

                <p style="
                    margin:6px 0 0;
                    color:var(--text-light);
                    font-size:14px;
                ">
                    Narrow down job opportunities using filters
                </p>

            </div>

            <div style="
                background:rgba(37,99,235,0.10);
                color:#2563eb;
                padding:10px 14px;
                border-radius:14px;
                font-size:13px;
                font-weight:700;
            ">
                {{ $jobs->total() ?? count($jobs) }} Jobs Found
            </div>

        </div>

        <div class="filter-grid" style="
            display:grid;
            grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;
            gap:16px;
            align-items:end;
        ">

            {{-- SEARCH --}}
            <div class="filter-group">

                <label>
                    Search Job
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by title...">

            </div>

            {{-- COMPANY --}}
            <div class="filter-group">

                <label>
                    Company
                </label>

                <select name="company_id">

                    <option value="">
                        All Companies
                    </option>

                    @foreach($companies as $company)

                        <option value="{{ $company->id }}"
                            {{ request('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- LOCATION --}}
            <div class="filter-group">

                <label>
                    Location
                </label>

                <input type="text"
                       name="location"
                       value="{{ request('location') }}"
                       placeholder="City">

            </div>

            {{-- SKILLS --}}
            <div class="filter-group">

                <label>
                    Skills
                </label>

                <input type="text"
                       name="skills"
                       value="{{ request('skills') }}"
                       placeholder="PHP, Java">

            </div>

            {{-- SALARY --}}
            <div class="filter-group">

                <label>
                    Salary
                </label>

                <input type="text"
                       name="salary"
                       value="{{ request('salary') }}"
                       placeholder="6 LPA">

            </div>

            {{-- BUTTON --}}
            <div style="display:flex;align-items:end;">

                <button class="btn"
                        style="
                            width:100%;
                            height:52px;
                            border-radius:16px;
                            font-weight:700;
                            box-shadow:0 10px 20px rgba(0,0,0,0.10);
                        ">
                    Apply
                </button>

            </div>

        </div>

    </form>

</div>

{{-- ================= JOBS HEADER ================= --}}
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:12px;
">

    <h2 style="
        font-size:26px;
        font-weight:800;
        color:var(--text);
        margin:0;
    ">
        All Jobs
    </h2>

    <div style="
        color:var(--text-light);
        font-size:14px;
        font-weight:600;
    ">
        Click on any card to view complete details
    </div>

</div>

{{-- ================= JOBS GRID ================= --}}
<div class="jobs-grid">

@forelse($jobs as $job)

    @php
        $isRecommended = isset($job->score) && $job->score > 0;

        $isSaved = in_array($job->id, $savedJobIds ?? []);

        $isApplied = \App\Models\Application::where('user_id', auth()->id())
                        ->where('job_posting_id', $job->id)
                        ->exists();
    @endphp

    <div class="job-card"
         onclick="openModal('jobModal{{ $job->id }}')">

        {{-- TOP --}}
        <div style="
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:14px;
            margin-bottom:18px;
        ">

            <div style="flex:1;min-width:0;">

                @if($isRecommended)

                    <div style="margin-bottom:12px;">

                        <span class="recommend-badge">
                            ⭐ Recommended
                        </span>

                    </div>

                @endif

                <h3 class="job-title">
                    {{ $job->title }}
                </h3>

                <p class="company-name">
                    {{ $job->company->name }}
                </p>

            </div>

            @if($isApplied)

                <div class="applied-badge">
                    Applied ✓
                </div>

            @endif

        </div>

        {{-- DESCRIPTION --}}
        <p class="job-description">
            {{ Str::limit($job->description, 110) }}
        </p>

        {{-- INFO ROW --}}
        <div class="job-info-row">

            <div class="job-pill">
                📍 {{ $job->location ?? 'Remote' }}
            </div>

            <div class="job-pill">
                💰 {{ $job->salary ?? 'Not Mentioned' }}
            </div>

        </div>

        {{-- SKILLS --}}
        @if($job->skills)

            <div style="
                display:flex;
                gap:8px;
                flex-wrap:wrap;
                margin-bottom:18px;
            ">

                @foreach(explode(',', $job->skills) as $skill)

                    <span class="skill-tag">
                        {{ trim($skill) }}
                    </span>

                @endforeach

            </div>

        @endif

        {{-- FOOTER --}}
        <div class="job-footer">

            <div>

                <div class="deadline-label">
                    Application Deadline
                </div>

                <div class="deadline-date">
                    {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                </div>

            </div>

            <div class="view-details">
                View Details →
            </div>

        </div>

    </div>

    {{-- ================= MODAL ================= --}}
    <div id="jobModal{{ $job->id }}"
         class="job-modal-overlay">

        <div class="job-modal-box">

            <button onclick="closeModal('jobModal{{ $job->id }}')"
                    class="modal-close-btn">
                ×
            </button>

            <div style="margin-bottom:20px;">

                @if($isRecommended)

                    <div style="margin-bottom:14px;">

                        <span class="recommend-badge">
                            ⭐ Recommended Match
                        </span>

                    </div>

                @endif

                <h2 style="
                    margin:0 0 8px;
                    font-size:30px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $job->title }}
                </h2>

                <p style="
                    color:var(--text-light);
                    font-size:16px;
                    margin:0;
                ">
                    {{ $job->company->name }}
                </p>

            </div>

            <div class="modal-info-grid">

                <div class="modal-info-card">
                    <div class="modal-info-label">Salary</div>
                    <div class="modal-info-value">
                        {{ $job->salary }}
                    </div>
                </div>

                <div class="modal-info-card">
                    <div class="modal-info-label">Location</div>
                    <div class="modal-info-value">
                        {{ $job->location }}
                    </div>
                </div>

                <div class="modal-info-card">
                    <div class="modal-info-label">Deadline</div>
                    <div class="modal-info-value">
                        {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                    </div>
                </div>

                <div class="modal-info-card">
                    <div class="modal-info-label">Eligibility</div>
                    <div class="modal-info-value">
                        {{ $job->eligibility }}
                    </div>
                </div>

            </div>

            <div style="margin-top:25px;">

                <h3 class="modal-section-title">
                    Job Description
                </h3>

                <p class="modal-paragraph">
                    {{ $job->description }}
                </p>

            </div>

            <div style="margin-top:25px;">

                <h3 class="modal-section-title">
                    Required Skills
                </h3>

                <div style="
                    display:flex;
                    flex-wrap:wrap;
                    gap:10px;
                    margin-top:12px;
                ">

                    @foreach(explode(',', $job->skills) as $skill)

                        <span class="skill-tag">
                            {{ trim($skill) }}
                        </span>

                    @endforeach

                </div>

            </div>

            {{-- ACTIONS --}}
            <div style="
                margin-top:35px;
                display:flex;
                gap:12px;
                flex-wrap:wrap;
            ">

                @if($isApplied)

                    <button class="btn"
                            disabled
                            style="
                                width:auto;
                                border-radius:14px;
                                background:#16a34a;
                                color:white;
                                cursor:not-allowed;
                                opacity:0.95;
                                padding:14px 20px;
                            ">
                        Applied ✓
                    </button>

                @else

                    <form method="POST" action="/apply/{{ $job->id }}">
                        @csrf

                        <button class="btn"
                                style="
                                    width:auto;
                                    border-radius:14px;
                                    padding:14px 22px;
                                ">
                            Apply Now
                        </button>

                    </form>

                @endif

                @if($isSaved)

                    <button class="btn"
                            disabled
                            style="
                                width:auto;
                                border-radius:14px;
                                background:#111827;
                                color:white;
                                cursor:not-allowed;
                                opacity:0.95;
                                padding:14px 20px;
                            ">
                        Saved ✓
                    </button>

                @else

                    <form method="POST" action="/save-job/{{ $job->id }}">
                        @csrf

                        <button class="btn btn-outline"
                                style="
                                    width:auto;
                                    border-radius:14px;
                                    padding:14px 22px;
                                ">
                            Save Job
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

@empty

    <div class="card"
         style="
            text-align:center;
            padding:70px 20px;
            border-radius:28px;
        ">

        <div style="
            font-size:55px;
            margin-bottom:20px;
        ">
            📭
        </div>

        <h2 style="
            margin-bottom:10px;
            color:var(--text);
        ">
            No Job Postings Found
        </h2>

        <p style="
            color:var(--text-light);
            font-size:15px;
        ">
            Try changing filters or check again later
        </p>

    </div>

@endforelse

</div>

<script>

function openModal(id){

    document.getElementById(id).style.display = "flex";

    document.body.style.overflow = "hidden";
}

function closeModal(id){

    document.getElementById(id).style.display = "none";

    document.body.style.overflow = "auto";
}

window.onclick = function(event){

    document.querySelectorAll('.job-modal-overlay').forEach(modal => {

        if(event.target === modal){

            modal.style.display = "none";

            document.body.style.overflow = "auto";
        }

    });

}

</script>

@if ($jobs->hasPages())

    <div style="
        margin-top:40px;
        display:flex;
        justify-content:center;
        gap:10px;
        flex-wrap:wrap;
    ">

        @if ($jobs->onFirstPage())

            <span class="pagination-disabled">
                Previous
            </span>

        @else

            <a href="{{ $jobs->previousPageUrl() }}"
               class="pagination-btn">
                Previous
            </a>

        @endif

        @foreach ($jobs->getUrlRange(1, $jobs->lastPage()) as $page => $url)

            @if ($page == $jobs->currentPage())

                <span class="pagination-active">
                    {{ $page }}
                </span>

            @else

                <a href="{{ $url }}"
                   class="pagination-number">
                    {{ $page }}
                </a>

            @endif

        @endforeach

        @if ($jobs->hasMorePages())

            <a href="{{ $jobs->nextPageUrl() }}"
               class="pagination-btn">
                Next
            </a>

        @else

            <span class="pagination-disabled">
                Next
            </span>

        @endif

    </div>

@endif

<style>

.jobs-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(340px,1fr));
    gap:22px;
}

.job-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:26px;
    padding:24px;
    cursor:pointer;
    transition:0.25s ease;
    position:relative;
    overflow:hidden;
}

.job-card:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
}

.job-title{
    margin:0 0 6px;
    font-size:22px;
    font-weight:800;
    color:var(--text);
    line-height:1.3;
}

.company-name{
    margin:0;
    color:var(--text-light);
    font-size:14px;
    font-weight:600;
}

.job-description{
    color:var(--text-light);
    line-height:1.7;
    font-size:14px;
    margin-bottom:18px;
}

.job-info-row{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-bottom:18px;
}

.job-pill{
    padding:10px 14px;
    border-radius:14px;
    background:rgba(0,0,0,0.04);
    font-size:13px;
    font-weight:700;
    color:var(--text);
}

.skill-tag{
    padding:8px 12px;
    border-radius:999px;
    background:rgba(37,99,235,0.10);
    color:#2563eb;
    font-size:12px;
    font-weight:700;
}

.job-footer{
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    gap:12px;
    margin-top:auto;
}

.deadline-label{
    color:var(--text-light);
    font-size:12px;
    margin-bottom:4px;
}

.deadline-date{
    font-size:15px;
    font-weight:800;
    color:var(--text);
}

.view-details{
    font-size:13px;
    font-weight:700;
    color:#2563eb;
}

.recommend-badge{
    background:rgba(34,197,94,0.14);
    color:#16a34a;
    border:1px solid rgba(34,197,94,0.25);
    padding:7px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
}

.applied-badge{
    background:rgba(34,197,94,0.14);
    color:#16a34a;
    border:1px solid rgba(34,197,94,0.25);
    padding:8px 12px;
    border-radius:14px;
    font-size:12px;
    font-weight:800;
    white-space:nowrap;
}

.filter-group label{
    display:block;
    margin-bottom:8px;
    font-size:13px;
    font-weight:700;
    color:var(--text);
}

.filter-group input,
.filter-group select{
    width:100%;
    height:52px;
    border-radius:16px;
    border:1px solid var(--border);
    background:var(--card);
    color:var(--text);
    padding:0 14px;
    font-size:14px;
}

.filter-group input:focus,
.filter-group select:focus{
    outline:none;
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,0.08);
}

.job-modal-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.65);
    z-index:9999;
    align-items:center;
    justify-content:center;
    padding:20px;
    backdrop-filter:blur(4px);
}

.job-modal-box{
    background:var(--card);
    width:100%;
    max-width:850px;
    border-radius:28px;
    padding:34px;
    position:relative;
    max-height:90vh;
    overflow-y:auto;
    border:1px solid var(--border);
}

.modal-close-btn{
    position:absolute;
    top:18px;
    right:18px;
    width:42px;
    height:42px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:22px;
    background:rgba(0,0,0,0.06);
    color:var(--text);
}

.modal-info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:14px;
    margin-top:20px;
}

.modal-info-card{
    padding:18px;
    border-radius:18px;
    background:rgba(0,0,0,0.03);
    border:1px solid var(--border);
}

.modal-info-label{
    font-size:12px;
    color:var(--text-light);
    margin-bottom:6px;
}

.modal-info-value{
    font-size:15px;
    font-weight:800;
    color:var(--text);
    line-height:1.5;
}

.modal-section-title{
    margin:0 0 12px;
    font-size:20px;
    font-weight:800;
    color:var(--text);
}

.modal-paragraph{
    color:var(--text-light);
    line-height:1.8;
    font-size:15px;
}

.pagination-btn,
.pagination-number,
.pagination-active,
.pagination-disabled{
    min-width:44px;
    height:44px;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:0 16px;
    border-radius:14px;
    font-weight:700;
    text-decoration:none;
}

.pagination-btn{
    background:#111827;
    color:white;
}

.pagination-number{
    border:1px solid var(--border);
    color:var(--text);
}

.pagination-active{
    background:#111827;
    color:white;
}

.pagination-disabled{
    background:#e5e7eb;
    color:#9ca3af;
}

@media(max-width:1200px){

    .filter-grid{
        grid-template-columns:1fr 1fr 1fr !important;
    }

}

@media(max-width:850px){

    .filter-grid{
        grid-template-columns:1fr 1fr !important;
    }

    .job-modal-box{
        padding:26px;
    }

}

@media(max-width:650px){

    .filter-grid{
        grid-template-columns:1fr !important;
    }

    .jobs-grid{
        grid-template-columns:1fr;
    }

    .job-footer{
        flex-direction:column;
        align-items:flex-start;
    }

    .job-modal-box{
        padding:22px;
    }

    .job-title{
        font-size:20px;
    }

}

</style>

@endsection