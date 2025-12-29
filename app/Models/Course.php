<?php

namespace App\Models;

use App\Traits\GeneratesUniqueSlug;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Course extends Model
{

    use HasFactory, 
        GeneratesUniqueSlug;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'title',
        'description',
        'slug',
        'thumbnail_path',
        'is_published'
    ];

    /**
     * The attributes that should be cast.
     */

    protected $casts = [
        'is_published' => 'boolean'
    ];

    /**
     * The booted method of the model.
     */

    protected static function booted(): void
    {
        static::creating(function (Course $course) {
            if (empty($course->slug)) {
                $course->slug = static::generateUniqueSlugFromTitle($course->title);
            }
        });
    }

    /**
     * Scope to only include published courses.
     */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to get only courses with available lessons.
     */

    public function scopeWithLessons(Builder $query): Builder
    {
        return $query->has('lessons');
    }

    /**
     * Scope to order courses by popularity (enrollment count).
     */

    public function scopePopular(Builder $query): Builder
    {
        return $query->withCount('users')->orderByDesc('users_count');
    }

    /**
     * Scope to search courses by title or slug.
     */

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('slug', 'LIKE', "%{$search}%");
        });
    }


    public function enrollments(): HasMany 
    { 
        return $this->hasMany(Enrollment::class); 
    }

    public function lessons(): HasMany 
    { 
        return $this->hasMany(Lesson::class)->orderBy('order'); 
    }

    public function users(): BelongsToMany 
    { 
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps(); 
    }


    /**
     * Get the route key for the model.
     */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the full URL for the course thumbnail.
     */

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(

            get: function () {

                if (empty($this->thumbnail_path)) {
                    return asset('images/aurora/default-course.png');
                }
                
                if (Str::startsWith($this->thumbnail_path, ['http://', 'https://'])) {
                    return $this->thumbnail_path;
                }

                if (Str::startsWith($this->thumbnail_path, 'courses/thumbnails/')) {
                    return asset('storage/' . $this->thumbnail_path);
                }

                return asset($this->thumbnail_path);   
            }

        );
    }

    /**
     * Get user-friendly publication status.
     */

    protected function publishedStatusText(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->is_published ? 'Yes' : 'No',
        );
    }

    /**
     * Generate a unique slug from title.
     */

    public static function generateUniqueSlugFromTitle(string $title): string
    {
        return static::generateUniqueSlug($title, 'slug');
    }

    /**
     * Check if a specific user is enrolled in this course.
     */

    public function isEnrolled(User $user): bool
    {
        return $this->users->contains($user->id);
    }

}