@extends('layouts.app')

@section('content')

<div style="max-width:1200px;margin:auto;">

    {{-- HEADER --}}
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
                font-size:32px;
                margin-bottom:6px;
            ">
                Certificate Verification
            </h1>

            <p style="
                color:gray;
                font-size:15px;
            ">
                Review and verify uploaded student certificates
            </p>

        </div>

    </div>

    {{-- TABLE CARD --}}
    <div class="card" style="
        padding:25px;
        border-radius:22px;
        overflow:auto;
    ">

        <table style="
            width:100%;
            border-collapse:collapse;
        ">

            <thead>

                <tr style="
                    border-bottom:1px solid #e5e7eb;
                ">

                    <th style="padding:15px;text-align:left;">Student</th>

                    <th style="padding:15px;text-align:left;">Certificate</th>

                    <th style="padding:15px;text-align:left;">Status</th>

                    <th style="padding:15px;text-align:left;">Uploaded</th>

                    <th style="padding:15px;text-align:left;">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($certificates as $cert)

                    <tr style="
                        border-bottom:1px solid #f1f5f9;
                    ">

                        {{-- STUDENT --}}
                        <td style="padding:18px 15px;">

                            <div style="font-weight:700;">
                                {{ $cert->user->name }}
                            </div>

                            <div style="
                                color:gray;
                                font-size:13px;
                                margin-top:4px;
                            ">
                                {{ $cert->user->email }}
                            </div>

                        </td>

                        {{-- TITLE --}}
                        <td style="padding:18px 15px;">

                            <div style="font-weight:600;">
                                {{ $cert->title }}
                            </div>

                        </td>

                        {{-- STATUS --}}
                        <td style="padding:18px 15px;">

                            <span style="
                                padding:7px 14px;
                                border-radius:999px;
                                font-size:12px;
                                font-weight:700;

                                background:
                                {{ $cert->status == 'approved'
                                    ? 'rgba(34,197,94,0.12)'
                                    : ($cert->status == 'rejected'
                                        ? 'rgba(239,68,68,0.12)'
                                        : 'rgba(245,158,11,0.12)') }};

                                color:
                                {{ $cert->status == 'approved'
                                    ? '#16a34a'
                                    : ($cert->status == 'rejected'
                                        ? '#dc2626'
                                        : '#d97706') }};
                            ">

                                {{ ucfirst($cert->status) }}

                            </span>

                        </td>

                        {{-- DATE --}}
                        <td style="padding:18px 15px;">

                            {{ $cert->created_at->format('d M Y') }}

                        </td>

                        {{-- ACTIONS --}}
                        <td style="padding:18px 15px;">

                            <div style="
                                display:flex;
                                gap:10px;
                                flex-wrap:wrap;
                            ">

                                <a href="{{ asset('storage/'.$cert->file_path) }}"
                                   target="_blank"
                                   class="btn btn-outline"
                                   style="border-radius:12px;">
                                    View
                                </a>

                                <form method="POST"
                                      action="/admin/certificates/{{ $cert->id }}/approve">

                                    @csrf

                                    <button class="btn"
                                            style="
                                                background:#16a34a;
                                                border-radius:12px;
                                            ">
                                        Approve
                                    </button>

                                </form>

                                <form method="POST"
                                      action="/admin/certificates/{{ $cert->id }}/reject">

                                    @csrf

                                    <button class="btn"
                                            style="
                                                background:#dc2626;
                                                border-radius:12px;
                                            ">
                                        Reject
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            style="
                                padding:60px;
                                text-align:center;
                                color:gray;
                            ">

                            No certificates uploaded yet

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection