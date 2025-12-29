<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Certificate extends Model
{

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'user_id',
        'course_id',
        'unique_code',
        'issued_at',
    ];

    /**
     * The attributes that should be cast.
     */

    protected $casts = [
        'issued_at' => 'datetime',
    ];


    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a unique certificate code.
     */

    public static function generateUniqueCode(Course $course, User $user): string
    {
        $baseCode = sprintf('AURORA-C%d-U%d', $course->id, $user->id);
        $randomPart = Str::upper(Str::random(4));
        $uniqueCode = $baseCode . '-' . $randomPart;

        while (self::where('unique_code', $uniqueCode)->exists()) {
            $randomPart = Str::upper(Str::random(4));
            $uniqueCode = $baseCode . '-' . $randomPart;
        }

        return $uniqueCode;
    }

}