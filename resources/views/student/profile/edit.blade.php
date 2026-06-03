@extends('layouts.app')

@section('content')

<div style="
    max-width:1200px;
    margin:auto;
">

    {{-- ================= HEADER ================= --}}
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:30px;
        flex-wrap:wrap;
        gap:15px;
    ">

        <div>

            <h1 style="
                margin:0;
                font-size:38px;
                font-weight:800;
                color:var(--text);
                letter-spacing:-1px;
            ">
                Edit Profile
            </h1>

            <p style="
                color:var(--text-light);
                margin-top:8px;
                font-size:15px;
            ">
                Build a professional placement-ready profile and resume
            </p>

        </div>

        <a href="/student/profile"
           style="
                background:var(--card);
                color:var(--text);
                border:1px solid var(--border);
                padding:13px 18px;
                border-radius:14px;
                text-decoration:none;
                font-weight:700;
                box-shadow:var(--shadow);
           ">
            Back To Profile
        </a>

    </div>

    <form method="POST"
          action="/student/profile/update"
          enctype="multipart/form-data">

        @csrf

        {{-- ================= PROFILE TOP ================= --}}
        <div class="card profile-top-card">

            <div class="profile-avatar-section">

                <img
                    id="previewImage"
                    src="{{ auth()->user()->profile_photo
                        ? asset('storage/' . auth()->user()->profile_photo)
                        : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=111827&color=fff&size=300' }}"
                    class="profile-avatar"
                >

                <div>

                    <h2 style="
                        margin:0 0 8px;
                        font-size:30px;
                        font-weight:800;
                        color:var(--text);
                    ">
                        {{ auth()->user()->name }}
                    </h2>

                    <p style="
                        color:var(--text-light);
                        margin-bottom:18px;
                        font-size:14px;
                    ">
                        Your profile data will automatically generate your resume PDF
                    </p>

                    <label class="upload-btn">

                        Change Photo

                        <input
                            type="file"
                            name="profile_photo"
                            accept="image/*"
                            onchange="previewPhoto(event)"
                            hidden
                        >

                    </label>

                </div>

            </div>

        </div>

        {{-- ================= GRID ================= --}}
        <div class="profile-grid">

            {{-- ================= BASIC ================= --}}
            <div class="card section-card">

                <div class="section-header">
                    <h3>Basic Information</h3>
                    <p>Personal and contact information</p>
                </div>

                <div class="form-group">
                    <label>Name</label>

                    <input type="text"
                           name="name"
                           value="{{ auth()->user()->name }}">
                </div>

                <div class="form-group">
                    <label>Email</label>

                    <input type="email"
                           value="{{ auth()->user()->email }}"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Phone</label>

                    <input type="text"
                           name="phone"
                           value="{{ auth()->user()->phone }}">
                </div>

                <div class="form-group">
                    <label>Date Of Birth</label>

                    <input type="date"
                           name="dob"
                           value="{{ auth()->user()->dob }}">
                </div>

                <div class="form-group">
                    <label>Address</label>

                    <textarea name="address"
                              rows="5">{{ auth()->user()->address }}</textarea>
                </div>

            </div>

            {{-- ================= ACADEMIC ================= --}}
            <div class="card section-card">

                <div class="section-header">
                    <h3>Academic Details</h3>
                    <p>Educational background</p>
                </div>

                <div class="form-group">
                    <label>College</label>

                    <input type="text"
                           name="college"
                           value="{{ auth()->user()->college }}">
                </div>

                <div class="form-group">
                    <label>Department</label>

                    <input type="text"
                           name="department"
                           value="{{ auth()->user()->department }}">
                </div>

                <div class="form-group">
                    <label>Year</label>

                    <input type="text"
                           name="year"
                           value="{{ auth()->user()->year }}">
                </div>

                <div class="form-group">
                    <label>CGPA</label>

                    <input type="text"
                           name="cgpa"
                           value="{{ auth()->user()->cgpa }}">
                </div>

            </div>

            {{-- ================= SKILLS ================= --}}
            <div class="card section-card">

                <div class="section-header">
                    <h3>Skills</h3>
                    <p>Technical and communication strengths</p>
                </div>

                <div class="form-group">
                    <label>Technical Skills</label>

                    <textarea name="skills"
                              rows="6"
                              placeholder="Laravel, PHP, MySQL, Java...">{{ auth()->user()->skills }}</textarea>
                </div>

                <div class="form-group">
                    <label>Soft Skills</label>

                    <textarea name="soft_skills"
                              rows="6"
                              placeholder="Leadership, Communication, Teamwork...">{{ auth()->user()->soft_skills }}</textarea>
                </div>

            </div>

            {{-- ================= LINKS ================= --}}
            <div class="card section-card">

                <div class="section-header">
                    <h3>Links & Resume</h3>
                    <p>Professional portfolio and resume upload</p>
                </div>

                <div class="form-group">
                    <label>GitHub</label>

                    <input type="text"
                           name="github"
                           value="{{ auth()->user()->github }}">
                </div>

                <div class="form-group">
                    <label>LinkedIn</label>

                    <input type="text"
                           name="linkedin"
                           value="{{ auth()->user()->linkedin }}">
                </div>

                <div class="form-group">
                    <label>Portfolio</label>

                    <input type="text"
                           name="portfolio"
                           value="{{ auth()->user()->portfolio }}">
                </div>

                <div class="resume-box">

                    <div style="margin-bottom:18px;">

                        <h4 style="
                            margin:0 0 6px;
                            font-size:18px;
                            color:var(--text);
                        ">
                            Uploaded Resume
                        </h4>

                        <p style="
                            margin:0;
                            color:var(--text-light);
                            font-size:13px;
                        ">
                            Optional manual resume upload
                        </p>

                    </div>

                    <label class="resume-upload">

                        <input type="file"
                               name="resume"
                               hidden>

                        Choose Resume File

                    </label>

                    @if(auth()->user()->resume)

                        <div class="resume-current">

                            <div>

                                <div style="
                                    font-size:14px;
                                    font-weight:700;
                                    color:var(--text);
                                    margin-bottom:4px;
                                ">
                                    Current Resume
                                </div>

                                <div style="
                                    font-size:13px;
                                    color:var(--text-light);
                                ">
                                    Resume already uploaded
                                </div>

                            </div>

                            <a href="{{ asset('storage/' . auth()->user()->resume) }}"
                               target="_blank"
                               class="resume-view-btn">
                                View
                            </a>

                        </div>

                    @endif

                </div>

            </div>

            {{-- ================= CAREER OBJECTIVE ================= --}}
            <div class="card section-card full-width-card">

                <div class="section-header">
                    <h3>Career Objective</h3>
                    <p>This will appear in your generated resume</p>
                </div>

                <div class="form-group">
                    <textarea
                        name="career_objective"
                        rows="6"
                        placeholder="Write a professional career objective...">{{ auth()->user()->career_objective }}</textarea>
                </div>

            </div>

            {{-- ================= PROJECTS ================= --}}
            <div class="card section-card full-width-card">

                <div class="section-header">
                    <h3>Projects</h3>
                    <p>Add your academic or personal projects</p>
                </div>

                <div class="form-group">
                    <textarea
                        name="projects"
                        rows="10"
                        placeholder="Project Name - Description">{{ auth()->user()->projects }}</textarea>
                </div>

            </div>

            {{-- ================= ACHIEVEMENTS ================= --}}
            <div class="card section-card">

                <div class="section-header">
                    <h3>Achievements</h3>
                    <p>Certifications and accomplishments</p>
                </div>

                <div class="form-group">
                    <textarea
                        name="achievements"
                        rows="8"
                        placeholder="Hackathons, awards, recognitions...">{{ auth()->user()->achievements }}</textarea>
                </div>

            </div>

            {{-- ================= LANGUAGES ================= --}}
            <div class="card section-card">

                <div class="section-header">
                    <h3>Languages & Hobbies</h3>
                    <p>Additional personal information</p>
                </div>

                <div class="form-group">
                    <label>Languages</label>

                    <input type="text"
                           name="languages"
                           placeholder="English, Tamil..."
                           value="{{ auth()->user()->languages }}">
                </div>

                <div class="form-group">
                    <label>Hobbies</label>

                    <input type="text"
                           name="hobbies"
                           placeholder="Music, Coding..."
                           value="{{ auth()->user()->hobbies }}">
                </div>

            </div>

        </div>

        {{-- ================= ACTIONS ================= --}}
        <div class="profile-actions">

            <a href="/student/profile"
               class="cancel-btn">
                Cancel
            </a>

            <button type="submit"
                    class="save-btn">
                Save Changes
            </button>

        </div>

    </form>

