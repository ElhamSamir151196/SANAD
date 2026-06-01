<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NegativeMoodAlert extends Notification
{
    use Queueable;

    public function __construct(
        protected User $student
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'      => 'تنبيه مزاج سلبي',
            'body'       => 'سجّل الطالب ' . $this->student->name . ' مشاعر سلبية 3 مرات متتالية.',
            'student_id' => $this->student->id,
            'type'       => 'mood_alert',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isCounselor = $notifiable->role === 'counselor';

        return (new MailMessage)
            ->subject('تنبيه: مشاعر سلبية متكررة — منصة سند')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('سجّل الطالب ' . $this->student->name . ' مشاعر سلبية 3 مرات متتالية.')
            ->line('الصف: ' . $this->student->grade . ' — ' . $this->student->class_name)
            ->when($isCounselor,
                fn($mail) => $mail->action('متابعة الطالب', route('counselor.students.show', $this->student)),
                fn($mail) => $mail->action('عرض التفاصيل', route('parent.child.show', $this->student)),
            )
            ->line('يُنصح بالتواصل مع الطالب في أقرب وقت.')
            ->salutation('فريق منصة سند');
    }
}