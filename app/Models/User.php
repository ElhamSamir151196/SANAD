<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const ROLES = ['student', 'parent', 'counselor'];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'gender',
        'birth_date',
        'grade',
        'class_name',
        'specialization',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'birth_date'        => 'date',
            'is_active'         => 'boolean',
        ];
    }

    // ── Role helpers ──────────────────────────────────────────────────────────

    public function isCounselor(): bool
    {
        return $this->role === 'counselor';
    }

    public function isParent(): bool
    {
        return $this->role === 'parent';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    // ── Student relationships ─────────────────────────────────────────────────

    
    

    // ── Counselor / Parent → Students ─────────────────────────────────────────

    /** الطلاب المرتبطون بالمرشد أو ولي الأمر */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'student_relations',
            'related_user_id',
            'student_id'
        )->wherePivot('role', $this->role);
    }

    // ── Mood ──────────────────────────────────────────────────────────────────

    public function moodCheckins(): HasMany
    {
        return $this->hasMany(MoodCheckin::class, 'student_id');
    }

    public function latestMood(): ?MoodCheckin
    {
        return $this->moodCheckins()->latest('checked_at')->first();
    }

    // ── Cases ─────────────────────────────────────────────────────────────────

    public function wellbeingCasesAsStudent(): HasMany
    {
        return $this->hasMany(WellbeingCase::class, 'student_id');
    }

    public function wellbeingCasesAsCounselor(): HasMany
    {
        return $this->hasMany(WellbeingCase::class, 'counselor_id');
    }

    // ── Bullying ──────────────────────────────────────────────────────────────

    public function bullyingReportsSubmitted(): HasMany
    {
        return $this->hasMany(BullyingReport::class, 'reporter_id');
    }

    public function bullyingReportsAgainst(): HasMany
    {
        return $this->hasMany(BullyingReport::class, 'reported_student_id');
    }

    // ── AI Insights ───────────────────────────────────────────────────────────

    public function aiInsights(): HasMany
    {
        return $this->hasMany(AiInsight::class, 'student_id');
    }

    /*************************************************** */ 
 
 
    // ── Relations ──────────────────────────────────────────
 
    /** Parents/counselors of this student */
    public function relatedUsers()
    {
        return $this->hasMany(StudentRelation::class, 'student_id');
    }
 
 
    /** Students of this parent */
    public function studentChildren()
    {
        return $this->belongsToMany(
            User::class,
            'student_relations',
            'related_user_id',
            'student_id'
        )->wherePivot('role', 'parent');
    }
 
    /** Students of this counselor */
    public function counselorStudents()
    {
        return $this->belongsToMany(
            User::class,
            'student_relations',
            'related_user_id',
            'student_id'
        )->wherePivot('role', 'counselor');
    }
 
    /** Parents of this student */
    public function parents()
    {
        return $this->belongsToMany(
            User::class,
            'student_relations',
            'student_id',
            'related_user_id'
        )->wherePivot('role', 'parent');
    }
 
    /** Counselors of this student */
    public function counselors()
    {
        return $this->belongsToMany(
            User::class,
            'student_relations',
            'student_id',
            'related_user_id'
        )->wherePivot('role', 'counselor');
    }
 
   
 
   
 
    public function bullyingReportsAsReporter()
    {
        return $this->hasMany(BullyingReport::class, 'reporter_id');
    }
 
    
 
    

}