</div>

<script>

function previewPhoto(event){

    const image =
        document.getElementById('previewImage');

    image.src =
        URL.createObjectURL(event.target.files[0]);

}

</script>

<style>

.profile-top-card{
    border-radius:28px;
    padding:35px;
    margin-bottom:28px;
}

.profile-avatar-section{
    display:flex;
    align-items:center;
    gap:28px;
    flex-wrap:wrap;
}

.profile-avatar{
    width:160px;
    height:160px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid var(--border);
    box-shadow:0 12px 30px rgba(0,0,0,0.12);
}

.upload-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:#111827;
    color:white;
    padding:13px 20px;
    border-radius:14px;
    cursor:pointer;
    font-weight:700;
}

.profile-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(340px,1fr));
    gap:24px;
}

.full-width-card{
    grid-column:1 / -1;
}

.section-card{
    border-radius:26px;
    padding:28px;
}

.section-header{
    margin-bottom:24px;
}

.section-header h3{
    margin:0 0 6px;
    font-size:24px;
    font-weight:800;
    color:var(--text);
}

.section-header p{
    margin:0;
    color:var(--text-light);
    font-size:14px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:700;
    color:var(--text);
}

.form-group input,
.form-group textarea{
    width:100%;
    background:var(--bg);
    border:1px solid var(--border);
    border-radius:16px;
    padding:14px 15px;
    color:var(--text);
    font-size:14px;
}

