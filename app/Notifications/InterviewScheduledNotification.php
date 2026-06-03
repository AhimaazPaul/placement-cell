<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InterviewScheduledNotification extends Notification
{
    use Queueable;

    protected $interview;

    public function __construct($interview)
    {
        $this->interview = $interview;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
{
    $job = $this->interview->application->jobPosting;

    $company = $job->company;

    return [

        'title' => 'Interview Scheduled',

        'message' =>

            "Your interview has been scheduled.\n\n" .

            "Job Role: " . $job->title . "\n" .

            "Company: " . $company->name . "\n" .

            "Location: " . $company->location . "\n" .

            "Interview Date: " .
            date('d M Y', strtotime($this->interview->interview_date)) . "\n" .

            "Interview Time: " .
            date('h:i A', strtotime($this->interview->interview_date)) . "\n\n" .

            "Please be prepared and attend on time.",

        'mode' => $this->interview->mode,

        'company' => $company->name,

        'location' => $company->location,
    ];
}
}