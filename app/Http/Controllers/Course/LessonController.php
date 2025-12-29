<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\LessonCompletionService;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LessonController extends Controller
{

    /**
     * Display the lesson player for a specific course lesson.
     */

    public function show(Course $course, Lesson $lesson): View
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (!Auth::user()->isEnrolledIn($course)) {
            abort(403, trans('messages.not-enrolled'));
        }

        $courseLessons = $course->lessons()->orderBy('order')->get();
        $currentIndex = $courseLessons->search(fn($item) => $item->id === $lesson->id);

        $previousLesson = $currentIndex > 0 ? $courseLessons->get($currentIndex - 1) : null;
        $nextLesson = $courseLessons->get($currentIndex + 1);

        // Defining the Video URL.

        $videoUrl = null;
        
        if ($lesson->type === 'video') {
            if ($lesson->video_source === 'url') {
                $videoUrl = $lesson->external_video_url; 
            } elseif ($lesson->video_source === 'upload') {
                $videoUrl = route('course.lessons.stream', [
                    'course' => $course, 
                    'lesson' => $lesson
                ]);
            }
        }

        $completedLessonsIds = $this->getCompletedLessonIds($courseLessons);

        return view('courses.player', [
            'course' => $course,
            'lesson' => $lesson,
            'nextLesson' => $nextLesson,
            'previousLesson' => $previousLesson,
            'videoUrl' => $videoUrl,
            'isCompleted' => in_array($lesson->id, $completedLessonsIds),
            'courseLessons' => $courseLessons,
            'completedLessonsIds' => $completedLessonsIds,
        ]);
    }

    /**
     * Toggle lesson completion status for authenticated user.
     */

    public function markAsCompleted(Lesson $lesson): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isEnrolledIn($lesson->course)) {
            abort(403);
        }

        $service = new LessonCompletionService();
        $result = $service->toggleCompletion($user, $lesson);

        return redirect($result['redirectUrl'])
            ->with($result['status'], trans($result['message']));
    }

    /**
     * Stream protected video file.
     */

    public function streamVideo(Course $course, Lesson $lesson)
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        if (!Auth::user()->isEnrolledIn($course)) {
            abort(403);
        }

        if ($lesson->video_source !== 'upload') {
            abort(404);
        }

        $path = $lesson->content;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, trans('messages.video-not-found'));
        }

        $fullPath = Storage::disk('public')->path($path);

        return response()->file($fullPath, [
            'Content-Type' => 'video/mp4',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    /**
     * Get completed lesson IDs for current user in given lessons.
     */

    private function getCompletedLessonIds($lessons): array
    {
        return Auth::user()
            ->lessonProgress()
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->where('completed', true)
            ->pluck('lesson_id')
            ->toArray();
    }

}