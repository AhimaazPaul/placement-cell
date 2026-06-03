<!DOCTYPE html>
<html>
<head>
    <title>Resume - Modern</title>
    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6f8;
            padding: 40px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            font-size: 32px;
        }

        h2 {
            border-left: 4px solid #111827;
            padding-left: 10px;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>{{ $user->name }}</h1>
    <p>{{ $user->email }} | {{ $user->phone }}</p>
</div>

<div class="card">
    <h2>Career Objective</h2>
    <p>{{ $user->career_objective }}</p>
</div>

<div class="card">
    <h2>Education</h2>
    @foreach($user->educations as $edu)
        <p><strong>{{ $edu->institution }}</strong> - {{ $edu->degree }}</p>
    @endforeach
</div>

<div class="card">
    <h2>Experience</h2>
    @foreach($user->experiences as $exp)
        <p>{{ $exp->company }} - {{ $exp->position }}</p>
    @endforeach
</div>

<div class="card">
    <h2>Skills</h2>
    @foreach($user->resumeSkills as $skill)
        <span>{{ $skill->skill }}</span> |
    @endforeach
</div>

<div class="card">
    <h2>Certifications</h2>
    @foreach($user->certifications as $cert)
        <p>{{ $cert->title }}</p>
    @endforeach
</div>

</body>
</html>