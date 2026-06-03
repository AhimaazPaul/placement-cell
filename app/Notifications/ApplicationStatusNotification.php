<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationStatusNotification extends Notification
{
    use Queueable;

    protected $application;

    public function __construct($application)
    {
        $this->application = $application;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [

            'title' => 'Application Status Updated',

            'message' =>
                'Your application for ' .
                $this->application->jobPosting->title .
                ' at ' .
                $this->application->jobPosting->company->name .
                ' is now "' .
                strtoupper($this->application->status) .
                '".',

            'status' => $this->application->status,
        ];
    }
}