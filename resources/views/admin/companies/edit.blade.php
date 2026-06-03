@extends('layouts.app')

@section('content')

<div style="
    max-width:760px;
    margin:auto;
">

    {{-- HEADER --}}
    <div style="margin-bottom:25px;">

        <h1 style="
            font-size:30px;
            font-weight:800;
            color:var(--text);
            margin-bottom:6px;
        ">
            Edit Company
        </h1>

        <p style="color:var(--text-light);">
            Update company details used in job postings
        </p>

    </div>

    {{-- ERRORS --}}
    @if($errors->any())
        <div class="card" style="
            background:#fff5f5;
            border:1px solid #fecaca;
            margin-bottom:20px;
            border-radius:16px;
        ">
            <div style="font-weight:700;color:#b91c1c;margin-bottom:10px;">
                Please fix the errors below:
            </div>

            <ul style="margin:0;padding-left:18px;color:#b91c1c;">
                @foreach($errors->all() as $error)
                    <li style="margin-bottom:4px;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="card" style="
        border-radius:20px;
        padding:28px;
        box-shadow:0 10px 25px rgba(0,0,0,0.05);
    ">

        <form method="POST" action="/admin/companies/update/{{ $company->id }}">

            @csrf

            {{-- COMPANY NAME --}}
            <div style="margin-bottom:18px;">
                <label style="
                    font-weight:700;
                    color:var(--text);
                    display:block;
                    margin-bottom:6px;
                ">
                    Company Name
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $company->name) }}"
                       placeholder="e.g. Tata Consultancy Services"
                       style="
                            width:100%;
                            padding:12px 14px;
                            border-radius:12px;
                            border:1px solid var(--border);
                            background:var(--card);
                            color:var(--text);
                            font-size:14px;
                            outline:none;
                            transition:0.2s ease;
                       "
                       onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.15)'"
                       onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'">
            </div>

            {{-- LOCATION --}}
            <div style="margin-bottom:18px;">
                <label style="
                    font-weight:700;
                    color:var(--text);
                    display:block;
                    margin-bottom:6px;
                ">
                    Location
                </label>

                <input type="text"
                       name="location"
                       value="{{ old('location', $company->location) }}"
                       placeholder="e.g. Chennai, Bangalore"
                       style="
                            width:100%;
                            padding:12px 14px;
                            border-radius:12px;
                            border:1px solid var(--border);
                            background:var(--card);
                            color:var(--text);
                            font-size:14px;
                            outline:none;
                            transition:0.2s ease;
                       "
                       onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.15)'"
                       onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'">
            </div>

            {{-- WEBSITE --}}
            <div style="margin-bottom:22px;">
                <label style="
                    font-weight:700;
                    color:var(--text);
                    display:block;
                    margin-bottom:6px;
                ">
                    Website
                </label>

                <input type="text"
                       name="website"
                       value="{{ old('website', $company->website) }}"
                       placeholder="https://company.com"
                       style="
                            width:100%;
                            padding:12px 14px;
                            border-radius:12px;
                            border:1px solid var(--border);
                            background:var(--card);
                            color:var(--text);
                            font-size:14px;
                            outline:none;
                            transition:0.2s ease;
                       "
                       onfocus="this.style.borderColor='#2563eb'; this.style.boxShadow='0 0 0 3px rgba(37,99,235,0.15)'"
                       onblur="this.style.borderColor='var(--border)'; this.style.boxShadow='none'">
            </div>

            {{-- ACTIONS --}}
            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                gap:12px;
                flex-wrap:wrap;
            ">

                <a href="/admin/companies"
                   style="
                        color:var(--text-light);
                        text-decoration:none;
                        font-weight:600;
                   ">
                    ← Back
                </a>

                <div style="display:flex;gap:12px;flex-wrap:wrap;">

                    <a href="/admin/companies"
                       class="btn"
                       style="
                            background:#111;
                            text-decoration:none;
                            border-radius:12px;
                       ">
                        Cancel
                    </a>

                    <button class="btn"
                            style="
                                background:#2563eb;
                                border-radius:12px;
                                padding:10px 18px;
                                font-weight:700;
                            ">
                        Update Company
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection