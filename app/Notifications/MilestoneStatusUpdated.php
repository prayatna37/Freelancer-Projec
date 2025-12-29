<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MilestoneStatusUpdated extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $milestone, public $status)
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
        $msg = "Milestone '{$this->milestone->title}' status updated to {$this->status}";
        if ($this->status === 'submitted') {
            $msg = "Work submitted for: " . $this->milestone->title;
        } elseif ($this->status === 'approved') {
            $msg = "Milestone approved: " . $this->milestone->title;
        } elseif ($this->status === 'revision_requested') {
            $msg = "Revision requested for: " . $this->milestone->title;
        }

        return [
            'type' => 'milestone_updated',
            'message' => $msg,
            'url' => route('contracts.show', $this->milestone->contract_id),
            'milestone_id' => $this->milestone->id,
            'new_status' => $this->status,
        ];
    }
}
