<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
//use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\BullyingReport;

class BullyingReportSubmitted extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(protected BullyingReport $report)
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
       return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'     => 'بلاغ تنمر جديد',
            'body'      => 'تم تقديم بلاغ تنمر يستدعي المراجعة.',
            'report_id' => $this->report->id,
            'type'      => 'bullying',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('بلاغ تنمر جديد — منصة سند')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('تم تقديم بلاغ تنمر جديد يستدعي مراجعتك.')
            ->line('الوصف: ' . str($this->report->description)->limit(100))
            ->action('عرض البلاغ', route('counselor.bullying.index'))
            ->line('شكراً لاهتمامك برفاهية الطلاب.')
            ->salutation('فريق منصة سند');
    }
}
