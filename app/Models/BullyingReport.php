<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BullyingReport extends Model
{
    use HasFactory;
    protected $fillable = [
        'reporter_id',
        'reported_student_id',
        'description',
        'status',
    ];

    public const STATUS_LABELS = [
        'pending'      => 'Pending', 
        'under_review' => 'Under Review',
        'resolved'     => 'Resolved ',
    ];

    public const STATUS_COLORS = [
        'pending'      => 'warning',
        'under_review' => 'info',
        'resolved'     => 'success',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedStudent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_student_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }
   
    public static function statuses(): array
    {
        return [
            'pending'      => __('app.pending'),
            'under_review' => __('app.under_review'),
            'resolved'     => __('app.resolved'),
        ];
    }
 
   
 
   
}
