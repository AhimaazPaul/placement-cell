<h2>Interview Scheduled</h2>

<p>Hello {{ $interview->application->user->name }},</p>

<p>
Your interview has been scheduled for:
</p>

<p>
<b>Job:</b>
{{ $interview->application->jobPosting->title }}
</p>

<p>
<b>Company:</b>
{{ $interview->application->jobPosting->company->name }}
</p>

<p>
<b>Date:</b>
{{ $interview->interview_date }}
</p>

<p>
<b>Mode:</b>
{{ ucfirst($interview->mode) }}
</p>

<p>
<b>Location:</b>
{{ $interview->location }}
</p>

<p>
Best wishes!
</p>