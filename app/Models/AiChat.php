<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiChat extends Model
{
    protected $fillable = ['student_id', 'chat_date', 'dominant_emotion', 'emotion_scores', 'alert_sent'];

    protected function casts(): array
    {
        return [
            'chat_date'      => 'date',
            'emotion_scores' => 'array',
            'alert_sent'     => 'boolean',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(AiChatMessage::class, 'chat_id');
    }
}