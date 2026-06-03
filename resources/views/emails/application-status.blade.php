<h2>Application Status Updated</h2>

<p>Hello {{ $application->user->name }},</p>

<p>
Your application for
<b>{{ $application->jobPosting->title }}</b>
at
<b>{{ $application->jobPosting->company->name }}</b>
has been updated.
</p>

<p>
New Status:
<b>{{ strtoupper($application->status) }}</b>
</p>

<p>
Thank you.
</p>