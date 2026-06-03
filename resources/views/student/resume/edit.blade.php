@extends('layouts.app')

@section('content')

<div class="card" style="max-width:1100px; margin:auto;">

    <h1 style="font-size:26px; font-weight:900;">Resume Builder</h1>

    {{-- ================= TEMPLATE ================= --}}
    <h2 style="margin-top:20px;">Resume Template</h2>

    <form method="POST" action="/student/resume/template/select">
        @csrf

        <div style="
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
            gap:12px;
            margin-top:10px;
        ">

            @foreach(['classic','modern','minimal'] as $template)

                <label style="
                    border:2px solid {{ auth()->user()->resume_template == $template ? '#111827' : '#ddd' }};
                    padding:14px;
                    border-radius:14px;
                    cursor:pointer;
                    text-align:center;
                    background:white;
                ">

                    <input type="radio"
                           name="resume_template"
                           value="{{ $template }}"
                           style="display:none;"
                           {{ auth()->user()->resume_template == $template ? 'checked' : '' }}>

                    <strong style="text-transform:capitalize;">{{ $template }}</strong>

                </label>

            @endforeach

        </div>

        <button class="btn" style="margin-top:15px;">Save Template</button>

    </form>

    <hr>

    <a href="/student/resume/preview"
       class="btn"
       style="display:inline-block; margin-bottom:20px;">
        Preview Resume
    </a>

    {{-- ================= EDUCATION ================= --}}
    <h2>Education</h2>

    <form method="POST" action="/student/resume/education/add" class="autosave-section">
        @csrf

        <input name="institution" placeholder="Institution" required>
        <input name="degree" placeholder="Degree">
        <input name="field_of_study" placeholder="Field">
        <input name="start_year" placeholder="Start Year">
        <input name="end_year" placeholder="End Year">
        <input name="grade" placeholder="Grade">

        <button class="btn">Add</button>
    </form>

    @foreach(auth()->user()->educations as $edu)
        <div class="card" style="margin-top:10px;">
            <strong>{{ $edu->institution }}</strong><br>
            {{ $edu->degree }}

            <form method="POST" action="/student/resume/education/{{ $edu->id }}">
                @csrf
                @method('DELETE')
                <button class="btn-outline">Delete</button>
            </form>
        </div>
    @endforeach

    <hr>

    {{-- ================= EXPERIENCE ================= --}}
    <h2>Experience</h2>

    <form method="POST" action="/student/resume/experience/add" class="autosave-section">
        @csrf

        <input name="company" placeholder="Company" required>
        <input name="position" placeholder="Position">
        <input name="employment_type" placeholder="Type">

        <button class="btn">Add</button>
    </form>

    @foreach(auth()->user()->experiences as $exp)
        <div class="card" style="margin-top:10px;">
            <strong>{{ $exp->company }}</strong><br>
            {{ $exp->position }}

            <form method="POST" action="/student/resume/experience/{{ $exp->id }}">
                @csrf
                @method('DELETE')
                <button class="btn-outline">Delete</button>
            </form>
        </div>
    @endforeach

    <hr>

    {{-- ================= SKILLS ================= --}}
    <h2>Skills</h2>

    <form method="POST" action="/student/resume/skill/add" class="autosave-section">
        @csrf

        <input name="skill" placeholder="Skill">
        <input name="level" placeholder="Level">

        <button class="btn">Add</button>
    </form>

    @foreach(auth()->user()->resumeSkills as $skill)
        <div style="display:flex;justify-content:space-between;margin-top:10px;">
            <span>{{ $skill->skill }} ({{ $skill->level }})</span>

            <form method="POST" action="/student/resume/skill/{{ $skill->id }}">
                @csrf
                @method('DELETE')
                <button class="btn-outline">Delete</button>
            </form>
        </div>
    @endforeach

    <hr>

    {{-- ================= CERTIFICATIONS ================= --}}
    <h2>Certifications</h2>

    <form method="POST" action="/student/resume/certification/add" class="autosave-section">
        @csrf

        <input name="title" placeholder="Title">
        <input name="issuer" placeholder="Issuer">

        <button class="btn">Add</button>
    </form>

    @foreach(auth()->user()->certifications as $cert)
        <div class="card" style="margin-top:10px;">
            <strong>{{ $cert->title }}</strong>

            <form method="POST" action="/student/resume/certification/{{ $cert->id }}">
                @csrf
                @method('DELETE')
                <button class="btn-outline">Delete</button>
            </form>
        </div>
    @endforeach

</div>

{{-- ================= AUTO SAVE (FIXED VERSION) ================= --}}
<script>

let timer;
let statusBox;

function initAutoSave() {

    statusBox = document.createElement("div");

    Object.assign(statusBox.style, {
        position: "fixed",
        bottom: "20px",
        right: "20px",
        padding: "12px 16px",
        background: "#111827",
        color: "white",
        borderRadius: "12px",
        fontSize: "13px",
        display: "none",
        zIndex: "99999"
    });

    document.body.appendChild(statusBox);

    document.querySelectorAll(".autosave-section input").forEach(input => {
        input.addEventListener("input", triggerAutoSave);
    });
}

function triggerAutoSave() {

    clearTimeout(timer);

    showStatus("Auto-saving...");

    timer = setTimeout(saveData, 1500);
}

function saveData() {

    const form = document.querySelector(".autosave-section");

    if (!form) return;

    const formData = new FormData(form);

    fetch("/student/profile/autosave", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(res => res.json())
    .then(() => {
        showStatus("Saved ✓");
        setTimeout(hideStatus, 1200);
    })
    .catch(() => showStatus("Save failed"));
}

function showStatus(text) {
    statusBox.innerText = text;
    statusBox.style.display = "block";
}

function hideStatus() {
    statusBox.style.display = "none";
}

window.onload = initAutoSave;

</script>

@endsection