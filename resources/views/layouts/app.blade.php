<!DOCTYPE html>
<html>
<head>

    <title>Placement System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Inter,sans-serif;
}

:root{

    --bg:#f5f7fb;
    --card:#ffffff;

    --text:#111827;
    --text-light:#6b7280;

    --border:#e5e7eb;

    --sidebar:#0b0b0f;
    --sidebar-hover:#18181b;
    --sidebar-text:#d1d5db;

    --table-head:#f3f4f6;

    --success-bg:#ecfdf5;
    --success-border:#22c55e;
    --success-text:#166534;

    --error-bg:#fef2f2;
    --error-border:#ef4444;
    --error-text:#991b1b;

    --shadow:0 10px 30px rgba(0,0,0,0.06);

    --hover:#f3f4f6;
}

body.dark-mode{

    --bg:#050505;
    --card:#111111;

    --text:#ffffff;
    --text-light:#a1a1aa;

    --border:#27272a;

    --sidebar:#000000;
    --sidebar-hover:#18181b;
    --sidebar-text:#f4f4f5;

    --table-head:#18181b;

    --success-bg:#052e16;
    --success-border:#22c55e;
    --success-text:#dcfce7;

    --error-bg:#450a0a;
    --error-border:#ef4444;
    --error-text:#fee2e2;

    --shadow:0 10px 35px rgba(0,0,0,0.45);

    --hover:#18181b;
}

body{
    background:var(--bg);
    color:var(--text);
    overflow-x:hidden;
    transition:0.3s ease;
}

a{
    text-decoration:none;
}

img{
    max-width:100%;
}

::-webkit-scrollbar{
    width:8px;
    height:8px;
}

::-webkit-scrollbar-thumb{
    background:#525252;
    border-radius:999px;
}

/* ================= SIDEBAR ================= */

.sidebar{

    width:260px;
    height:100vh;

    position:fixed;
    left:0;
    top:0;

    background:var(--sidebar);

    display:flex;
    flex-direction:column;

    z-index:999;

    border-right:1px solid rgba(255,255,255,0.04);
}

.logo{

    padding:28px 22px 18px;

    color:white;

    font-size:24px;
    font-weight:900;
    letter-spacing:1px;
}

.sidebar-links{

    flex:1;

    overflow-y:auto;

    padding:10px 18px 20px;
}

.sidebar-links a{

    display:flex;
    align-items:center;
    gap:12px;

    padding:14px 16px;

    border-radius:16px;

    color:var(--sidebar-text);

    margin-bottom:10px;

    transition:0.2s ease;

    font-size:14px;
    font-weight:700;
}

.sidebar-links a:hover{

    background:var(--sidebar-hover);

    color:white;

    transform:translateX(3px);
}

.sidebar-links a.active{

    background:white;

    color:black;

    font-weight:800;

    box-shadow:0 8px 25px rgba(255,255,255,0.12);
}

.sidebar-bottom{

    padding:18px;

    border-top:1px solid rgba(255,255,255,0.06);
}

/* ================= MAIN ================= */

.main{

    margin-left:260px;

    width:calc(100% - 260px);

    min-height:100vh;

    padding:30px;

    animation:pageFade 0.25s ease;
}

/* ================= MOBILE ================= */

.topbar{

    display:none;

    justify-content:space-between;
    align-items:center;

    position:fixed;

    top:0;
    left:0;
    right:0;

    background:rgba(255,255,255,0.82);

    backdrop-filter:blur(14px);

    border-bottom:1px solid var(--border);

    padding:14px 18px;

    z-index:998;
}

body.dark-mode .topbar{
    background:rgba(0,0,0,0.82);
}

.mobile-title{

    font-size:18px;
    font-weight:900;

    color:var(--text);
}

.menu-btn{

    border:none;

    background:black;
    color:white;

    width:42px;
    height:42px;

    border-radius:12px;

    cursor:pointer;

    font-size:18px;
}

body.dark-mode .menu-btn{

    background:white;
    color:black;
}

.overlay{

    position:fixed;

    inset:0;

    background:rgba(0,0,0,0.6);

    z-index:997;

    display:none;
}

.overlay.active{
    display:block;
}

/* ================= CARD ================= */

.card{

    background:var(--card);

    border:1px solid var(--border);

    border-radius:24px;

    padding:24px;

    margin-bottom:22px;

    box-shadow:var(--shadow);

    transition:0.25s ease;
}

.card:hover{

    transform:translateY(-2px);

    border-color:#9ca3af22;
}

/* ================= GRID ================= */

.grid{
    display:grid;
    gap:22px;
}

.grid-2{
    grid-template-columns:repeat(2,minmax(0,1fr));
}

.grid-3{
    grid-template-columns:repeat(3,minmax(0,1fr));
}

/* ================= BUTTONS ================= */

.btn{

    background:black;
    color:white;

    border:none;

    padding:12px 18px;

    border-radius:14px;

    cursor:pointer;

    font-weight:700;

    transition:0.2s ease;
}

