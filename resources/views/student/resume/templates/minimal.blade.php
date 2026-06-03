<!DOCTYPE html>
<html>
<head>
    <title>Resume - Minimal</title>
    <style>
        body {
            font-family: Arial;
            padding: 50px;
            color: #222;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 5px;
        }

        .section {
            margin-top: 20px;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>{{ $user->name }}</h1>
<p>{{ $user->email }}</p>

<div class="section">
    <div class="label">Objective</div>
    <p>{{ $user->career_objective }}</p>
</div>

<div class="section">
    <div class="label">Education</div>
    @foreach($user->educations as $edu)
        <p>{{ $edu->institution }} - {{ $edu->degree }}</p>
    @endforeach
</div>

<div class="section">
    <div class="label">Experience</div>
    @foreach($user->experiences as $exp)
        <p>{{ $exp->company }} - {{ $exp->position }}</p>
    @endforeach
</div>

<div class="section">
    <div class="label">Skills</div>
    <p>
        @foreach($user->resumeSkills as $skill)
            {{ $skill->skill }},
        @endforeach
    </p>
</div>

<div class="section">
    <div class="label">Certifications</div>
    @foreach($user->certifications as $cert)
        <p>{{ $cert->title }}</p>
    @endforeach
</div>

</body>
</html>