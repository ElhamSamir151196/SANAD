<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MoodCheckin extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'mood',
        'note',
        'checked_at',
    ];

    protected function casts(): array
    {
        return [
            'checked_at' => 'datetime',
        ];
    }

    // القيم السلبية التي تُطلق AI insight
    public const NEGATIVE_MOODS = ['sad', 'anxious', 'angry'];

    /*public const MOOD_LABELS = [
        'happy'   => 'سعيد',
        'good'    => 'بخير',
        'neutral' => 'محايد',
        'sad'     => 'حزين',
        'anxious' => 'قلق',
        'angry'   => 'غاضب',
    ];*/

    public const MOOD_COLORS = [
        'happy'   => '#22c55e',
        'good'    => '#86efac',
        'neutral' => '#94a3b8',
        'sad'     => '#60a5fa',
        'anxious' => '#f59e0b',
        'angry'   => '#ef4444',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function getMoodLabelAttribute(): string
    {
        return self::moodLabels()[$this->mood] ?? $this->mood;
    }

    public function getMoodColorAttribute(): string
    {
        return self::MOOD_COLORS[$this->mood] ?? '#94a3b8';
    }

    public static function moodValues(): array
    {
        return [
            'happy' => 5, 'good'    => 4, 'neutral' => 3,
            'sad'   => 2, 'anxious' => 1, 'angry'   => 0,
        ];
    }

    public static function moodLabels(): array
    {
        return [
            'happy'   => __('app.mood_happy') . ' 😊',
            'good'    => __('app.mood_good') . ' 🙂',
            'neutral' => __('app.mood_neutral') . ' 😐',
            'sad'     => __('app.mood_sad') . ' 😢',
            'anxious' => __('app.mood_anxious') . ' 😰',
            'angry'   => __('app.mood_angry') . ' 😠',
        ];
    }

    public function getColorAttribute(): string
    {
        return self::moodColors()[$this->mood] ?? '#6c757d';
    }

    public function getLabelAttribute(): string
    {
        return self::moodLabels()[$this->mood] ?? $this->mood;
    }

    // ── Helpers ────────────────────────────────────────────

    public static function moodColors(): array
    {
        return [
            'happy'   => '#28a745',
            'good'    => '#17a2b8',
            'neutral' => '#6c757d',
            'sad'     => '#007bff',
            'anxious' => '#fd7e14',
            'angry'   => '#dc3545',
        ];
    }

    
}
