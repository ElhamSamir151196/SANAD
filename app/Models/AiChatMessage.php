<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiChatMessage extends Model
{
    protected $fillable = ['chat_id', 'role', 'content', 'emotion_tags'];

    protected function casts(): array
    {
        return ['emotion_tags' => 'array'];
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(AiChat::class, 'chat_id');
    }
}