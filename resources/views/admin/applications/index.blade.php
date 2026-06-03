@extends('layouts.app')

@section('content')

{{-- HEADER --}}
<div style="
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:15px;
">

    <div>
        <h1 style="
            font-size:30px;
            margin-bottom:5px;
            color:var(--text);
        ">
            Application Management
        </h1>

        <p style="color:var(--text-light);">
            Manage student applications and recruitment status
        </p>
    </div>

</div>

{{-- FILTERS --}}
<div class="card" style="
    padding:18px;
    border-radius:18px;
    margin-bottom:20px;
">

    <form method="GET" action="/admin/applications">

        <div style="
            display:flex;
            flex-wrap:wrap;
            gap:12px;
            align-items:end;
        ">

            {{-- SEARCH --}}
            <div style="flex:2; min-width:220px;">
                <label style="font-size:13px; color:var(--text-light);">
                    Search Student
                </label>

                <input type="text"
                       name="search"
                       placeholder="Enter student name..."
                       value="{{ request('search') }}"
                       style="
                            height:44px;
                            border-radius:12px;
                            padding:10px 12px;
                            width:100%;
                       ">
            </div>

            {{-- STATUS --}}
            <div style="flex:1; min-width:180px;">
                <label style="font-size:13px; color:var(--text-light);">
                    Status
                </label>

                <select name="status"
                        style="
                            height:44px;
                            border-radius:12px;
                            width:100%;
                        ">

                    <option value="">All</option>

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

            {{-- BUTTON --}}
            <div style="min-width:160px;">
                <button class="btn"
                        style="
                            width:100%;
                            height:44px;
                            border-radius:12px;
                            font-weight:600;
                        ">
                    Apply Filters
                </button>
            </div>

        </div>

    </form>

</div>
{{-- TABLE --}}
<div class="card" style="
    margin-top:20px;
    border-radius:18px;
    overflow:hidden;
    padding:0;
">

    <div style="overflow-x:auto;">

        <table style="
            width:100%;
            border-collapse:separate;
            border-spacing:0;
            min-width:800px;
        ">

            <thead>

                <tr style="
                    background:#f8fafc;
                    text-align:left;
                ">
                    <th style="padding:16px;">Student</th>
                    <th style="padding:16px;">Company</th>
                    <th style="padding:16px;">Job Role</th>
                    <th style="padding:16px;">Status</th>
                    <th style="padding:16px;">Actions</th>
                </tr>

            </thead>

            <tbody>

            @forelse($applications as $application)

                <tr style="
                    border-bottom:1px solid #f1f5f9;
                    transition:0.2s;
                "
                onmouseover="this.style.background='#fafafa'"
                onmouseout="this.style.background='white'">

                    {{-- STUDENT --}}
                    <td style="padding:16px;">

                        <div style="font-weight:700; color:var(--text);">
                            {{ $application->user->name }}
                        </div>

                        <div style="color:var(--text-light); font-size:13px;">
                            {{ $application->user->email }}
                        </div>

                        @if($application->user->resume)

                            <a href="{{ asset('storage/' . $application->user->resume) }}"
                               target="_blank"
                               style="
                                    display:inline-block;
                                    margin-top:6px;
                                    font-size:13px;
                                    color:#2563eb;
                                    font-weight:600;
                               ">
                                View Resume
                            </a>

                        @else
                            <div style="font-size:12px; color:gray; margin-top:5px;">
                                No resume uploaded
                            </div>
                        @endif

                    </td>

                    {{-- COMPANY --}}
                    <td style="padding:16px; color:var(--text);">
                        {{ $application->jobPosting->company->name }}
                    </td>

                    {{-- JOB --}}
                    <td style="padding:16px;">

                        <div style="font-weight:700;">
                            {{ $application->jobPosting->title }}
                        </div>

                        <div style="color:var(--text-light); font-size:13px;">
                            {{ $application->jobPosting->salary }}
                        </div>

                    </td>

                    {{-- STATUS --}}
                    <td style="padding:16px;">

                        @if($application->status == 'selected')
                            <span class="badge badge-selected">Selected</span>

                        @elseif($application->status == 'rejected')
                            <span class="badge badge-rejected">Rejected</span>

                        @else
                            <span class="badge badge-pending">Pending</span>
                        @endif

                    </td>

                    {{-- ACTIONS --}}
                    <td style="padding:16px;">

                        <div style="display:flex; flex-wrap:wrap; gap:8px;">

                            <form method="POST"
                                  action="/admin/applications/update/{{ $application->id }}"
                                  style="margin:0;">
                                @csrf
                                <input type="hidden" name="status" value="selected">

                                <button class="btn"
                                        style="
                                            background:#16a34a;
                                            padding:8px 12px;
                                            border-radius:10px;
                                        ">
                                    Select
                                </button>
                            </form>

                            <form method="POST"
                                  action="/admin/applications/update/{{ $application->id }}"
                                  style="margin:0;">
                                @csrf
                                <input type="hidden" name="status" value="rejected">

                                <button class="btn"
                                        style="
                                            background:#dc2626;
                                            padding:8px 12px;
                                            border-radius:10px;
                                        ">
                                    Reject
                                </button>
                            </form>

                            @php
                                $interviewExists = \App\Models\Interview::where('application_id', $application->id)->count() > 0;
                            @endphp

                            @if($application->status == 'selected')

                                @if($interviewExists)

                                    <button class="btn"
                                            disabled
                                            style="background:gray; cursor:not-allowed;">
                                        Interview Scheduled
                                    </button>

                                @else

                                    <a href="/admin/interview/create/{{ $application->id }}"
                                       class="btn"
                                       style="background:#111; border-radius:10px;">
                                        Schedule Interview
                                    </a>

                                @endif

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5"
                        style="padding:30px; text-align:center; color:var(--text-light);">
                        No applications found.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- PAGINATION --}}
@if($applications->hasPages())

<div style="
    margin-top:30px;
    display:flex;
    justify-content:center;
    gap:8px;
    flex-wrap:wrap;
">

    @if ($applications->onFirstPage())
        <span style="padding:10px 14px;background:#e5e7eb;color:#9ca3af;border-radius:12px;">
            Previous
        </span>
    @else
        <a href="{{ $applications->previousPageUrl() }}"
           style="padding:10px 14px;background:#000;color:#fff;border-radius:12px;text-decoration:none;">
            Previous
        </a>
    @endif

    @if ($applications->hasMorePages())
        <a href="{{ $applications->nextPageUrl() }}"
           style="padding:10px 14px;background:#000;color:#fff;border-radius:12px;text-decoration:none;">
            Next
        </a>
    @else
        <span style="padding:10px 14px;background:#e5e7eb;color:#9ca3af;border-radius:12px;">
            Next
        </span>
    @endif

</div>

@endif

@endsection