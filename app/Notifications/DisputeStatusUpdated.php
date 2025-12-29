<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisputeStatusUpdated extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $dispute, public $status)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $jobTitle = $this->dispute->job->title;
        $msg = "Dispute updated for job: {$jobTitle} - Status: {$this->status}";

        $url = route('disputes.show', $this->dispute->id);
        // If admin, maybe different URL? For now, standard view.

        return [
            'type' => 'dispute_updated',
            'message' => $msg,
            'url' => $url,
            'dispute_id' => $this->dispute->id,
            'new_status' => $this->status,
        ];
    }
}
