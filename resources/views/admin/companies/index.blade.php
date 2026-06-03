@extends('layouts.app')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:16px;
">

    <div>

        <h1 style="
            margin:0 0 6px 0;
            font-size:32px;
            font-weight:800;
            color:var(--text);
            letter-spacing:-0.5px;
        ">
            Company Management
        </h1>

        <p style="
            margin:0;
            color:var(--text-light);
            font-size:15px;
        ">
            Manage all registered companies
        </p>

    </div>

    <a href="/admin/companies/create"
       class="btn"
       style="
            text-decoration:none;
            padding:12px 18px;
            border-radius:14px;
            display:flex;
            align-items:center;
            gap:8px;
            font-weight:700;
            box-shadow:0 6px 18px rgba(37,99,235,0.18);
       ">

        + Add Company

    </a>

</div>

{{-- ================= SUCCESS MESSAGE ================= --}}
@if(session('success'))

    <div class="card"
         style="
            background:var(--success-bg);
            border:1px solid var(--success-border);
            color:var(--success-text);
            margin-bottom:24px;
            padding:18px 20px;
            border-radius:18px;
            font-weight:600;
         ">

        {{ session('success') }}

    </div>

@endif

{{-- ================= TABLE CARD ================= --}}
<div class="card"
     style="
        padding:0;
        overflow:hidden;
        border-radius:24px;
     ">

    {{-- TOP BAR --}}
    <div style="
        padding:22px 24px;
        border-bottom:1px solid var(--border);
        display:flex;
        justify-content:space-between;
        align-items:center;
        flex-wrap:wrap;
        gap:12px;
    ">

        <div>

            <h2 style="
                margin:0 0 4px 0;
                font-size:18px;
                color:var(--text);
            ">
                Registered Companies
            </h2>

            <p style="
                margin:0;
                font-size:13px;
                color:var(--text-light);
            ">
                Total Companies:
                <strong>{{ $companies->count() }}</strong>
            </p>

        </div>

    </div>

    {{-- TABLE WRAPPER --}}
    <div style="overflow-x:auto;">

        <table style="
            width:100%;
            border-collapse:collapse;
            min-width:750px;
        ">

            {{-- TABLE HEAD --}}
            <thead>

                <tr style="
                    background:var(--table-head);
                    border-bottom:1px solid var(--border);
                    text-align:left;
                ">

                    <th style="
                        padding:18px 22px;
                        font-size:13px;
                        text-transform:uppercase;
                        letter-spacing:0.5px;
                        color:var(--text-light);
                    ">
                        Company
                    </th>

                    <th style="
                        padding:18px 22px;
                        font-size:13px;
                        text-transform:uppercase;
                        letter-spacing:0.5px;
                        color:var(--text-light);
                    ">
                        Location
                    </th>

                    <th style="
                        padding:18px 22px;
                        font-size:13px;
                        text-transform:uppercase;
                        letter-spacing:0.5px;
                        color:var(--text-light);
                    ">
                        Website
                    </th>

                    <th style="
                        padding:18px 22px;
                        font-size:13px;
                        text-transform:uppercase;
                        letter-spacing:0.5px;
                        color:var(--text-light);
                    ">
                        Actions
                    </th>

                </tr>

            </thead>

            {{-- TABLE BODY --}}
            <tbody>

            @forelse($companies as $company)

                <tr style="
                    border-bottom:1px solid var(--border);
                    transition:0.2s ease;
                "
                onmouseover="this.style.background='rgba(128,128,128,0.04)'"
                onmouseout="this.style.background='transparent'">

                    {{-- COMPANY NAME --}}
                    <td style="padding:20px 22px;">

                        <div style="
                            display:flex;
                            align-items:center;
                            gap:14px;
                        ">

                            {{-- AVATAR --}}
                            <div style="
                                width:48px;
                                height:48px;
                                border-radius:14px;
                                background:linear-gradient(135deg,#111827,#374151);
                                color:white;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                font-weight:700;
                                font-size:16px;
                                flex-shrink:0;
                            ">

                                {{ strtoupper(substr($company->name,0,1)) }}

                            </div>

                            <div>

                                <div style="
                                    font-weight:700;
                                    color:var(--text);
                                    font-size:15px;
                                    margin-bottom:4px;
                                ">

                                    {{ $company->name }}

                                </div>

                                <div style="
                                    font-size:13px;
                                    color:var(--text-light);
                                ">

                                    Company Profile

                                </div>

                            </div>

                        </div>

                    </td>

                    {{-- LOCATION --}}
                    <td style="padding:20px 22px;">

                        <div style="
                            color:var(--text);
                            font-weight:500;
                        ">

                            {{ $company->location }}

                        </div>

                    </td>

                    {{-- WEBSITE --}}
                    <td style="padding:20px 22px;">

                        @if($company->website)

                            <a href="{{ $company->website }}"
                               target="_blank"
                               style="
                                    color:#2563eb;
                                    text-decoration:none;
                                    font-weight:600;
                                    font-size:14px;
                               ">

                                Visit Website →

                            </a>

                        @else

                            <span style="
                                color:var(--text-light);
                                font-size:14px;
                            ">
                                Not Available
                            </span>

                        @endif

                    </td>

                    {{-- ACTIONS --}}
                    <td style="padding:20px 22px;">

                        <div style="
                            display:flex;
                            gap:10px;
                            align-items:center;
                            flex-wrap:wrap;
                        ">

                            {{-- EDIT --}}
                            <a href="/admin/companies/edit/{{ $company->id }}"
                               style="
                                    background:#f59e0b;
                                    color:white;
                                    padding:10px 14px;
                                    border-radius:12px;
                                    text-decoration:none;
                                    font-size:13px;
                                    font-weight:700;
                                    transition:0.2s ease;
                               ">

                                Edit

                            </a>

                            {{-- DELETE --}}
                            <form method="POST"
                                  action="/admin/companies/delete/{{ $company->id }}">

                                @csrf

                                <button type="submit"
                                        onclick="return confirm('Delete this company?')"
                                        style="
                                            background:#ef4444;
                                            color:white;
                                            border:none;
                                            padding:10px 14px;
                                            border-radius:12px;
                                            cursor:pointer;
                                            font-size:13px;
                                            font-weight:700;
                                            transition:0.2s ease;
                                        ">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        style="
                            padding:80px 20px;
                            text-align:center;
                        ">

                        <div style="
                            display:flex;
                            flex-direction:column;
                            align-items:center;
                            gap:14px;
                        ">

                            <div style="
                                width:90px;
                                height:90px;
                                border-radius:24px;
                                background:var(--bg);
                                border:1px solid var(--border);
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                font-size:34px;
                            ">
                                🏢
                            </div>

                            <div>

                                <h2 style="
                                    margin:0 0 8px 0;
                                    color:var(--text);
                                ">
                                    No Companies Found
                                </h2>

                                <p style="
                                    margin:0;
                                    color:var(--text-light);
                                    font-size:14px;
                                ">
                                    Add your first company to start managing recruitment.
                                </p>

                            </div>

                        </div>

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ================= PAGINATION ================= --}}
@if ($companies->hasPages())

