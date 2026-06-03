<!DOCTYPE html>
<html>
<head>
    <title>Resume - Classic</title>
    <style>
        body { font-family: Arial; padding: 40px; color: #111; }
        h1 { font-size: 28px; margin-bottom: 5px; }
        h2 { border-bottom: 1px solid #ccc; padding-bottom: 5px; margin-top: 25px; }
        .section { margin-bottom: 20px; }
    </style>
</head>
<body>

<h1>{{ $user->name }}</h1>
<p>{{ $user->email }} | {{ $user->phone }}</p>

<div class="section">
    <h2>Career Objective</h2>
    <p>{{ $user->career_objective }}</p>
</div>

<div class="section">
    <h2>Education</h2>
    @foreach($user->educations as $edu)
        <p>
            <strong>{{ $edu->institution }}</strong><br>
            {{ $edu->degree }} ({{ $edu->start_year }} - {{ $edu->end_year }})
        </p>
    @endforeach
</div>

<div class="section">
    <h2>Experience</h2>
    @foreach($user->experiences as $exp)
        <p>
            <strong>{{ $exp->company }}</strong> - {{ $exp->position }}
        </p>
    @endforeach
</div>

<div class="section">
    <h2>Skills</h2>
    @foreach($user->resumeSkills as $skill)
        <span>{{ $skill->skill }} ({{ $skill->level }})</span>,
    @endforeach
</div>

<div class="section">
    <h2>Certifications</h2>
    @foreach($user->certifications as $cert)
        <p>{{ $cert->title }} - {{ $cert->issuer }}</p>
    @endforeach
</div>

</body>
</html>