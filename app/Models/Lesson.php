<?php

namespace App\Models;

use App\Traits\GeneratesUniqueSlug;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Lesson extends Model
{

    use HasFactory, 
        GeneratesUniqueSlug;

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'course_id',
        'title',
        'slug',
        'thumbnail_path',
        'content',
        'type',
        'video_source',
        'order'
    ];

    /**
     * The booted method of the model.
     */

    protected static function booted(): void
    {
        static::creating(function (Lesson $lesson) {
            $lesson->slug = static::generateUniqueSlug($lesson->title, $lesson->course_id);
        });

        static::updating(function (Lesson $lesson) {
            if ($lesson->isDirty('title')) {
                $lesson->slug = static::generateUniqueSlug($lesson->title, $lesson->course_id, $lesson->id);
            }
        });
    }

    /**
     * Scope to order lessons by their order field.
     */

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }


    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function userProgress(): HasMany
    {
        return $this->hasMany(UserLessonProgress::class, 'lesson_id');
    }


    /**
     * Get the route key for the model.
     */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the full URL for the lesson thumbnail.
     */

    protected function thumbnailUrl(): Attribute
    {
        return Attribute::make(

            get: function () {

                if (empty($this->thumbnail_path)) {
                    return asset('images/aurora/video-thumbnail.png');
                }

                if (Str::startsWith($this->thumbnail_path, ['http://', 'https://'])) {
                    return $this->thumbnail_path;
                }

                if (Str::startsWith($this->thumbnail_path, 'lessons/thumbnails/')) {
                    return asset('storage/' . $this->thumbnail_path);
                }

                return asset($this->thumbnail_path);
            }

        );
    }

    /**
     * Get the video URL.
     */

    protected function videoUrl(): Attribute
    {
         return Attribute::make(
            get: function () {
                if ($this->type !== 'video') return null;
                if ($this->video_source === 'upload') return route('course.lessons.stream', [$this->course, $this]);
                return $this->parseExternalUrl($this->content);
            }
        );
    }

    /**
     * Get the formatted URL for external video sources.
     */

    protected function externalVideoUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->video_source === 'url') ? $this->parseExternalUrl($this->content) : null
        );
    }

    /**
     * Parse and format standard external video URLs into embeddable links.
     */

    protected function parseExternalUrl(string $url): ?string
    {
        if (preg_match('/(youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&?\/#]+)/', $url, $matches)) {
            $videoId = $matches[2];
            return "https://www.youtube.com/embed/{$videoId}?rel=0&modestbranding=1";
        }

        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            $videoId = $matches[1];
            return "https://player.vimeo.com/video/{$videoId}";
        }

        return $url;
    }

    /**
     * Generate a unique slug scoped to the course.
     */

    private static function generateUniqueSlug(string $title, int $courseId, ?int $exceptId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::slugExists($courseId, $slug, $exceptId)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Check if slug exists for a given course.
     */

    private static function slugExists(int $courseId, string $slug, ?int $exceptId): bool
    {
        $query = static::where('course_id', $courseId)
            ->where('slug', $slug);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->exists();
    }

    /**
     * Get the next lesson in the sequence.
     */

    public function nextLesson(): ?Lesson 
    { 
        return $this->course->lessons()
            ->where('order', '>', $this->order)
            ->ordered()
            ->first(); 
    }

    /**
     * Get the previous lesson in the sequence.
     */

    public function previousLesson(): ?Lesson 
    { 
        return $this->course->lessons()
            ->where('order', '<', $this->order)
            ->orderBy('order', 'desc')
            ->first(); 
    }

    /**
     * Check if this lesson is marked as completed by a specific user.
     */

    public function isCompletedBy(User $user): bool
    {
        return $this->userProgress()
            ->where('user_id', $user->id)
            ->where('completed', true)
            ->exists();
    }

}