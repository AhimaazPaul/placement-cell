@extends('layouts.app')

@section('content')

<div style="
    margin-bottom:25px;
    display:flex;
    justify-content:space-between;
    align-items:flex-end;
    flex-wrap:wrap;
    gap:10px;
">

    <div>
        <h1 style="
            margin-bottom:6px;
            font-size:28px;
            font-weight:800;
            color:var(--text);
        ">
            Shortlisted Candidates
        </h1>

        <p style="color:gray; font-size:14px;">
            Candidates selected for interview scheduling
        </p>
    </div>

</div>

<div class="card" style="
    overflow-x:auto;
    border-radius:18px;
    padding:0;
">

    <table style="
        width:100%;
        border-collapse:separate;
        border-spacing:0;
    ">

        <thead>

            <tr style="
                text-align:left;
                background:#f8fafc;
                color:#111;
                border-bottom:1px solid #e5e7eb;
            ">

                <th style="padding:16px;">Student</th>
                <th style="padding:16px;">Company</th>
                <th style="padding:16px;">Job Role</th>
                <th style="padding:16px;">Status</th>
                <th style="padding:16px;">Action</th>

            </tr>

        </thead>

        <tbody>

        @forelse($applications as $app)

            <tr style="
                background:#fff;
                border-bottom:1px solid #f1f5f9;
                transition:0.2s ease;
            "
            onmouseover="this.style.background='#f9fafb'"
            onmouseout="this.style.background='#fff'">

                {{-- STUDENT --}}
                <td style="padding:16px;">
                    <div style="font-weight:700; color:var(--text);">
                        {{ $app->user->name }}
                    </div>
                    <div style="font-size:12px; color:gray; margin-top:3px;">
                        Student
                    </div>
                </td>

                {{-- COMPANY --}}
                <td style="padding:16px; color:var(--text);">
                    {{ $app->jobPosting->company->name }}
                </td>

                {{-- JOB --}}
                <td style="padding:16px; color:var(--text); font-weight:500;">
                    {{ $app->jobPosting->title }}
                </td>

                {{-- STATUS --}}
                <td style="padding:16px;">

                    <span style="
                        display:inline-block;
                        background:rgba(34,197,94,0.12);
                        color:#16a34a;
                        padding:6px 14px;
                        border-radius:999px;
                        font-size:12px;
                        font-weight:600;
                        border:1px solid rgba(34,197,94,0.25);
                    ">
                        Shortlisted
                    </span>

                </td>

                {{-- ACTION --}}
                <td style="padding:16px;">

                    <a href="/admin/interview/create/{{ $app->id }}"
                       style="
                            background:#111;
                            color:#fff;
                            padding:10px 14px;
                            border-radius:10px;
                            text-decoration:none;
                            font-size:13px;
                            font-weight:600;
                            display:inline-block;
                            transition:0.2s ease;
                       "
                       onmouseover="this.style.background='#2563eb'"
                       onmouseout="this.style.background='#111'">

                        Schedule Interview

                    </a>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5"
                    style="
                        padding:30px;
                        text-align:center;
                        color:gray;
                    ">
                    No shortlisted candidates found.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection