<?php

namespace App\Notifications;

use App\Models\AiChat;
use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AiChatEmotionAlert extends Notification
{
    public function __construct(
        protected User   $student,
        protected AiChat $chat,
        protected string $dominantEmotion
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'      => 'تنبيه: مشاعر محادثة سند',
            'body'       => 'المشاعر المسيطرة للطالب ' . $this->student->name . ' في المحادثة: ' . $this->emotionLabel(),
            'student_id' => $this->student->id,
            'chat_id'    => $this->chat->id,
            'emotion'    => $this->dominantEmotion,
            'type'       => 'chat_emotion',
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $isCounselor = $notifiable->role === 'counselor';
        return (new MailMessage)
            ->subject('تنبيه مشاعر محادثة — منصة سند')
            ->greeting('مرحباً ' . $notifiable->name)
            ->line('سجّل الطالب ' . $this->student->name . ' مشاعر ' . $this->emotionLabel() . ' في محادثته مع سند.')
            ->line('الصف: ' . $this->student->grade . ' — ' . $this->student->class_name)
            ->when(
                $isCounselor,
                fn($m) => $m->action('عرض المحادثة', route('counselor.students.show', $this->student)),
                fn($m) => $m->action('عرض التفاصيل',  route('parent.child.show',     $this->student)),
            )
            ->line('يُنصح بالتواصل مع الطالب للاطمئنان عليه.')
            ->salutation('فريق منصة سند');
    }

    private function emotionLabel(): string
    {
        return match ($this->dominantEmotion) {
            'sad'     => 'sad',
            'anxious' => 'anxious',
            'angry'   => 'angry',
            'happy'   => 'happy',
            'confused'=> 'confused',
            default   => 'neutral',
        };
    }
}