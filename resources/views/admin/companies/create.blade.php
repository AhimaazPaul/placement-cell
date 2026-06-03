@extends('layouts.app')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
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
            margin:0 0 6px 0;
            font-size:32px;
            font-weight:800;
            color:var(--text);
            letter-spacing:-0.5px;
        ">
            Add Company
        </h1>

        <p style="
            margin:0;
            color:var(--text-light);
            font-size:15px;
        ">
            Register a new company for recruitment and placements
        </p>

    </div>

    <a href="/admin/companies"
       class="btn btn-outline"
       style="
            text-decoration:none;
            padding:12px 18px;
            border-radius:14px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:600;
       ">

        ← Back to Companies

    </a>

</div>

{{-- ================= VALIDATION ERRORS ================= --}}
@if($errors->any())

    <div class="card"
         style="
            background:var(--error-bg);
            border:1px solid var(--error-border);
            color:var(--error-text);
            margin-bottom:24px;
            border-radius:20px;
         ">

        <div style="
            font-weight:700;
            margin-bottom:12px;
            font-size:16px;
        ">
            Please fix the following errors
        </div>

        <ul style="
            padding-left:20px;
            margin:0;
            line-height:2;
        ">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

{{-- ================= FORM CARD ================= --}}
<div class="card"
     style="
        max-width:850px;
        border-radius:26px;
        overflow:hidden;
        padding:0;
     ">

    {{-- TOP SECTION --}}
    <div style="
        padding:26px 30px;
        border-bottom:1px solid var(--border);
        background:rgba(128,128,128,0.03);
    ">

        <h2 style="
            margin:0 0 6px 0;
            color:var(--text);
            font-size:22px;
            font-weight:800;
        ">
            Company Information
        </h2>

        <p style="
            margin:0;
            color:var(--text-light);
            font-size:14px;
        ">
            Enter the details of the company below
        </p>

    </div>

    {{-- FORM --}}
    <form method="POST"
          action="/admin/companies/store">

        @csrf

        <div style="
            padding:30px;
        ">

            {{-- COMPANY NAME --}}
            <div style="margin-bottom:26px;">

                <label style="
                    display:block;
                    margin-bottom:10px;
                    font-weight:700;
                    color:var(--text);
                    font-size:14px;
                ">

                    Company Name

                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter company name"
                       style="
                            width:100%;
                            height:52px;
                            border-radius:16px;
                            border:1px solid var(--border);
                            background:var(--bg);
                            color:var(--text);
                            padding:0 18px;
                            font-size:15px;
                            outline:none;
                       ">

            </div>

            {{-- LOCATION --}}
            <div style="margin-bottom:26px;">

                <label style="
                    display:block;
                    margin-bottom:10px;
                    font-weight:700;
                    color:var(--text);
                    font-size:14px;
                ">

                    Location

                </label>

                <input type="text"
                       name="location"
                       value="{{ old('location') }}"
                       placeholder="Enter company location"
                       style="
                            width:100%;
                            height:52px;
                            border-radius:16px;
                            border:1px solid var(--border);
                            background:var(--bg);
                            color:var(--text);
                            padding:0 18px;
                            font-size:15px;
                            outline:none;
                       ">

            </div>

            {{-- WEBSITE --}}
            <div style="margin-bottom:35px;">

                <label style="
                    display:block;
                    margin-bottom:10px;
                    font-weight:700;
                    color:var(--text);
                    font-size:14px;
                ">

                    Website

                </label>

                <input type="text"
                       name="website"
                       value="{{ old('website') }}"
                       placeholder="https://example.com"
                       style="
                            width:100%;
                            height:52px;
                            border-radius:16px;
                            border:1px solid var(--border);
                            background:var(--bg);
                            color:var(--text);
                            padding:0 18px;
                            font-size:15px;
                            outline:none;
                       ">

            </div>

            {{-- ACTIONS --}}
            <div style="
                display:flex;
                gap:14px;
                flex-wrap:wrap;
                align-items:center;
            ">

                {{-- SAVE --}}
                <button class="btn"
                        style="
                            padding:13px 22px;
                            border-radius:14px;
                            font-weight:700;
                            font-size:14px;
                        ">

                    Save Company

                </button>

                {{-- CANCEL --}}
                <a href="/admin/companies"
                   class="btn btn-outline"
                   style="
                        text-decoration:none;
                        display:inline-flex;
                        align-items:center;
                        justify-content:center;
                        padding:13px 22px;
                        border-radius:14px;
                        font-weight:700;
                        font-size:14px;
                   ">

                    Cancel

                </a>

            </div>

        </div>

    </form>

</div>

@endsection