.form-group textarea{
    resize:vertical;
}

.form-group input:focus,
.form-group textarea:focus{
    outline:none;
    border-color:#111827;
}

.resume-box{
    margin-top:10px;
    padding:22px;
    border-radius:22px;
    border:1px solid var(--border);
    background:rgba(0,0,0,0.02);
}

body.dark-mode .resume-box{
    background:rgba(255,255,255,0.02);
}

.resume-upload{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:16px;
    border-radius:16px;
    border:2px dashed var(--border);
    background:var(--card);
    color:var(--text);
    font-weight:700;
    cursor:pointer;
}

.resume-current{
    margin-top:18px;
    padding:16px 18px;
    border-radius:16px;
    background:var(--card);
    border:1px solid var(--border);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
}

.resume-view-btn{
    background:#111827;
    color:white;
    padding:10px 16px;
    border-radius:12px;
    text-decoration:none;
    font-weight:700;
}

.profile-actions{
    margin-top:32px;
    display:flex;
    justify-content:flex-end;
    gap:14px;
    flex-wrap:wrap;
}

.cancel-btn{
    background:var(--card);
    border:1px solid var(--border);
    color:var(--text);
    padding:14px 22px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
}

.save-btn{
    background:#111827;
    color:white;
    border:none;
    padding:14px 24px;
    border-radius:14px;
    font-weight:700;
    cursor:pointer;
    font-size:14px;
}

@media(max-width:900px){

    .profile-grid{
        grid-template-columns:1fr;
    }

}

@media(max-width:700px){

    .profile-top-card,
    .section-card{
        padding:22px;
    }

    .profile-avatar-section{
        flex-direction:column;
        align-items:flex-start;
    }

    .profile-avatar{
        width:130px;
        height:130px;
    }

    h1{
        font-size:30px !important;
    }

    .profile-actions{
        flex-direction:column;
    }

    .cancel-btn,
    .save-btn{
        width:100%;
        text-align:center;
    }

}

</style>

@endsection