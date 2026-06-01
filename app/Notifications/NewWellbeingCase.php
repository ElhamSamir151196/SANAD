<?php

namespace App\Notifications;

use App\Models\WellbeingCase;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewWellbeingCase extends Notification
{
    use Queueable;

    public function __construct(
        protected WellbeingCase $case
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'   => 'حالة رفاهية جديدة',
            'body'    => 'تم فتح حالة جديدة للطالب ' . $this->case->student->name,
            'case_id' => $this->case->id,
            'type'    => 'case',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('حالة رفاهية جديدة — منصة سند')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم فتح حالة رفاهية جديدة للطالب: ' . $this->case->student->name)
            ->line('النوع: ' . $this->case->type_label)
            ->line('الوصف: ' . str($this->case->description)->limit(100))
            ->action('عرض الحالة', route('counselor.cases.show', $this->case))
            ->line('شكراً لاهتمامك برفاهية الطلاب.')
            ->salutation('فريق منصة سند');
    }
}