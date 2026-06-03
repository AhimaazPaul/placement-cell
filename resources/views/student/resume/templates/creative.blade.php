<div style="font-family:Arial; border-left:5px solid #111; padding-left:20px;">

    <h1 style="font-size:34px;">
        {{ $user->name }}
    </h1>

    <p>{{ $user->email }}</p>

    <div style="margin-top:20px;">
        <h3>About Me</h3>
        <p>{{ $user->career_objective }}</p>
    </div>

    <div style="margin-top:20px;">
        <h3>Skills</h3>
        <p>{{ $user->skills }}</p>
    </div>

    <div style="margin-top:20px;">
        <h3>Projects</h3>
        <p style="white-space:pre-line;">
            {{ $user->projects }}
        </p>
    </div>

</div>