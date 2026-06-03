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
            font-size:32px;
            margin-bottom:6px;
            color:var(--text);
        ">
            Saved Jobs
        </h1>

        <p style="
            color:var(--text-light);
            font-size:15px;
        ">
            Your bookmarked opportunities
        </p>

    </div>

    <div style="
        background:var(--text);
        color:var(--bg);
        padding:10px 18px;
        border-radius:12px;
        font-size:14px;
        font-weight:600;
    ">

        {{ $savedJobs->count() }} Saved

    </div>

</div>

{{-- SAVED JOBS --}}
@forelse($savedJobs as $saved)

    @php
        $job = $saved->job;

        $applied = \App\Models\Application::where('user_id', auth()->id())
            ->where('job_posting_id', $job->id)
            ->exists();
    @endphp

    {{-- ================= IMPROVED CARD (MATCH JOB PAGE STYLE) ================= --}}
    <div class="card"
         style="
            padding:22px;
            border-radius:20px;
            margin-bottom:18px;
            cursor:pointer;
            transition:0.2s ease;
            border:1px solid var(--border);
         "
         onclick="openModal('savedModal{{ $job->id }}')">

        <div style="display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;">

            {{-- LEFT --}}
            <div>

                <h3 style="
                    margin:0;
                    font-size:20px;
                    font-weight:800;
                    color:var(--text);
                ">
                    {{ $job->title }}
                </h3>

                <p style="
                    margin:5px 0;
                    color:var(--text-light);
                    font-weight:500;
                ">
                    {{ $job->company->name }}
                </p>

                <p style="
                    margin:0;
                    color:var(--text-light);
                    font-size:14px;
                ">
                    {{ \Illuminate\Support\Str::limit($job->description, 120) }}
                </p>

            </div>

            {{-- RIGHT --}}
            <div style="text-align:right;">

                <div style="font-size:13px;color:var(--text-light);">
                    Deadline
                </div>

                <div style="font-weight:700;color:var(--text);">
                    {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                </div>

                <div style="
                    margin-top:8px;
                    background:rgba(0,0,0,0.85);
                    color:white;
                    padding:5px 10px;
                    border-radius:999px;
                    font-size:11px;
                    display:inline-block;
                ">
                    SAVED
                </div>

            </div>

        </div>

        <div style="
            margin-top:12px;
            color:var(--text);
            font-weight:600;
            font-size:13px;
        ">
            Click to view details →
        </div>

    </div>

    {{-- ================= MODAL ================= --}}
    <div id="savedModal{{ $job->id }}"
         style="
            display:none;
            position:fixed;
            top:0;left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.6);
            z-index:999;
            align-items:center;
            justify-content:center;
         ">

        <div style="
            background:var(--card);
            width:90%;
            max-width:700px;
            border-radius:18px;
            padding:25px;
            position:relative;
            color:var(--text);
        ">

            <span onclick="closeModal('savedModal{{ $job->id }}')"
                  style="
                    position:absolute;
                    right:15px;
                    top:10px;
                    cursor:pointer;
                    font-size:22px;
                    color:var(--text);
                  ">
                ×
            </span>

            <h2 style="margin-bottom:10px;">{{ $job->title }}</h2>
            <p style="color:var(--text-light);">{{ $job->company->name }}</p>

            <hr>

            <p style="margin-top:15px;line-height:1.7;">
                {{ $job->description }}
            </p>

            <p><strong>Eligibility:</strong> {{ $job->eligibility }}</p>
            <p><strong>Salary:</strong> {{ $job->salary }}</p>
            <p><strong>Location:</strong> {{ $job->location }}</p>
            <p><strong>Skills:</strong> {{ $job->skills }}</p>

            <div style="margin-top:20px;display:flex;gap:10px;">

                @if($applied)

                    <button class="btn"
                            disabled
                            style="background:#9ca3af;cursor:not-allowed;">
                        Applied
                    </button>

                @else

                    <form method="POST" action="/apply/{{ $job->id }}">
                        @csrf
                        <button class="btn">
                            Apply Now
                        </button>
                    </form>

                @endif

                <form method="POST" action="/save-job/{{ $job->id }}">
                    @csrf
                    <button class="btn btn-outline">
                        Remove Saved
                    </button>
                </form>

            </div>

        </div>

    </div>

@empty

    <div class="card">

        <div style="text-align:center;padding:80px 20px;">

            <div style="font-size:65px;margin-bottom:20px;">☆</div>

            <h2 style="font-size:28px;margin-bottom:12px;color:var(--text);">
                No Saved Jobs
            </h2>

            <p style="color:var(--text-light);line-height:1.8;max-width:500px;margin:auto;">
                Save jobs you're interested in and quickly access them later.
            </p>

            <a href="/student/jobs"
               class="btn"
               style="margin-top:25px;display:inline-block;">
                Browse Jobs
            </a>

        </div>

    </div>

@endforelse

{{-- ================= JS ================= --}}
<script>
function openModal(id){
    document.getElementById(id).style.display = "flex";
}

function closeModal(id){
    document.getElementById(id).style.display = "none";
}
</script>

@endsection