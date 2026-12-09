<?php

namespace App\Notifications;

use App\Models\Complaint;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ComplaintStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public Complaint $complaint,
        public ?string $oldStatus,
        public string $newStatus,
        public ?string $remarks = null,
        public ?string $customMessage = null
    ) {}

    public function via(object $notifiable): array
    {
        // Start with database notifications; add 'mail' when MAIL_* is configured in .env.
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = $this->customMessage ?? match ($this->newStatus) {
            Complaint::STATUS_PENDING => "New complaint {$this->complaint->complaint_code} ({$this->complaint->title}) was submitted.",
            Complaint::STATUS_ASSIGNED => "Your complaint {$this->complaint->complaint_code} has been assigned to maintenance staff.",
            Complaint::STATUS_IN_PROGRESS => "Work is now in progress on your complaint {$this->complaint->complaint_code}.",
            Complaint::STATUS_RESOLVED => "Your complaint {$this->complaint->complaint_code} has been resolved! You can now submit feedback.",
            Complaint::STATUS_CLOSED => "Your complaint {$this->complaint->complaint_code} has been closed.",
            Complaint::STATUS_REJECTED => "Your complaint {$this->complaint->complaint_code} was rejected.",
            default => "Complaint {$this->complaint->complaint_code} status updated to {$this->newStatus}.",
        };

        return [
            'complaint_id' => $this->complaint->id,
            'complaint_code' => $this->complaint->complaint_code,
            'title' => $this->complaint->title,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'remarks' => $this->remarks,
            'message' => $message,
            'url' => route('complaints.show', $this->complaint),
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject("[CampusCare] {$this->complaint->complaint_code} - {$this->newStatus}")
            ->greeting("Hello {$notifiable->name},")
            ->line($this->toArray($notifiable)['message'])
            ->line("Complaint: {$this->complaint->title} ({$this->complaint->location})");

        if ($this->remarks) {
            $mail->line("Remarks: {$this->remarks}");
        }

        return $mail->action('View Complaint', route('complaints.show', $this->complaint));
    }
}