.btn:hover{
    transform:translateY(-1px);
}

body.dark-mode .btn{

    background:white;
    color:black;
}

.btn-outline{

    background:transparent;

    border:1px solid var(--border);

    color:var(--text);
}

body.dark-mode .btn-outline{

    background:#111111;

    color:white;
}

/* ================= ALERTS ================= */

.popup-alert{

    position:fixed;

    top:22px;
    right:22px;

    min-width:320px;
    max-width:420px;

    padding:18px 20px;

    border-radius:20px;

    z-index:99999;

    box-shadow:0 20px 50px rgba(0,0,0,0.18);

    animation:slideIn 0.35s ease;
}

.popup-success{

    background:var(--success-bg);

    border:1px solid var(--success-border);

    color:var(--success-text);
}

.popup-error{

    background:var(--error-bg);

    border:1px solid var(--error-border);

    color:var(--error-text);
}

.popup-title{

    font-size:15px;
    font-weight:900;

    margin-bottom:5px;
}

.popup-message{

    font-size:14px;

    line-height:1.6;
}

/* ================= LOADER ================= */

.page-loader{

    position:fixed;

    inset:0;

    background:rgba(255,255,255,0.7);

    backdrop-filter:blur(8px);

    z-index:999999;

    display:none;

    align-items:center;
    justify-content:center;
}

body.dark-mode .page-loader{
    background:rgba(0,0,0,0.75);
}

.loader-box{

    background:var(--card);

    border:1px solid var(--border);

    padding:30px;

    border-radius:28px;

    display:flex;
    flex-direction:column;
    align-items:center;

    gap:18px;

    min-width:230px;
}

.loader-spinner{

    width:58px;
    height:58px;

    border-radius:50%;

    border:4px solid rgba(255,255,255,0.12);
    border-top:4px solid black;

    animation:spin 0.8s linear infinite;
}

body.dark-mode .loader-spinner{
    border-top:4px solid white;
}

.loader-text{

    font-size:15px;
    font-weight:800;

    color:var(--text);
}

.loader-subtext{

    font-size:13px;

    color:var(--text-light);

    margin-top:-8px;
}

/* ================= THEME BUTTON ================= */

.theme-toggle{

    width:100%;

    margin-top:12px;

    background:#18181b;

    border:1px solid #27272a;

    color:white;

    padding:13px;

    border-radius:14px;

    cursor:pointer;

    font-weight:800;
}

/* ================= ANIMATIONS ================= */

@keyframes spin{
    from{
        transform:rotate(0deg);
    }
    to{
        transform:rotate(360deg);
    }
}

@keyframes slideIn{
    from{
        opacity:0;
        transform:translateY(-20px) translateX(20px);
    }
    to{
        opacity:1;
        transform:translateY(0) translateX(0);
    }
}

@keyframes fadeOut{
    to{
        opacity:0;
        transform:translateY(-15px);
    }
}

