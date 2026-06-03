<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Resume</title>

    <style>

        *{
            box-sizing:border-box;
        }

        body{
            font-family: DejaVu Sans, sans-serif;
            color:#111827;
            font-size:13px;
            line-height:1.7;
            margin:0;
            padding:0;
            background:white;
        }

        .resume{
            padding:40px;
        }

        .header{
            border-bottom:2px solid #111827;
            padding-bottom:20px;
            margin-bottom:25px;
        }

        .name{
            font-size:34px;
            font-weight:800;
            margin-bottom:8px;
            color:#000;
        }

        .contact{
            font-size:13px;
            color:#4b5563;
            line-height:1.8;
        }

        .section{
            margin-bottom:28px;
        }

        .section-title{
            font-size:16px;
            font-weight:800;
            margin-bottom:10px;
            padding-bottom:6px;
            border-bottom:1px solid #d1d5db;
            color:#000;
        }

        .content{
            color:#374151;
            white-space:pre-line;
        }

        .skills{
            margin-top:10px;
        }

        .skill-badge{
            display:inline-block;
            padding:6px 10px;
            margin:4px;
            border:1px solid #d1d5db;
            border-radius:999px;
            font-size:11px;
            background:#f9fafb;
        }

        .certificate{
            padding:10px 0;
            border-bottom:1px dashed #d1d5db;
        }

        .certificate:last-child{
            border-bottom:none;
        }

        .two-column{
            width:100%;
        }

        .two-column td{
            vertical-align:top;
            width:50%;
            padding-right:20px;
        }

    </style>

</head>

<body>

<div class="resume">

    {{-- HEADER --}}
    <div class="header">

        <div class="name">
            {{ $user->name }}
        </div>

        <div class="contact">

            {{ $user->email }}

            @if($user->phone)
                | {{ $user->phone }}
            @endif

            <br>

            @if($user->address)
                {{ $user->address }}
            @endif

            <br>

            @if($user->linkedin)
                LinkedIn:
                {{ $user->linkedin }}
            @endif

            @if($user->github)
                | GitHub:
                {{ $user->github }}
            @endif

            @if($user->portfolio)
                | Portfolio:
                {{ $user->portfolio }}
            @endif

        </div>

    </div>

    {{-- CAREER OBJECTIVE --}}
    @if($user->career_objective)

        <div class="section">

            <div class="section-title">
                Career Objective
            </div>

            <div class="content">
                {{ $user->career_objective }}
            </div>

        </div>

    @endif

    {{-- EDUCATION --}}
    <div class="section">

        <div class="section-title">
            Education
        </div>

        <table class="two-column">

            <tr>

                <td>

                    <strong>College</strong><br>
                    {{ $user->college ?: 'Not Added' }}

                </td>

                <td>

                    <strong>Department</strong><br>
                    {{ $user->department ?: 'Not Added' }}

                </td>

            </tr>

            <tr>

                <td style="padding-top:15px;">

                    <strong>Year</strong><br>
                    {{ $user->year ?: 'Not Added' }}

                </td>

                <td style="padding-top:15px;">

                    <strong>CGPA</strong><br>
                    {{ $user->cgpa ?: 'Not Added' }}

                </td>

            </tr>

        </table>

    </div>

    {{-- TECHNICAL SKILLS --}}
    @if($user->skills)

        <div class="section">

            <div class="section-title">
                Technical Skills
            </div>

            <div class="skills">

                @foreach(explode(',', $user->skills) as $skill)

                    <span class="skill-badge">
                        {{ trim($skill) }}
                    </span>

                @endforeach

            </div>

        </div>

    @endif

    {{-- SOFT SKILLS --}}
    @if($user->soft_skills)

        <div class="section">

            <div class="section-title">
                Soft Skills
            </div>

            <div class="content">
                {{ $user->soft_skills }}
            </div>

        </div>

    @endif

    {{-- PROJECTS --}}
    @if($user->projects)

        <div class="section">

            <div class="section-title">
                Projects
            </div>

            <div class="content">
                {{ $user->projects }}
            </div>

        </div>

    @endif

    {{-- ACHIEVEMENTS --}}
    @if($user->achievements)

        <div class="section">

            <div class="section-title">
                Achievements
            </div>

            <div class="content">
                {{ $user->achievements }}
            </div>

        </div>

    @endif

    {{-- CERTIFICATES --}}
    @if(count($certificates) > 0)

        <div class="section">

            <div class="section-title">
                Certificates
            </div>

            @foreach($certificates as $certificate)

                <div class="certificate">

                    <strong>
                        {{ $certificate->title }}
                    </strong>

                </div>

            @endforeach

        </div>

    @endif

    {{-- LANGUAGES --}}
    @if($user->languages)

        <div class="section">

            <div class="section-title">
                Languages
            </div>

            <div class="content">
                {{ $user->languages }}
            </div>

        </div>

    @endif

    {{-- HOBBIES --}}
    @if($user->hobbies)

        <div class="section">

            <div class="section-title">
                Hobbies & Interests
            </div>

            <div class="content">
                {{ $user->hobbies }}
            </div>

        </div>

    @endif

</div>

</body>
</html>