@extends('layouts.app')

@section('content')

<div style="max-width:1000px; margin:auto;" class="profile-container">

    {{-- ================= HEADER ================= --}}
<div class="profile-header"
     style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:25px;
        gap:15px;
        flex-wrap:wrap;
     ">

    <div>

        <h1 class="profile-main-title">
            My Profile
        </h1>

        <p style="color:var(--text-light);">
            Manage your professional placement profile
        </p>

    </div>

    <div style="
        display:flex;
        gap:12px;
        flex-wrap:wrap;
    ">

        {{-- PREVIEW BUTTON (NEW) --}}
        <a href="/student/resume/preview"
           class="edit-profile-btn"
           style="
                background:#f3f4f6;
                border:1px solid var(--border);
           ">

            👁 Preview Resume

        </a>

        {{-- DOWNLOAD --}}
        <a href="/student/resume/download"
           class="resume-download-btn">

            ⬇ Download Resume

        </a>

        {{-- EDIT PROFILE --}}
        <a href="/student/profile/edit"
           class="edit-profile-btn">

            Edit Profile

        </a>

    </div>

</div>

    {{-- ================= PROFILE CARD ================= --}}
    <div class="card profile-card">

        {{-- TOP --}}
        <div class="profile-top-section">

            <img
                src="{{ auth()->user()->profile_photo
                    ? asset('storage/' . auth()->user()->profile_photo)
                    : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=111827&color=fff&size=200' }}"
                class="profile-avatar"
            >

            <div class="profile-user-info">

                <h2>
                    {{ auth()->user()->name }}
                </h2>

                <p>
                    {{ auth()->user()->email }}
                </p>

                <div class="profile-tags">

                    @if(auth()->user()->department)
                        <span>{{ auth()->user()->department }}</span>
                    @endif

                    @if(auth()->user()->year)
                        <span>{{ auth()->user()->year }}</span>
                    @endif

                    @if(auth()->user()->cgpa)
                        <span>CGPA: {{ auth()->user()->cgpa }}</span>
                    @endif

                </div>

            </div>

        </div>

        {{-- LAST UPDATED --}}
        <div class="last-updated-box">

            <div class="last-updated-icon">
                ⏱
            </div>

            <div>

                <div class="last-updated-label">
                    Last Updated
                </div>

                <div class="last-updated-value">
                    {{ auth()->user()->updated_at->format('d M Y • h:i A') }}
                </div>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- PERSONAL --}}
        <div class="profile-section">

            <h2 class="section-title">
                Personal Information
            </h2>

            <div class="details-grid">

                <div class="detail-item">
                    <span class="detail-label">Phone</span>
                    <span class="detail-value">
                        {{ auth()->user()->phone ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Date Of Birth</span>
                    <span class="detail-value">
                        {{ auth()->user()->dob ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Address</span>
                    <span class="detail-value">
                        {{ auth()->user()->address ?? 'Not added' }}
                    </span>
                </div>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- ACADEMIC --}}
        <div class="profile-section">

            <h2 class="section-title">
                Academic Details
            </h2>

            <div class="details-grid">

                <div class="detail-item">
                    <span class="detail-label">College</span>
                    <span class="detail-value">
                        {{ auth()->user()->college ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Department</span>
                    <span class="detail-value">
                        {{ auth()->user()->department ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Year</span>
                    <span class="detail-value">
                        {{ auth()->user()->year ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">CGPA</span>
                    <span class="detail-value">
                        {{ auth()->user()->cgpa ?? 'Not added' }}
                    </span>
                </div>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- CAREER OBJECTIVE --}}
        <div class="profile-section">

            <h2 class="section-title">
                Career Objective
            </h2>

            <div class="detail-item">

                <span class="detail-value"
                      style="line-height:1.8;">

                    {{ auth()->user()->career_objective ?? 'Not added yet' }}

                </span>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- SKILLS --}}
        <div class="profile-section">

            <h2 class="section-title">
                Skills
            </h2>

            <div class="details-grid">

                <div class="detail-item full-width">
                    <span class="detail-label">
                        Technical Skills
                    </span>

                    <span class="detail-value">
                        {{ auth()->user()->skills ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">
                        Soft Skills
                    </span>

                    <span class="detail-value">
                        {{ auth()->user()->soft_skills ?? 'Not added' }}
                    </span>
                </div>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- PROJECTS --}}
        <div class="profile-section">

            <h2 class="section-title">
                Projects
            </h2>

            <div class="detail-item">

                <span class="detail-value"
                      style="white-space:pre-line; line-height:1.8;">

                    {{ auth()->user()->projects ?? 'No projects added yet' }}

                </span>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- ACHIEVEMENTS --}}
        <div class="profile-section">

            <h2 class="section-title">
                Achievements
            </h2>

            <div class="detail-item">

                <span class="detail-value"
                      style="white-space:pre-line; line-height:1.8;">

                    {{ auth()->user()->achievements ?? 'No achievements added yet' }}

                </span>

            </div>

        </div>

        <hr class="profile-divider">

        {{-- LINKS --}}
        <div class="profile-section">

            <h2 class="section-title">
                Professional Links
            </h2>

            <div class="details-grid">

                <div class="detail-item">
                    <span class="detail-label">GitHub</span>
                    <span class="detail-value">
                        {{ auth()->user()->github ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">LinkedIn</span>
                    <span class="detail-value">
                        {{ auth()->user()->linkedin ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Portfolio</span>
                    <span class="detail-value">
                        {{ auth()->user()->portfolio ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Languages</span>
                    <span class="detail-value">
                        {{ auth()->user()->languages ?? 'Not added' }}
                    </span>
                </div>

                <div class="detail-item full-width">
                    <span class="detail-label">Hobbies</span>
                    <span class="detail-value">
                        {{ auth()->user()->hobbies ?? 'Not added' }}
                    </span>
                </div>

            </div>

        </div>

    </div>

</div>

<style>

.profile-main-title{
    font-size:36px;
    font-weight:800;
    margin-bottom:6px;
    color:var(--text);
}

.profile-card{
    border-radius:26px;
}

.profile-top-section{
    display:flex;
    align-items:center;
    gap:25px;
    flex-wrap:wrap;
    margin-bottom:25px;
}

.profile-avatar{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid var(--border);
}

.profile-user-info h2{
    margin-bottom:8px;
    color:var(--text);
    font-size:30px;
    font-weight:800;
}

.profile-user-info p{
    color:var(--text-light);
    margin-bottom:14px;
}

.profile-tags{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.profile-tags span{
    background:#111827;
    color:white;
    padding:8px 14px;
    border-radius:30px;
    font-size:13px;
    font-weight:700;
}

.last-updated-box{
    display:flex;
    align-items:center;
    gap:14px;
    padding:16px 18px;
    border-radius:18px;
    background:rgba(99,102,241,0.06);
    border:1px solid rgba(99,102,241,0.15);
}

.last-updated-icon{
    width:48px;
    height:48px;
    border-radius:14px;
    background:#111827;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}

.last-updated-label{
    color:var(--text-light);
    font-size:13px;
    font-weight:700;
    margin-bottom:4px;
}

.last-updated-value{
    color:var(--text);
    font-weight:700;
    font-size:15px;
}

.profile-divider{
    margin:28px 0;
    border:none;
    border-top:1px solid var(--border);
}

.section-title{
    margin-bottom:18px;
    color:var(--text);
    font-size:24px;
    font-weight:800;
}

.details-grid{
    display:grid;
    grid-template-columns:repeat(2, 1fr);
    gap:18px;
}

.detail-item{
    display:flex;
    flex-direction:column;
    gap:6px;
    padding:18px;
    background:rgba(0,0,0,0.02);
    border-radius:18px;
    border:1px solid var(--border);
}

body.dark-mode .detail-item{
    background:rgba(255,255,255,0.03);
}

.detail-label{
    font-size:13px;
    font-weight:700;
    color:var(--text-light);
}

.detail-value{
    color:var(--text);
    font-weight:600;
    word-break:break-word;
}

.full-width{
    grid-column:1 / -1;
}

.resume-download-btn{
    background:#111827;
    color:white;
    padding:12px 18px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
}

.edit-profile-btn{
    background:var(--card);
    border:1px solid var(--border);
    color:var(--text);
    padding:12px 18px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
}

@media(max-width:700px){

    .profile-main-title{
        font-size:30px;
    }

    .profile-header{
        flex-direction:column;
        align-items:flex-start !important;
    }

    .details-grid{
        grid-template-columns:1fr;
    }

    .full-width{
        grid-column:auto;
    }

    .profile-top-section{
        flex-direction:column;
        text-align:center;
    }

    .profile-user-info{
        width:100%;
    }

    .profile-avatar{
        width:120px;
        height:120px;
    }

    .profile-tags{
        justify-content:center;
    }

}

</style>

@endsection