@extends('layouts.app')

@section('content')

<div style="max-width:900px;margin:auto;">

    {{-- ================= HEADER ================= --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">

        <div>
            <h1 style="font-size:32px;font-weight:800;color:var(--text);">
                Resume Preview
            </h1>
            <p style="color:var(--text-light);">
                Final generated resume before download
            </p>
        </div>

        <div style="display:flex;gap:10px;">

            <a href="/student/resume/builder"
               style="background:var(--card);border:1px solid var(--border);padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:700;">
                Edit Resume
            </a>

            <a href="/student/resume/download"
               style="background:#111827;color:white;padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:700;">
                Download PDF
            </a>

        </div>

    </div>

    {{-- ================= RESUME CARD ================= --}}
    <div style="background:white;padding:40px;border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,0.08);">

        {{-- HEADER --}}
        <div style="text-align:center;margin-bottom:30px;">

            <h2 style="margin:0;font-size:28px;font-weight:800;">
                {{ $user->name }}
            </h2>

            <p style="margin:5px 0;color:#555;">
                {{ $user->email }} | {{ $user->phone }}
            </p>

            <p style="color:#666;">
                {{ $user->address }}
            </p>

        </div>

        <hr>

        {{-- CAREER OBJECTIVE --}}
        <div style="margin-top:20px;">

            <h3>Career Objective</h3>
            <p>{{ $user->career_objective }}</p>

        </div>

        <hr>

        {{-- EDUCATION --}}
        <div style="margin-top:20px;">

            <h3>Education</h3>

            @foreach($user->educations as $edu)
                <div style="margin-bottom:10px;">
                    <strong>{{ $edu->institution }}</strong><br>
                    {{ $edu->degree }} ({{ $edu->start_year }} - {{ $edu->end_year }})
                </div>
            @endforeach

        </div>

        <hr>

        {{-- EXPERIENCE --}}
        <div style="margin-top:20px;">

            <h3>Experience</h3>

            @foreach($user->experiences as $exp)
                <div style="margin-bottom:10px;">
                    <strong>{{ $exp->company }}</strong><br>
                    {{ $exp->role }} ({{ $exp->start_date }} - {{ $exp->end_date }})
                </div>
            @endforeach

        </div>

        <hr>

        {{-- SKILLS --}}
        <div style="margin-top:20px;">

            <h3>Skills</h3>
            <p>{{ $user->skills }}</p>

        </div>

        <hr>

        {{-- CERTIFICATIONS --}}
        <div style="margin-top:20px;">

            <h3>Certifications</h3>

            @foreach($certifications as $cert)
                <div style="margin-bottom:10px;">
                    <strong>{{ $cert->name }}</strong> - {{ $cert->issued_by }} ({{ $cert->year }})
                </div>
            @endforeach

        </div>

        <hr>

        {{-- LINKS --}}
        <div style="margin-top:20px;">

            <h3>Links</h3>

            <p>GitHub: {{ $user->github }}</p>
            <p>LinkedIn: {{ $user->linkedin }}</p>
            <p>Portfolio: {{ $user->portfolio }}</p>

        </div>

    </div>

</div>

@endsection