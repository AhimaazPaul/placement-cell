@extends('layouts.app')

@section('content')

<div style="
    max-width:760px;
    margin:auto;
">

    {{-- ================= HEADER ================= --}}
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:18px;
        margin-bottom:28px;
    ">

        <div>

            

            <h1 style="
                font-size:34px;
                font-weight:800;
                color:var(--text);
                margin-bottom:8px;
                letter-spacing:-0.5px;
            ">
                Schedule Interview
            </h1>

            <p style="
                color:var(--text-light);
                font-size:15px;
                line-height:1.7;
                max-width:600px;
            ">
                Create and manage interview schedules for shortlisted candidates.
                Add interview details, choose the interview mode, and share the meeting location or link.
            </p>

        </div>

    </div>

    {{-- ================= MAIN CARD ================= --}}
    <div class="schedule-card">

        {{-- ================= APPLICATION DETAILS ================= --}}
        <div class="info-section">

            <div class="section-header">

                <div class="section-icon">
                    👤
                </div>

                <div>

                    <h2 class="section-title">
                        Candidate Details
                    </h2>

                    <p class="section-subtitle">
                        Review application information before scheduling the interview
                    </p>

                </div>

            </div>

            <div class="details-grid">

                <div class="detail-box">

                    <div class="detail-label">
                        Student Name
                    </div>

                    <div class="detail-value">
                        {{ $application->user->name }}
                    </div>

                </div>

                <div class="detail-box">

                    <div class="detail-label">
                        Company
                    </div>

                    <div class="detail-value">
                        {{ $application->jobPosting->company->name }}
                    </div>

                </div>

                <div class="detail-box detail-box-full">

                    <div class="detail-label">
                        Job Role
                    </div>

                    <div class="detail-value">
                        {{ $application->jobPosting->title }}
                    </div>

                </div>

            </div>

        </div>

        {{-- ================= FORM ================= --}}
        <form method="POST" action="/admin/interview/store">

            @csrf

            <input type="hidden"
                   name="application_id"
                   value="{{ $application->id }}">

            {{-- ================= DATE + MODE ROW ================= --}}
            <div class="form-row">

                {{-- ================= INTERVIEW DATE ================= --}}
                <div class="form-group">

                    <label class="form-label">
                        Interview Date & Time
                    </label>

                    <p class="form-helper">
                        Select the official interview schedule
                    </p>

                    <input type="datetime-local"
                           name="interview_date"
                           class="modern-input"
                           required>

                </div>

                {{-- ================= MODE ================= --}}
                <div class="form-group">

                    <label class="form-label">
                        Interview Mode
                    </label>

                    <p class="form-helper">
                        Online or offline interview
                    </p>

                    <select name="mode"
                            class="modern-input"
                            required>

                        <option value="">
                            Select Mode
                        </option>

                        <option value="online">
                            Online Interview
                        </option>

                        <option value="offline">
                            Offline Interview
                        </option>

                    </select>

                </div>

            </div>

            {{-- ================= LOCATION ================= --}}
            <div class="form-group">

                <label class="form-label">
                    Meeting Link / Location
                </label>

                <p class="form-helper">
                    Add a Google Meet / Zoom link or office address
                </p>

                <textarea
                    name="location"
                    rows="4"
                    class="modern-textarea"
                    placeholder="Example:

Google Meet Link:
https://meet.google.com/...

OR

ABC Technologies,
4th Floor,
Chennai, Tamil Nadu"></textarea>

            </div>

            {{-- ================= INFO BOX ================= --}}
            <div class="info-box">

                <div class="info-box-icon">
                    ℹ️
                </div>

                <div>

                    <div class="info-box-title">
                        Interview Scheduling Tips
                    </div>

                    <ul class="info-list">

                        <li>
                            Double-check the interview date and time
                        </li>

                        <li>
                            Ensure meeting links are active
                        </li>

                        <li>
                            Mention complete address details for offline interviews
                        </li>

                    </ul>

                </div>

            </div>

            {{-- ================= ACTIONS ================= --}}
            <div class="action-wrapper">

                <button type="submit"
                        class="submit-btn">

                    Schedule Interview

                </button>

                <a href="/admin/applications"
                   class="cancel-btn">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

<style>

.schedule-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:24px;
    padding:24px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.info-section{
    margin-bottom:24px;
    padding-bottom:22px;
    border-bottom:1px solid var(--border);
}

.section-header{
    display:flex;
    align-items:flex-start;
    gap:14px;
    margin-bottom:18px;
}

.section-icon{
    width:46px;
    height:46px;
    border-radius:14px;
    background:rgba(99,102,241,0.08);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.section-title{
    font-size:20px;
    font-weight:800;
    color:var(--text);
    margin-bottom:5px;
}

.section-subtitle{
    color:var(--text-light);
    font-size:13px;
    line-height:1.6;
}

.details-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:14px;
}

.detail-box{
    background:rgba(148,163,184,0.05);
    border:1px solid var(--border);
    border-radius:16px;
    padding:15px;
}

.detail-box-full{
    grid-column:1/-1;
}

.detail-label{
    color:var(--text-light);
    font-size:12px;
    margin-bottom:7px;
}

.detail-value{
    color:var(--text);
    font-size:15px;
    font-weight:700;
    line-height:1.5;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
}

.form-group{
    margin-bottom:20px;
}

.form-label{
    display:block;
    font-size:14px;
    font-weight:700;
    color:var(--text);
    margin-bottom:5px;
}

.form-helper{
    color:var(--text-light);
    font-size:12px;
    line-height:1.5;
    margin-bottom:10px;
}

.modern-input{
    width:100%;
    height:48px;
    border-radius:14px;
    border:1px solid var(--border);
    background:var(--card);
    color:var(--text);
    padding:0 14px;
    font-size:14px;
    transition:0.2s ease;
}

.modern-textarea{
    width:100%;
    border-radius:16px;
    border:1px solid var(--border);
    background:var(--card);
    color:var(--text);
    padding:14px;
    font-size:14px;
    resize:vertical;
    min-height:100px;
    transition:0.2s ease;
    line-height:1.7;
}

.modern-input:focus,
.modern-textarea:focus{
    outline:none;
    border-color:#6366f1;
    box-shadow:0 0 0 4px rgba(99,102,241,0.1);
}

.info-box{
    display:flex;
    gap:14px;
    background:rgba(99,102,241,0.06);
    border:1px solid rgba(99,102,241,0.12);
    border-radius:18px;
    padding:16px;
    margin-top:6px;
    margin-bottom:24px;
}

.info-box-icon{
    font-size:20px;
}

.info-box-title{
    font-weight:700;
    color:var(--text);
    margin-bottom:8px;
    font-size:14px;
}

.info-list{
    margin:0;
    padding-left:18px;
    color:var(--text-light);
    line-height:1.8;
    font-size:13px;
}

.action-wrapper{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    margin-top:8px;
}

.submit-btn{
    background:black;
    color:white;
    border:none;
    padding:13px 20px;
    border-radius:14px;
    font-size:14px;
    font-weight:700;
    cursor:pointer;
    transition:0.2s ease;
}

.submit-btn:hover{
    transform:translateY(-1px);
    opacity:0.95;
}

.cancel-btn{
    background:transparent;
    border:1px solid var(--border);
    color:var(--text);
    text-decoration:none;
    padding:13px 20px;
    border-radius:14px;
    font-size:14px;
    font-weight:700;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:0.2s ease;
}

.cancel-btn:hover{
    background:rgba(148,163,184,0.08);
}

@media(max-width:768px){

    .schedule-card{
        padding:20px;
        border-radius:22px;
    }

    .details-grid{
        grid-template-columns:1fr;
    }

    .form-row{
        grid-template-columns:1fr;
    }

    .action-wrapper{
        flex-direction:column;
    }

    .submit-btn,
    .cancel-btn{
        width:100%;
    }

    h1{
        font-size:28px !important;
    }

}

</style>

@endsection