<div style="
    margin-top:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
">

    {{-- PREVIOUS --}}
    @if ($companies->onFirstPage())

        <span style="
            padding:10px 16px;
            border-radius:12px;
            background:var(--table-head);
            color:var(--text-light);
            border:1px solid var(--border);
            font-size:14px;
            font-weight:600;
        ">
            Previous
        </span>

    @else

        <a href="{{ $companies->previousPageUrl() }}"
           style="
                padding:10px 16px;
                border-radius:12px;
                background:black;
                color:white;
                text-decoration:none;
                font-size:14px;
                font-weight:600;
        ">

            Previous

        </a>

    @endif

    {{-- PAGE NUMBERS --}}
    @foreach ($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)

        @if ($page == $companies->currentPage())

            <span style="
                width:42px;
                height:42px;
                display:flex;
                align-items:center;
                justify-content:center;
                background:black;
                color:white;
                border-radius:12px;
                font-weight:700;
                font-size:14px;
            ">

                {{ $page }}

            </span>

        @else

            <a href="{{ $url }}"
               style="
                    width:42px;
                    height:42px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border:1px solid var(--border);
                    border-radius:12px;
                    text-decoration:none;
                    color:var(--text);
                    background:var(--card);
                    font-weight:600;
                    font-size:14px;
               ">

                {{ $page }}

            </a>

        @endif

    @endforeach

    {{-- NEXT --}}
    @if ($companies->hasMorePages())

        <a href="{{ $companies->nextPageUrl() }}"
           style="
                padding:10px 16px;
                border-radius:12px;
                background:black;
                color:white;
                text-decoration:none;
                font-size:14px;
                font-weight:600;
        ">

            Next

        </a>

    @else

        <span style="
            padding:10px 16px;
            border-radius:12px;
            background:var(--table-head);
            color:var(--text-light);
            border:1px solid var(--border);
            font-size:14px;
            font-weight:600;
        ">
            Next
        </span>

    @endif

</div>

@endif

@endsection