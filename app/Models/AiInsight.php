<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiInsight extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'insight',
        'type',
    ];

    public const TYPE_LABELS = [
        'warning'    => 'تحذير',
        'positive'   => 'إيجابي',
        'engagement' => 'تفاعل',
        'stress'     => 'ضغط',
    ];

    public const TYPE_COLORS = [
        'warning'    => 'danger',
        'positive'   => 'success',
        'engagement' => 'info',
        'stress'     => 'warning',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    public function getTypeColorAttribute(): string
    {
        return self::TYPE_COLORS[$this->type] ?? 'secondary';
    }

    /**
     * يولّد insight تلقائياً لو الطالب سجّل مزاج سلبي 3 مرات متتالية
     */
    public static function checkAndGenerate(User $student): void
    {
        $lastThree = MoodCheckin::where('student_id', $student->id)
            ->latest('checked_at')
            ->take(3)
            ->pluck('mood')
            ->toArray();

        if (count($lastThree) < 3) return;

        $allNegative = collect($lastThree)->every(
            fn($mood) => in_array($mood, MoodCheckin::NEGATIVE_MOODS)
        );

        if ($allNegative) {
            self::create([
                'student_id' => $student->id,
                'insight'    => 'سجّل الطالب مشاعر سلبية 3 مرات متتالية — يُنصح بالتواصل معه.',
                'type'       => 'warning',
            ]);
        }
    }
 

}
