<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WellbeingCase extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'counselor_id',
        'type',
        'status',
        'description',
    ];

    public const TYPE_LABELS = [
        'academic'   => 'أكاديمي',
        'behavioral' => 'سلوكي',
        'emotional'  => 'عاطفي',
        'social'     => 'اجتماعي',
        'bullying'   => 'تنمر',
    ];

    public const STATUS_LABELS = [
        'open'        => 'مفتوح',
        'in_progress' => 'قيد المتابعة',
        'resolved'    => 'محلول',
        'closed'      => 'مغلق',
    ];

    public const STATUS_COLORS = [
        'open'        => 'danger',
        'in_progress' => 'warning',
        'resolved'    => 'success',
        'closed'      => 'secondary',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CaseNote::class, 'case_id');
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    // ── Helpers ────────────────────────────────────────────

    public static function types(): array
    {
        return [
            'academic'   => __('app.case_academic'),
            'behavioral' => __('app.case_behavioral'),
            'emotional'  => __('app.case_emotional'),
            'social'     => __('app.case_social'),
            'bullying'   => __('app.case_bullying'),
        ];
    }

    public static function statuses(): array
    {
        return [
            'open'        => __('app.case_open'),
            'in_progress' => __('app.case_in_progress'),
            'resolved'    => __('app.case_resolved'),
            'closed'      => __('app.case_closed'),
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return [
            'academic'   => __('app.case_academic'),
            'behavioral' => __('app.case_behavioral'),
            'emotional'  => __('app.case_emotional'),
            'social'     => __('app.case_social'),
            'bullying'   => __('app.case_bullying'),
        ][$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'open'        => __('app.case_open'),
            'in_progress' => __('app.case_in_progress'),
            'resolved'    => __('app.case_resolved'),
            'closed'      => __('app.case_closed'),
        ][$this->status] ?? $this->status;
    }

}
