@extends('layouts.app')

@section('content')

<h1 style="
    margin-bottom:20px;
    font-size:30px;
    font-weight:800;
    color:var(--text);
">
    Post New Job
</h1>

<form method="POST" action="/admin/jobs/store">
    @csrf

    <div class="card" style="max-width:900px;">

        {{-- SECTION: JOB INFO --}}
        <h3 style="margin-bottom:15px;">Job Information</h3>

        <div style="display:grid; gap:18px;">

            <div>
                <label>Select Company</label>
                <select name="company_id">
                    <option value="">Select Company</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Job Title</label>
                <input type="text" name="title"
                       value="{{ old('title') }}"
                       placeholder="Enter job title">
            </div>

        </div>

        <hr style="margin:22px 0; border:1px solid #eee;">

        {{-- DESCRIPTION --}}
        <h3 style="margin-bottom:15px;">Description</h3>

        <div>
            <label>Job Description</label>
            <textarea name="description" rows="5"
                      placeholder="Enter job description">{{ old('description') }}</textarea>
        </div>

        <hr style="margin:22px 0; border:1px solid #eee;">

        {{-- REQUIREMENTS --}}
        <h3 style="margin-bottom:15px;">Requirements</h3>

        <div style="display:grid; gap:18px;">

            <div>
                <label>Eligibility</label>
                <input type="text" name="eligibility"
                       value="{{ old('eligibility') }}"
                       placeholder="Example: BCA, MCA, BE">
            </div>

            <div>
                <label>Skills (comma separated)</label>
                <input type="text" name="skills"
                       value="{{ old('skills') }}"
                       placeholder="PHP, Laravel, MySQL">
            </div>

        </div>

        <hr style="margin:22px 0; border:1px solid #eee;">

        {{-- OTHER DETAILS --}}
        <h3 style="margin-bottom:15px;">Other Details</h3>

        <div style="display:grid; gap:18px;">

            <div>
                <label>Salary Package</label>
                <input type="text" name="salary"
                       value="{{ old('salary') }}"
                       placeholder="Example: 6 LPA">
            </div>

            <div>
                <label>Location</label>
                <input type="text" name="location"
                       value="{{ old('location') }}"
                       placeholder="Example: Chennai / Remote">
            </div>

            <div>
                <label>Application Deadline</label>
                <input type="date" name="deadline"
                       value="{{ old('deadline') }}">
            </div>

        </div>

        {{-- ACTIONS --}}
        <div style="
            display:flex;
            gap:12px;
            margin-top:25px;
            flex-wrap:wrap;
        ">

            <button class="btn" style="padding:12px 18px;">
                Post Job
            </button>

            <a href="/admin/dashboard"
               class="btn"
               style="
                    background:#64748b;
                    text-decoration:none;
                    padding:12px 18px;
               ">
                Cancel
            </a>

        </div>

    </div>
</form>

{{-- ================= UI/UX FORM STYLES ================= --}}
<style>

/* LABELS - IMPROVED VISIBILITY */
label {
    display:block;
    font-size:15px;          /* increased */
    font-weight:700;         /* stronger hierarchy */
    color:#111827;           /* darker for clarity */
    margin-bottom:8px;
    letter-spacing:0.2px;
}

/* INPUTS */
input[type="text"],
input[type="date"],
select,
textarea {
    width:100%;
    padding:12px 14px;
    border:1px solid #e5e7eb;
    border-radius:12px;
    font-size:14px;
    background:#fff;
    color:#111827;
    transition:0.2s ease;
    outline:none;
    box-sizing:border-box;
}

/* FOCUS EFFECT */
input[type="text"]:focus,
input[type="date"]:focus,
select:focus,
textarea:focus {
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
}

/* TEXTAREA */
textarea {
    resize:vertical;
    min-height:120px;
    line-height:1.5;
}

/* PLACEHOLDER */
input::placeholder,
textarea::placeholder {
    color:#9ca3af;
    font-size:13px;
}

/* HOVER */
input:hover,
select:hover,
textarea:hover {
    border-color:#cbd5e1;
}

</style>

@endsection