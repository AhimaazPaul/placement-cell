@extends('layouts.app')

@section('content')

<div style="max-width:1200px;margin:auto;">

    {{-- ================= HEADER ================= --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;flex-wrap:wrap;gap:15px;">

        <div>
            <h1 style="font-size:34px;font-weight:800;color:var(--text);">
                Resume Builder
            </h1>
            <p style="color:var(--text-light);">
                Build your professional resume step by step
            </p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">

            <a href="/student/resume/preview"
               style="background:#2563eb;color:white;padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:700;">
                Preview Resume
            </a>

            <a href="/student/profile"
               style="background:var(--card);border:1px solid var(--border);padding:12px 16px;border-radius:12px;text-decoration:none;font-weight:700;">
                Back
            </a>

        </div>

    </div>

    {{-- ================= TEMPLATE SELECTION ================= --}}
    <div class="card" style="padding:20px;margin-bottom:20px;">

        <h3>Choose Resume Template</h3>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-top:15px;">

            @foreach($templates as $template)
                <div onclick="selectTemplate({{ $template->id }})"
                     style="padding:15px;border:2px solid var(--border);border-radius:12px;cursor:pointer;"
                     id="template-{{ $template->id }}">

                    <strong>{{ $template->name }}</strong>
                    <p style="font-size:13px;color:var(--text-light);">
                        {{ $template->description }}
                    </p>

                </div>
            @endforeach

        </div>

    </div>

    {{-- ================= EDUCATION ================= --}}
    <div class="card" style="padding:20px;margin-bottom:20px;">

        <h3>Education</h3>

        <button onclick="addEducation()"
                style="margin-top:10px;background:#111827;color:white;padding:10px 14px;border-radius:10px;">
            + Add Education
        </button>

        <div id="education-list"></div>

    </div>

    {{-- ================= EXPERIENCE ================= --}}
    <div class="card" style="padding:20px;margin-bottom:20px;">

        <h3>Experience</h3>

        <button onclick="addExperience()"
                style="margin-top:10px;background:#111827;color:white;padding:10px 14px;border-radius:10px;">
            + Add Experience
        </button>

        <div id="experience-list"></div>

    </div>

    {{-- ================= CERTIFICATIONS ================= --}}
    <div class="card" style="padding:20px;margin-bottom:20px;">

        <h3>Certifications</h3>

        <button onclick="addCertification()"
                style="margin-top:10px;background:#111827;color:white;padding:10px 14px;border-radius:10px;">
            + Add Certification
        </button>

        <div id="certification-list"></div>

    </div>

</div>

<script>

let selectedTemplate = null;

// ================= TEMPLATE =================
function selectTemplate(id){
    selectedTemplate = id;

    fetch('/student/resume/template', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({ template_id: id })
    });

    document.querySelectorAll('[id^="template-"]').forEach(el=>{
        el.style.border = "2px solid var(--border)";
    });

    document.getElementById('template-'+id).style.border = "2px solid #2563eb";
}

// ================= EDUCATION =================
function addEducation(){

    let html = `
    <div style="padding:15px;border:1px solid var(--border);margin-top:10px;border-radius:12px;">

        <input placeholder="Institution" oninput="autoSaveEducation(this)">
        <input placeholder="Degree" oninput="autoSaveEducation(this)">
        <input placeholder="Start Year" oninput="autoSaveEducation(this)">
        <input placeholder="End Year" oninput="autoSaveEducation(this)">

    </div>`;

    document.getElementById('education-list').insertAdjacentHTML('beforeend', html);
}

function autoSaveEducation(el){

    let parent = el.parentElement;
    let inputs = parent.querySelectorAll('input');

    fetch('/student/resume/education/save', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({
            institution: inputs[0].value,
            degree: inputs[1].value,
            start_year: inputs[2].value,
            end_year: inputs[3].value
        })
    });

}

// ================= EXPERIENCE =================
function addExperience(){

    let html = `
    <div style="padding:15px;border:1px solid var(--border);margin-top:10px;border-radius:12px;">

        <input placeholder="Company" oninput="autoSaveExperience(this)">
        <input placeholder="Role" oninput="autoSaveExperience(this)">
        <input placeholder="Start Date" oninput="autoSaveExperience(this)">
        <input placeholder="End Date" oninput="autoSaveExperience(this)">

    </div>`;

    document.getElementById('experience-list').insertAdjacentHTML('beforeend', html);
}

function autoSaveExperience(el){

    let parent = el.parentElement;
    let inputs = parent.querySelectorAll('input');

    fetch('/student/resume/experience/save', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({
            company: inputs[0].value,
            role: inputs[1].value,
            start_date: inputs[2].value,
            end_date: inputs[3].value
        })
    });

}

// ================= CERTIFICATIONS =================
function addCertification(){

    let html = `
    <div style="padding:15px;border:1px solid var(--border);margin-top:10px;border-radius:12px;">

        <input placeholder="Certification Name" oninput="autoSaveCertification(this)">
        <input placeholder="Issued By" oninput="autoSaveCertification(this)">
        <input placeholder="Year" oninput="autoSaveCertification(this)">

    </div>`;

    document.getElementById('certification-list').insertAdjacentHTML('beforeend', html);
}

function autoSaveCertification(el){

    let parent = el.parentElement;
    let inputs = parent.querySelectorAll('input');

    fetch('/student/resume/certification/save', {
        method:'POST',
        headers:{
            'Content-Type':'application/json',
            'X-CSRF-TOKEN':'{{ csrf_token() }}'
        },
        body: JSON.stringify({
            name: inputs[0].value,
            issued_by: inputs[1].value,
            year: inputs[2].value
        })
    });

}

</script>

@endsection