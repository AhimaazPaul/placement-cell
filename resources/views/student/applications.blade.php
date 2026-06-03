@extends('layouts.app')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
    margin-bottom:28px;
">

    <div>

        <h1 style="
            font-size:34px;
            font-weight:800;
            color:var(--text);
            margin-bottom:6px;
            letter-spacing:-0.5px;
        ">
            My Applications
        </h1>

        <p style="
            color:var(--text-light);
            font-size:15px;
        ">
            Track all your applications and interview progress
        </p>

    </div>

</div>

{{-- ================= STATS ================= --}}
<div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:25px;
">

    <div class="stat-card">
        <div class="stat-title">Total Applications</div>
        <div class="stat-value">
            {{ $stats->total ?? 0 }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Selected</div>
        <div class="stat-value success-text">
            {{ $stats->selected ?? 0 }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Pending</div>
        <div class="stat-value warning-text">
            {{ $stats->pending ?? 0 }}
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Rejected</div>
        <div class="stat-value danger-text">
            {{ $stats->rejected ?? 0 }}
        </div>
    </div>

</div>

{{-- ================= SEARCH + FILTER ================= --}}
<div class="card"
     style="
        padding:22px;
        border-radius:22px;
        margin-bottom:24px;
     ">

    <form method="GET" action="">

        <div style="
            display:grid;
            grid-template-columns:2fr 1fr auto;
            gap:14px;
            align-items:end;
        " class="filter-grid">

            <div>

                <label class="filter-label">
                    Search Applications
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search company or role..."
                       class="modern-input">

            </div>

            <div>

                <label class="filter-label">
                    Status
                </label>

                <select name="status"
                        class="modern-input">

                    <option value="">All Status</option>

                    <option value="applied"
                        {{ request('status') == 'applied' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="selected"
                        {{ request('status') == 'selected' ? 'selected' : '' }}>
                        Selected
                    </option>

                    <option value="rejected"
                        {{ request('status') == 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                </select>

            </div>

            <button class="btn"
                    style="
                        height:48px;
                        border-radius:14px;
                        padding:0 24px;
                    ">
                Apply
            </button>

        </div>

    </form>

</div>

{{-- ================= APPLICATION CARDS ================= --}}
<div style="
    display:flex;
    flex-direction:column;
    gap:16px;
">

@forelse($applications as $application)

    <div class="application-card">

        {{-- STATUS BORDER --}}
        <div class="
            status-side-bar
            @if($application->status == 'selected')
                status-success
            @elseif($application->status == 'rejected')
                status-danger
            @else
                status-warning
            @endif
        "></div>

        {{-- TOP --}}
        <div style="
            display:flex;
            justify-content:space-between;
            gap:18px;
            flex-wrap:wrap;
            margin-bottom:18px;
        ">

            <div>

                <div style="
                    display:flex;
                    align-items:center;
                    gap:10px;
                    flex-wrap:wrap;
                    margin-bottom:6px;
                ">

                    <h2 class="job-title">
                        {{ $application->jobPosting->title }}
                    </h2>

                    @if($application->status == 'selected')

                        <span class="badge success-badge">
                            ✓ Selected
                        </span>

                    @elseif($application->status == 'rejected')

                        <span class="badge danger-badge">
                            ✕ Rejected
                        </span>

                    @else

                        <span class="badge warning-badge">
                            ⏳ Pending
                        </span>

                    @endif

                </div>

                <div class="company-name">
                    {{ $application->jobPosting->company->name }}
                </div>

            </div>

            <div class="salary-box">
                {{ $application->jobPosting->salary }}
            </div>

        </div>

        {{-- APPLICATION TIMELINE --}}
        <div class="timeline-wrapper">

            {{-- APPLIED --}}
            <div class="timeline-item active-timeline">

                <div class="timeline-circle active-circle">
                    ✓
                </div>

                <div class="timeline-content">

                    <div class="timeline-title">
                        Applied
                    </div>

                    <div class="timeline-date">
                        {{ $application->created_at->format('d M Y') }}
                    </div>

                </div>

            </div>

            <div class="timeline-line active-line"></div>

            {{-- INTERVIEW --}}
            <div class="timeline-item
                {{ $application->interview ? 'active-timeline' : '' }}
            ">

                <div class="timeline-circle
                    {{ $application->interview ? 'active-circle' : '' }}
                ">
                    @if($application->interview)
                        ✓
                    @else
                        2
                    @endif
                </div>

                <div class="timeline-content">

                    <div class="timeline-title">
                        Interview
                    </div>

                    @if($application->interview)

                        <div class="timeline-date">
                            {{ \Carbon\Carbon::parse($application->interview->interview_date)->format('d M Y • h:i A') }}
                        </div>

                        <div class="small-text">
                            {{ ucfirst($application->interview->mode) }}
                        </div>

                    @else

                        <div class="timeline-date muted-text">
                            Waiting
                        </div>

                    @endif

                </div>

            </div>

            <div class="timeline-line
                {{ in_array($application->status,['selected','rejected']) ? 'active-line' : '' }}
            "></div>

            {{-- FINAL STATUS --}}
            <div class="timeline-item
                {{ in_array($application->status,['selected','rejected']) ? 'active-timeline' : '' }}
            ">

                <div class="timeline-circle

                    @if($application->status == 'selected')
                        success-circle
                    @elseif($application->status == 'rejected')
                        danger-circle
                    @endif

                ">

                    @if($application->status == 'selected')

                        ✓

                    @elseif($application->status == 'rejected')

                        ✕

                    @else

                        3

                    @endif

                </div>

                <div class="timeline-content">

                    <div class="timeline-title">
                        Final Status
                    </div>

                    @if($application->status == 'selected')

                        <div class="timeline-date success-text">
                            Congratulations
                        </div>

                    @elseif($application->status == 'rejected')

                        <div class="timeline-date danger-text">
                            Not Selected
                        </div>

                    @else

                        <div class="timeline-date warning-text">
                            Under Review
                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- DETAILS --}}
        <div class="details-grid">

            <div class="detail-card">

                <div class="detail-label">
                    Applied Date
                </div>

                <div class="detail-value">
                    {{ $application->created_at->format('d M Y') }}
                </div>

            </div>

            <div class="detail-card">

                <div class="detail-label">
                    Deadline
                </div>

                <div class="detail-value">
                    {{ \Carbon\Carbon::parse($application->jobPosting->deadline)->format('d M Y') }}
                </div>

            </div>

            <div class="detail-card">

                <div class="detail-label">
                    Interview Status
                </div>

                @if($application->interview)

                    <div class="detail-value success-text">
                        Scheduled
                    </div>

                    <div class="small-text">
                        {{ \Carbon\Carbon::parse($application->interview->interview_date)->format('d M Y • h:i A') }}
                    </div>

                    <div class="small-text">
                        {{ ucfirst($application->interview->mode) }}
                    </div>

                @else

                    <div class="detail-value muted-text">
                        Not Scheduled
                    </div>

                @endif

            </div>

            <div class="detail-card">

                <div class="detail-label">
                    Current Status
                </div>

                @if($application->status == 'selected')

                    <div class="detail-value success-text">
                        Selected
                    </div>

                @elseif($application->status == 'rejected')

                    <div class="detail-value danger-text">
                        Rejected
                    </div>

                @else

                    <div class="detail-value warning-text">
                        Application Under Review
                    </div>

                @endif

            </div>

        </div>

        {{-- ACTIONS --}}
        <div style="
            display:flex;
            justify-content:flex-end;
            margin-top:18px;
        ">

            @if($application->status != 'selected')

                <button
                    type="button"
                    onclick="openWithdrawModal({{ $application->id }})"
                    class="withdraw-btn">

                    Withdraw

                </button>

                <form
                    id="withdraw-form-{{ $application->id }}"
                    method="POST"
                    action="/student/application/{{ $application->id }}/withdraw"
                    style="display:none;">

                    @csrf

                </form>

            @else

                <div class="locked-text">
                    Application Locked
                </div>

            @endif

        </div>

    </div>

@empty

    <div class="card"
         style="
            padding:80px 20px;
            text-align:center;
            border-radius:24px;
         ">

        <div style="
            font-size:60px;
            margin-bottom:16px;
        ">
            📄
        </div>

        <h2 style="
            margin-bottom:8px;
            color:var(--text);
        ">
            No Applications Found
        </h2>

        <p style="
            color:var(--text-light);
        ">
            Start applying for jobs to track them here.
        </p>

    </div>

@endforelse

</div>

{{-- ================= PAGINATION ================= --}}
@if ($applications->hasPages())

<div style="
    margin-top:35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
">

    <div style="
        color:var(--text-light);
        font-size:14px;
    ">
        Showing
        {{ $applications->firstItem() }}
        -
        {{ $applications->lastItem() }}
        of
        {{ $applications->total() }}
        applications
    </div>

    <div style="
        display:flex;
        gap:8px;
        flex-wrap:wrap;
    ">

        @if ($applications->onFirstPage())

            <span class="pagination-disabled">
                Previous
            </span>

        @else

            <a href="{{ $applications->previousPageUrl() }}"
               class="pagination-btn">
                Previous
            </a>

        @endif

        @foreach ($applications->getUrlRange(1, $applications->lastPage()) as $page => $url)

            @if ($page == $applications->currentPage())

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

        @if ($applications->hasMorePages())

            <a href="{{ $applications->nextPageUrl() }}"
               class="pagination-btn">
                Next
            </a>

        @else

            <span class="pagination-disabled">
                Next
            </span>

        @endif

    </div>

</div>

@endif

{{-- ================= MODAL ================= --}}
<div id="withdrawModal"
     class="modal-overlay">

    <div class="modal-box">

        <div class="warning-icon">
            ⚠️
        </div>

        <h2 style="
            margin-bottom:10px;
            color:var(--text);
        ">
            Withdraw Application?
        </h2>

        <p style="
            color:var(--text-light);
            line-height:1.7;
            margin-bottom:25px;
        ">
            This action cannot be undone.
        </p>

        <div style="
            display:flex;
            gap:12px;
        ">

            <button
                onclick="closeWithdrawModal()"
                class="cancel-btn">

                Cancel

            </button>

            <button
                onclick="submitWithdraw()"
                class="confirm-btn">

                Withdraw

            </button>

        </div>

    </div>

</div>

<style>

.application-card{
    position:relative;
    background:var(--card);
    border:1px solid var(--border);
    border-radius:22px;
    padding:22px;
    transition:0.25s ease;
    box-shadow:0 6px 18px rgba(0,0,0,0.04);
    overflow:hidden;
}

.application-card:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.status-side-bar{
    position:absolute;
    left:0;
    top:0;
    width:5px;
    height:100%;
}

.status-success{
    background:#16a34a;
}

.status-warning{
    background:#f59e0b;
}

.status-danger{
    background:#dc2626;
}

.job-title{
    font-size:21px;
    font-weight:800;
    color:var(--text);
    margin:0;
    line-height:1.3;
}

.company-name{
    color:var(--text-light);
    font-size:14px;
}

.salary-box{
    background:rgba(99,102,241,0.08);
    color:#4f46e5;
    padding:10px 16px;
    border-radius:12px;
    font-weight:700;
    height:fit-content;
    font-size:14px;
}

.timeline-wrapper{
    display:flex;
    align-items:flex-start;
    margin-bottom:22px;
    overflow-x:auto;
    padding-bottom:10px;
}

.timeline-item{
    min-width:120px;
    display:flex;
    flex-direction:column;
    align-items:center;
    text-align:center;
}

.timeline-circle{
    width:38px;
    height:38px;
    border-radius:50%;
    background:#e5e7eb;
    color:#6b7280;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
    margin-bottom:10px;
    font-size:14px;
}

.active-circle{
    background:#16a34a;
    color:white;
}

.success-circle{
    background:#16a34a;
    color:white;
}

.danger-circle{
    background:#dc2626;
    color:white;
}

.timeline-line{
    flex:1;
    height:4px;
    background:#e5e7eb;
    margin-top:18px;
    min-width:40px;
}

.active-line{
    background:#16a34a;
}

.timeline-title{
    font-size:13px;
    font-weight:700;
    color:var(--text);
    margin-bottom:4px;
}

.timeline-date{
    font-size:12px;
    color:var(--text-light);
    line-height:1.5;
}

.details-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(170px,1fr));
    gap:12px;
}

.detail-card{
    background:rgba(148,163,184,0.05);
    border:1px solid var(--border);
    border-radius:16px;
    padding:15px;
}

.detail-card:hover{
    background:rgba(148,163,184,0.08);
}

.detail-label{
    color:var(--text-light);
    font-size:13px;
    margin-bottom:8px;
}

.detail-value{
    color:var(--text);
    font-weight:700;
}

.small-text{
    color:var(--text-light);
    font-size:13px;
    margin-top:4px;
}

.badge{
    padding:8px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:700;
}

.success-badge{
    background:rgba(34,197,94,0.15);
    color:#16a34a;
}

.warning-badge{
    background:rgba(245,158,11,0.15);
    color:#d97706;
}

.danger-badge{
    background:rgba(239,68,68,0.15);
    color:#dc2626;
}

.withdraw-btn{
    background:#dc2626;
    color:white;
    border:none;
    padding:11px 18px;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
    transition:0.2s ease;
}

.withdraw-btn:hover{
    opacity:0.9;
}

.locked-text{
    color:var(--text-light);
    font-weight:600;
}

.stat-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:22px;
    padding:22px;
}

.stat-title{
    color:var(--text-light);
    margin-bottom:10px;
}

.stat-value{
    font-size:34px;
    font-weight:800;
    color:var(--text);
}

.success-text{
    color:#16a34a;
}

.warning-text{
    color:#d97706;
}

.danger-text{
    color:#dc2626;
}

.muted-text{
    color:var(--text-light);
}

.filter-label{
    display:block;
    margin-bottom:8px;
    color:var(--text);
    font-size:13px;
    font-weight:600;
}

.modern-input{
    width:100%;
    height:48px;
    border-radius:14px;
    border:1px solid var(--border);
    background:var(--card);
    color:var(--text);
    padding:0 14px;
}

.pagination-btn,
.pagination-number,
.pagination-active,
.pagination-disabled{
    min-width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:12px;
    padding:0 14px;
    font-weight:600;
}

.pagination-btn{
    background:black;
    color:white;
}

.pagination-number{
    border:1px solid var(--border);
    color:var(--text);
}

.pagination-active{
    background:black;
    color:white;
}

.pagination-disabled{
    background:#e5e7eb;
    color:#9ca3af;
}

.modal-overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:9999;
    padding:20px;
}

