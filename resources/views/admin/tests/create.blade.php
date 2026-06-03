@extends('layouts.app')

@section('content')

<div class="card" style="max-width:700px; margin:auto;">

    {{-- HEADER --}}
    <h1 style="margin-bottom:8px;">
        Create Mock Test
    </h1>

    <p style="color:gray; margin-bottom:20px;">
        Add a new assessment test for students
    </p>

    <form method="POST" action="/admin/tests/store">
        @csrf

        {{-- TITLE --}}
        <div style="margin-bottom:18px;">
            <label style="font-weight:600; display:block; margin-bottom:6px; font-size:15px;">
                Test Title
            </label>

            <input type="text"
                   name="title"
                   required
                   placeholder="Enter test title"
                   style="
                        width:100%;
                        padding:12px 14px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                   ">
        </div>

        {{-- DESCRIPTION --}}
        <div style="margin-bottom:18px;">
            <label style="font-weight:600; display:block; margin-bottom:6px; font-size:15px;">
                Description
            </label>

            <textarea name="description"
                      rows="4"
                      required
                      placeholder="Enter test description"
                      style="
                        width:100%;
                        padding:12px 14px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                        resize:vertical;
                      "></textarea>
        </div>

        {{-- TIME LIMIT --}}
        <div style="margin-bottom:22px;">
            <label style="font-weight:600; display:block; margin-bottom:6px; font-size:15px;">
                Time Limit (Minutes)
            </label>

            <input type="number"
                   name="time_limit"
                   required
                   placeholder="Example: 30"
                   style="
                        width:100%;
                        padding:12px 14px;
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        outline:none;
                        font-size:14px;
                   ">
        </div>

        {{-- BUTTON --}}
        <button class="btn" style="width:100%;">
            Create Test
        </button>

    </form>

</div>

@endsection