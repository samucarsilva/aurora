<?php

namespace App\Models;

use App\Traits\GeneratesUniqueSlug;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{

    use HasFactory, 
        Notifiable, 
        GeneratesUniqueSlug;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'profile_picture_path',
        'banned_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'banned_at' => 'datetime'
    ];

    /**
     * Scope to search user by name or email.
     */

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('username', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%");
        });
    }


    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')->withTimestamps();
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function lessonProgress()
    {
        return $this->hasMany(UserLessonProgress::class);
    }


    /**
     * Get the route key for the model.
     */

    public function getRouteKeyName(): string
    {
        return 'username';
    }

    /**
     * Get the full URL for the user's profile picture.
     */

    protected function profilePictureUrl(): Attribute
    {
        return Attribute::make(

            get: function () {

                if (empty($this->profile_picture_path)) {
                    return asset('images/aurora/default-avatar.png');
                }

                if (Str::startsWith($this->profile_picture_path, ['http://', 'https://'])) {
                    return $this->profile_picture_path;
                }

                if (Str::startsWith($this->profile_picture_path, 'users/pictures/')) {
                    return asset('storage/' . $this->profile_picture_path);
                }

                return asset($this->profile_picture_path);

            }

        );
    }

    /**
     * Generate a unique username based on the email address.
     */

    public static function generateUniqueUsername(string $email): string
    {
        $baseUsername = strtolower(Str::before($email, '@'));
        $baseUsername = preg_replace('/[^a-z0-9._-]/', '', $baseUsername);

        if (in_array($baseUsername, config('restrictions.reserved.usernames'), true)) {
            $baseUsername .= '_user' . rand(1000, 9999);
        }

        return static::generateUniqueSlug($baseUsername, 'username', '');
    }

    /**
     * Check if user is admin.
     */

    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    /**
     * Check if user is super admin.
     */

    public function isSuperAdmin(): bool
    {
        return $this->email === config('app.super_admin_email');
    }

    /**
     * Check if the user is currently banned.
     */

    public function isBanned(): bool
    {
        return !is_null($this->banned_at);
    }

    /**
     * Check if user is enrolled in a specific course.
     */

    public function isEnrolledIn(Course $course): bool
    {
        return $this->enrollments()->where('course_id', $course->id)->exists();
    }

    /**
     * Check if the user is allowed to enroll in a new course.
     */

    public function canEnroll(): bool
    {
        $enrollmentLimit = $this->getEnrollmentLimit();

        if ($enrollmentLimit === -1) {
            return true;
        }

        $currentEnrollments = $this->enrollments()->count();

        return $currentEnrollments < $enrollmentLimit;
    }

    /**
     * Get enrollment limit based on user role.
     */

    protected function getEnrollmentLimit(): int
    {
        return match ($this->role) {
            'Admin' => -1,
            default => -1
        };
    }

}