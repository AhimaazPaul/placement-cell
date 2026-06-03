@php
    $isSaved = auth()->user()
        ->savedJobs()
        ->where('job_posting_id', $job->id)
        ->exists();
@endphp

<div class="card"
     style="padding:18px; cursor:pointer; border-radius:16px;"
     onclick="openModal('jobModal{{ $job->id }}')">

    {{-- TITLE ROW --}}
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;">

        <div>
            <h3 style="margin:0;font-size:18px;font-weight:700;">
                {{ $job->title }}
            </h3>

            <p style="margin:4px 0;color:var(--text-light);font-size:13px;">
                {{ $job->company->name }}
            </p>
        </div>

        <div style="text-align:right;font-size:12px;color:var(--text-light);">
            Deadline<br>
            <strong style="color:var(--text);">
                {{ \Carbon\Carbon::parse($job->deadline)->format('d M') }}
            </strong>
        </div>

    </div>

    {{-- DESCRIPTION --}}
    <p style="margin-top:10px;font-size:13px;color:var(--text-light);">
        {{ \Illuminate\Support\Str::limit($job->description, 100) }}
    </p>

    {{-- FOOTER --}}
    <div style="margin-top:12px;font-size:12px;font-weight:600;color:var(--text);">
        Click to view details →
    </div>

</div>


{{-- MODAL --}}
<div id="jobModal{{ $job->id }}"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);
            z-index:999;align-items:center;justify-content:center;">

    <div style="background:var(--card);width:90%;max-width:650px;
                border-radius:16px;padding:22px;position:relative;">

        <span onclick="closeModal('jobModal{{ $job->id }}')"
              style="position:absolute;right:15px;top:10px;cursor:pointer;font-size:22px;">
            ×
        </span>

        <h2 style="margin-bottom:5px;">{{ $job->title }}</h2>
        <p style="color:var(--text-light);">{{ $job->company->name }}</p>

        <hr style="margin:12px 0;">

        <p style="font-size:14px;line-height:1.6;">
            {{ $job->description }}
        </p>

        <p><strong>Eligibility:</strong> {{ $job->eligibility }}</p>
        <p><strong>Salary:</strong> {{ $job->salary }}</p>
        <p><strong>Location:</strong> {{ $job->location }}</p>
        <p><strong>Skills:</strong> {{ $job->skills }}</p>

        <div style="margin-top:18px;display:flex;gap:10px;">

            <form method="POST" action="/apply/{{ $job->id }}">
                @csrf
                <button class="btn">Apply</button>
            </form>

            <form method="POST" action="/save-job/{{ $job->id }}">
                @csrf
                <button class="btn btn-outline"
                        style="{{ $isSaved ? 'background:#111;color:#fff;border:none;' : '' }}">
                    {{ $isSaved ? 'Saved ✓' : 'Save Job' }}
                </button>
            </form>

        </div>

    </div>
</div>