<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserLessonProgress extends Pivot
{

    /**
     * The table associated with the model.
     */

    protected $table = 'user_lesson_progress';

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'user_id',
        'lesson_id',
        'completed'
    ];


    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}