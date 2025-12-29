<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Pivot
{

    /**
     * The table associated with the model.
     */

    protected $table = 'enrollments';

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'user_id',
        'course_id',
        'enrolled_at',
        'completed_at'
    ];

    /**
     * The attributes that should be cast.
     */

    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Scope to eager load progress percentage efficiently.
     */

    public function scopeWithProgressPercentage($query)
    {
        return $query->with(['course.lessons', 'user']);
    }


    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    /**
     * Calculate the enrollment progress percentage.
     */

    public function getProgressPercentageAttribute(): float
    {
        if (isset($this->attributes['cached_progress_percentage'])) {
            return $this->attributes['cached_progress_percentage'];
        }

        $totalLessons = $this->course->lessons()->count();

        if ($totalLessons === 0) {
            return 0;
        }

        $completedLessons = UserLessonProgress::where('user_id', $this->user_id)
            ->whereIn('lesson_id', $this->course->lessons()->pluck('id'))
            ->where('completed', true)
            ->count();

        return round(($completedLessons / $totalLessons) * 100, 2);
    }

    /**
     * Check if the enrollment is completed.
     */

    public function isCompleted(): bool
    {
        return $this->progress_percentage >= 100;
    }

}