.modal-box{
    background:var(--card);
    width:100%;
    max-width:420px;
    border-radius:24px;
    padding:30px;
    text-align:center;
}

.warning-icon{
    width:75px;
    height:75px;
    border-radius:50%;
    background:rgba(239,68,68,0.1);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:20px;
    font-size:32px;
}

.cancel-btn,
.confirm-btn{
    flex:1;
    padding:13px;
    border-radius:14px;
    font-weight:700;
    border:none;
    cursor:pointer;
}

.cancel-btn{
    background:transparent;
    border:1px solid var(--border);
    color:var(--text);
}

.confirm-btn{
    background:#dc2626;
    color:white;
}

@media(max-width:900px){

    .details-grid{
        grid-template-columns:1fr 1fr;
    }

}

@media(max-width:700px){

    .filter-grid{
        grid-template-columns:1fr !important;
    }

    .details-grid{
        grid-template-columns:1fr;
    }

    .application-card{
        padding:18px;
    }

    .job-title{
        font-size:18px;
    }

    .salary-box{
        width:100%;
        text-align:center;
    }

    .timeline-wrapper{
        gap:8px;
    }

    .timeline-item{
        min-width:100px;
    }

}

</style>

<script>

let selectedApplicationId = null;

function openWithdrawModal(applicationId){

    selectedApplicationId = applicationId;

    document.getElementById('withdrawModal').style.display = 'flex';
}

function closeWithdrawModal(){

    document.getElementById('withdrawModal').style.display = 'none';

    selectedApplicationId = null;
}

function submitWithdraw(){

    if(selectedApplicationId){

        document.getElementById(
            'withdraw-form-' + selectedApplicationId
        ).submit();
    }
}

</script>

@endsection