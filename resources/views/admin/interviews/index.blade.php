@extends('layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
">

    <div>
        <h1 style="margin-bottom:5px;">
            Interview Management
        </h1>

        <p style="color:gray;">
            View all scheduled interviews
        </p>
    </div>

</div>


<div class="card" style="overflow-x:auto;">

<table style="width:100%; border-collapse:collapse;">

<thead>

<tr style="background:#f8fafc; text-align:left; border-bottom:1px solid #e2e8f0;">

    <th style="padding:14px;">Student</th>
    <th style="padding:14px;">Company</th>
    <th style="padding:14px;">Job Role</th>
    <th style="padding:14px;">Interview Date</th>
    <th style="padding:14px;">Mode</th>
    <th style="padding:14px;">Location</th>
    <th style="padding:14px;">Actions</th>

</tr>

</thead>

<tbody>

@forelse($interviews as $interview)

<tr style="border-bottom:1px solid #f1f5f9;">

    <td style="padding:14px;">
        {{ $interview->application->user->name }}
    </td>

    <td style="padding:14px;">
        {{ $interview->application->jobPosting->company->name }}
    </td>

    <td style="padding:14px;">
        {{ $interview->application->jobPosting->title }}
    </td>

    <td style="padding:14px;">
        {{ \Carbon\Carbon::parse($interview->interview_date)->format('d M Y, h:i A') }}
    </td>

    <td style="padding:14px;">

        @if($interview->mode == 'online')
            <span style="background:#dbeafe;color:#1d4ed8;padding:6px 10px;border-radius:20px;">
                Online
            </span>
        @else
            <span style="background:#dcfce7;color:#15803d;padding:6px 10px;border-radius:20px;">
                Offline
            </span>
        @endif

    </td>

    <td style="padding:14px;">
        {{ $interview->location ?? 'N/A' }}
    </td>

    <td style="padding:14px;">

        <div style="display:flex; gap:10px; flex-wrap:wrap;">

            <a href="/admin/interview/{{ $interview->id }}/feedback"
               class="btn">

                Feedback

            </a>

        </div>

    </td>

</tr>

@empty

<tr>
    <td colspan="7" style="padding:20px;text-align:center;color:gray;">
        No interviews scheduled.
    </td>
</tr>

@endforelse

</tbody>

</table>

</div>

{{-- PAGINATION --}}
<div style="margin-top:20px; display:flex; justify-content:center;">
    {{ $interviews->links() }}
</div>

@endsection