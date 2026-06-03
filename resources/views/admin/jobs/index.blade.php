@extends('layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
">

    <div>
        <h1 style="margin-bottom:5px;">
            Job Management
        </h1>

        <p style="color:gray;">
            Manage all posted jobs
        </p>
    </div>

    <a href="/admin/jobs/create"
       class="btn"
       style="text-decoration:none;">
        + Post New Job
    </a>

</div>

<div class="card" style="overflow-x:auto;">

    <table style="
        width:100%;
        border-collapse:collapse;
    ">

        <thead>

            <tr style="
                background:#f8fafc;
                text-align:left;
                border-bottom:1px solid #e2e8f0;
            ">

                <th style="padding:14px;">Job Title</th>

                <th style="padding:14px;">Company</th>

                <th style="padding:14px;">Eligibility</th>

                <th style="padding:14px;">Salary</th>

                <th style="padding:14px;">Deadline</th>

                <th style="padding:14px;">Description</th>

            </tr>

        </thead>

        <tbody>

        @forelse($jobs as $job)

            <tr style="
                border-bottom:1px solid #f1f5f9;
            ">

                <td style="padding:14px;">
                    <b>{{ $job->title }}</b>
                </td>

                <td style="padding:14px;">
                    {{ $job->company->name }}
                </td>

                <td style="padding:14px;">
                    {{ $job->eligibility }}
                </td>

                <td style="padding:14px;">
                    {{ $job->salary }}
                </td>

                <td style="padding:14px;">
                    {{ $job->deadline }}
                </td>

                <td style="
                    padding:14px;
                    max-width:300px;
                ">
                    {{ $job->description }}
                </td>

            </tr>

        @empty

            <tr>

                <td colspan="6"
                    style="
                        padding:20px;
                        text-align:center;
                        color:gray;
                    ">

                    No jobs found.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

{{-- CUSTOM PAGINATION --}}
@if ($jobs->hasPages())

<div style="
    margin-top:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
">

    {{-- PREVIOUS --}}
    @if ($jobs->onFirstPage())

        <span style="
            padding:10px 16px;
            border-radius:10px;
            background:#e5e7eb;
            color:#9ca3af;
            font-size:14px;
        ">
            Previous
        </span>

    @else

        <a href="{{ $jobs->previousPageUrl() }}"
           style="
                padding:10px 16px;
                border-radius:10px;
                background:black;
                color:white;
                font-size:14px;
           ">
            Previous
        </a>

    @endif

    {{-- PAGE NUMBERS --}}
    @for ($i = 1; $i <= $jobs->lastPage(); $i++)

        @if ($i == $jobs->currentPage())

            <span style="
                width:42px;
                height:42px;
                border-radius:10px;
                background:black;
                color:white;
                display:flex;
                align-items:center;
                justify-content:center;
                font-weight:600;
            ">
                {{ $i }}
            </span>

        @else

            <a href="{{ $jobs->url($i) }}"
               style="
                    width:42px;
                    height:42px;
                    border-radius:10px;
                    background:white;
                    border:1px solid #ddd;
                    color:#111;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-weight:600;
               ">
                {{ $i }}
            </a>

        @endif

    @endfor

    {{-- NEXT --}}
    @if ($jobs->hasMorePages())

        <a href="{{ $jobs->nextPageUrl() }}"
           style="
                padding:10px 16px;
                border-radius:10px;
                background:black;
                color:white;
                font-size:14px;
           ">
            Next
        </a>

    @else

        <span style="
            padding:10px 16px;
            border-radius:10px;
            background:#e5e7eb;
            color:#9ca3af;
            font-size:14px;
        ">
            Next
        </span>

    @endif

</div>

@endif

@endsection