@keyframes pageFade{
    from{
        opacity:0;
        transform:translateY(5px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* ================= RESPONSIVE ================= */

@media(max-width:950px){

    .sidebar{

        transform:translateX(-100%);

        transition:0.3s ease;
    }

    .sidebar.active{
        transform:translateX(0);
    }

    .topbar{
        display:flex;
    }

    .main{

        margin-left:0;

        width:100%;

        padding:18px;
        padding-top:90px;
    }

    .grid-2,
    .grid-3{
        grid-template-columns:1fr;
    }

    .popup-alert{

        left:14px;
        right:14px;

        min-width:auto;
        max-width:none;
    }
}

@media(max-width:600px){

    h1{
        font-size:30px !important;
    }

    h2{
        font-size:24px !important;
    }

    .card{

        padding:18px;

        border-radius:20px;
    }

    .main{

        padding:14px;
        padding-top:86px;
    }

    .btn,
    .btn-outline{
        width:100%;
    }
}

</style>

</head>

<body id="body">

{{-- ================= SUCCESS ================= --}}
@if(session('success'))

<div class="popup-alert popup-success" id="successPopup">

    <div class="popup-title">
        Success
    </div>

    <div class="popup-message">
        {{ session('success') }}
    </div>

</div>

@endif

{{-- ================= ERROR ================= --}}
@if(session('error'))

<div class="popup-alert popup-error" id="errorPopup">

    <div class="popup-title">
        Error
    </div>

    <div class="popup-message">
        {{ session('error') }}
    </div>

</div>

@endif

<div class="overlay"
     id="overlay"
     onclick="closeSidebar()"></div>

{{-- ================= MOBILE TOPBAR ================= --}}
<div class="topbar">

    <button class="menu-btn"
            onclick="toggleSidebar()">
        ☰
    </button>

    <div class="mobile-title">
        PLACEMENT
    </div>

</div>

{{-- ================= SIDEBAR ================= --}}
<div class="sidebar"
     id="sidebar">

    <div class="logo">
        PLACEMENT
    </div>

    <div class="sidebar-links">

        {{-- ADMIN --}}
        @if(auth()->check() && auth()->user()->role === 'admin')

            <a href="/admin/dashboard"
               class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="/admin/companies"
               class="{{ request()->is('admin/companies*') ? 'active' : '' }}">
                Companies
            </a>

            <a href="/admin/jobs"
               class="{{ request()->is('admin/jobs*') ? 'active' : '' }}">
                Jobs
            </a>

            <a href="/admin/applications"
               class="{{ request()->is('admin/applications*') ? 'active' : '' }}">
                Applications
            </a>

            <a href="/admin/interviews"
               class="{{ request()->is('admin/interviews*') ? 'active' : '' }}">
                Interviews
            </a>

            <a href="/admin/analytics"
               class="{{ request()->is('admin/analytics*') ? 'active' : '' }}">
                Analytics
            </a>

            <a href="/admin/tests"
               class="{{ request()->is('admin/tests*') ? 'active' : '' }}">
                MCQ Tests
            </a>

            <a href="/admin/certificates"
               class="{{ request()->is('admin/certificates*') ? 'active' : '' }}">
                Certificates
            </a>

        @endif

        {{-- STUDENT --}}
        @if(auth()->check() && auth()->user()->role === 'student')

            <a href="/student/dashboard"
               class="{{ request()->is('student/dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="/student/jobs"
               class="{{ request()->is('student/jobs*') ? 'active' : '' }}">
                Jobs
            </a>

            <a href="/student/saved-jobs"
               class="{{ request()->is('student/saved-jobs*') ? 'active' : '' }}">
                Saved Jobs
            </a>

            <a href="/student/applications"
               class="{{ request()->is('student/applications*') ? 'active' : '' }}">
                Applications
            </a>

            <a href="/student/interviews"
               class="{{ request()->is('student/interviews*') ? 'active' : '' }}">
                Interviews
            </a>

            <a href="/student/tests"
               class="{{ request()->is('student/tests*') ? 'active' : '' }}">
                Skill Assessments
            </a>

            <a href="/student/analytics"
               class="{{ request()->is('student/analytics*') ? 'active' : '' }}">
                Analytics
            </a>

            <a href="/student/notifications"
               class="{{ request()->is('student/notifications*') ? 'active' : '' }}">
                Mails
            </a>

            <a href="/student/profile"
               class="{{ request()->is('student/profile*') ? 'active' : '' }}">
                Profile
            </a>

        @endif

    </div>

    <div class="sidebar-bottom">

        <form method="POST"
              action="{{ route('logout') }}">
            @csrf

            <button class="btn"
                    style="width:100%;">
                Logout
            </button>

        </form>

        <button class="theme-toggle"
                id="themeBtn"
                onclick="toggleTheme()">
            🌙 Dark Mode
        </button>

    </div>

</div>

{{-- ================= MAIN ================= --}}
<div class="main">

    @yield('content')

</div>

{{-- ================= LOADER ================= --}}
<div class="page-loader"
     id="pageLoader">

    <div class="loader-box">

        <div class="loader-spinner"></div>

        <div class="loader-text">
            Loading...
        </div>

        <div class="loader-subtext">
            Please wait a moment
        </div>

    </div>

</div>

<script>

function toggleSidebar(){

    document
        .getElementById('sidebar')
        .classList.toggle('active');

    document
        .getElementById('overlay')
        .classList.toggle('active');
}

function closeSidebar(){

    document
        .getElementById('sidebar')
        .classList.remove('active');

    document
        .getElementById('overlay')
        .classList.remove('active');
}

/* ================= THEME ================= */

function setThemeUI(isDark){

    const btn =
        document.getElementById('themeBtn');

    btn.innerHTML =
        isDark
        ? '☀️ Light Mode'
        : '🌙 Dark Mode';
}

function toggleTheme(){

    document.body
        .classList.toggle('dark-mode');

    const isDark =
        document.body
        .classList.contains('dark-mode');

    localStorage.setItem(
        'theme',
        isDark ? 'dark' : 'light'
    );

    setThemeUI(isDark);
}

window.onload = function(){

    const savedTheme =
        localStorage.getItem('theme');

    if(savedTheme === 'dark'){

        document.body
            .classList.add('dark-mode');

        setThemeUI(true);

    }else{

        setThemeUI(false);
    }

    /* AUTO CLOSE POPUPS */

    const successPopup =
        document.getElementById('successPopup');

    const errorPopup =
        document.getElementById('errorPopup');

    if(successPopup){

        setTimeout(() => {

            successPopup.style.animation =
                'fadeOut 0.4s ease forwards';

            setTimeout(() => {
                successPopup.remove();
            }, 400);

        }, 3000);
    }

    if(errorPopup){

        setTimeout(() => {

            errorPopup.style.animation =
                'fadeOut 0.4s ease forwards';

            setTimeout(() => {
                errorPopup.remove();
            }, 400);

        }, 3500);
    }
};

</script>

</body>
</html>