@extends('layouts.app')

@section('content')

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
    flex-wrap:wrap;
    gap:15px;
">

    <div>

        <h1 style="font-size:32px; margin-bottom:6px; color:var(--text);">
            Mails
        </h1>

        <p style="color:var(--text-light); font-size:15px;">
            Recruitment updates from the placement cell
        </p>

    </div>

    <div style="
        background:var(--text);
        color:var(--card);
        padding:10px 18px;
        border-radius:14px;
        font-size:14px;
        font-weight:600;
    ">
        Inbox: {{ $notifications->count() }}
    </div>

</div>

{{-- TOP BAR --}}
<div class="card" style="margin-bottom:22px; border-radius:20px;">

    <div style="display:flex; gap:15px; flex-wrap:wrap;">

        <input
            type="text"
            id="mailSearch"
            placeholder="Search mails..."
            style="
                flex:1;
                min-width:240px;
                padding:14px 18px;
                border-radius:14px;
                border:1px solid var(--border);
                background:var(--bg);
                color:var(--text);
                outline:none;
                font-size:14px;
            "
            onkeyup="searchMails()"
        >

        <button class="btn" onclick="markAllRead()" style="border-radius:14px; padding:12px 18px;">
            Mark All as Read
        </button>

    </div>

</div>

{{-- MAIL LIST --}}
<div class="card" style="padding:0; overflow:hidden; border-radius:22px;">

@forelse($notifications as $index => $notification)

@php

    $status = $notification->data['status'] ?? null;

    $title = $notification->data['title'] ?? 'Notification';

    $message = $notification->data['message'] ?? '';

    $isUnread = is_null($notification->read_at);

    $sender = 'Placement Cell';

    $category = 'General';

    $icon = '📩';
    $accent = '#6b7280';

    if($status == 'selected'){
        $category = 'Selection';
        $icon = '🎉';
        $accent = '#16a34a';
    }

    elseif($status == 'rejected'){
        $category = 'Rejected';
        $icon = '❌';
        $accent = '#dc2626';
    }

    elseif(isset($notification->data['mode'])){
        $category = 'Interview';
        $icon = '🧠';
        $accent = '#2563eb';
    }

    $preview = \Illuminate\Support\Str::limit($message, 90);

@endphp

{{-- MAIL ITEM --}}
<div class="mail-item"
     data-search="{{ strtolower($title.' '.$message.' '.$category) }}"
     style="
        border-bottom:1px solid var(--border);
        background: {{ $isUnread ? 'var(--card)' : 'var(--bg)' }};
        border-left:6px solid {{ $isUnread ? $accent : 'transparent' }};
        transition:0.25s ease;
        box-shadow: {{ $isUnread ? '0 6px 18px rgba(0,0,0,0.06)' : 'none' }};
     ">

    <div onclick="toggleMail({{ $index }})"
         style="cursor:pointer; padding:22px;">

        <div style="display:flex; gap:18px; align-items:flex-start;">

            {{-- UNREAD DOT --}}
            <div style="width:14px; padding-top:18px;">
                @if($isUnread)
                    <div style="width:10px; height:10px; border-radius:50%; background:{{ $accent }};"></div>
                @endif
            </div>

            {{-- ICON --}}
            <div style="
                width:52px;
                height:52px;
                border-radius:16px;
                background:{{ $accent }};
                color:white;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:20px;
                flex-shrink:0;
            ">
                {{ $icon }}
            </div>

            {{-- CONTENT --}}
            <div style="flex:1; min-width:260px;">

                <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">

                    <div>

                        <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">

                            <h3 style="margin:0; font-size:16px; color:var(--text);">
                                {{ $sender }}
                            </h3>

                            <span style="
                                font-size:12px;
                                padding:4px 10px;
                                border-radius:999px;
                                background:{{ $accent }}15;
                                color:{{ $accent }};
                                font-weight:600;
                            ">
                                {{ $category }}
                            </span>

                        </div>

                        <p style="margin:6px 0 4px; font-weight:700; color:var(--text);">
                            {{ $title }}
                        </p>

                        <p style="margin:0; font-size:13px; color:var(--text-light);">
                            {{ $preview }}
                        </p>

                    </div>

                    <small style="color:var(--text-light); white-space:nowrap;">
                        {{ $notification->created_at->diffForHumans() }}
                    </small>

                </div>

            </div>

        </div>

    </div>

    {{-- EXPANDED --}}
    <div id="mail-body-{{ $index }}" style="display:none; padding:0 22px 22px 90px;">

        <div style="
            background:var(--card);
            border:1px solid var(--border);
            border-radius:18px;
            padding:20px;
        ">

            <div style="white-space:pre-line; color:var(--text); line-height:1.8;">
                {{ $message }}
            </div>

            <div style="margin-top:15px; text-align:right;">
                <button class="btn" onclick="toggleMail({{ $index }})">
                    Close
                </button>
            </div>

        </div>

    </div>

</div>

@empty

<div style="text-align:center; padding:100px 20px;">
    <h2>No Notifications</h2>
</div>

@endforelse

</div>

<script>

function searchMails(){

    let input = document.getElementById('mailSearch').value.toLowerCase();

    document.querySelectorAll('.mail-item').forEach(mail => {

        let text = mail.getAttribute('data-search');

        mail.style.display = text.includes(input) ? 'block' : 'none';

    });

}

function toggleMail(index){

    let body = document.getElementById('mail-body-' + index);

    body.style.display = body.style.display === 'block' ? 'none' : 'block';

}

function markAllRead(){

    document.querySelectorAll('[style*="border-radius:50%"]').forEach(dot => {
        dot.remove();
    });

}

</script>

@endsection