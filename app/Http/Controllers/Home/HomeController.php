<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use App\Models\UserLessonProgress;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{

    /**
     * Display home page.
     */

    public function index(Request $request): View
    {
        if (! Auth::check()) {
            return $this->guestHome();
        }

        return $this->authenticatedHome($request->user());
    }

    /**
     * Home page for authenticated users.
     */

    private function authenticatedHome(User $user): View
    {
        // Get user enrollments.

        $enrollments = $user->enrollments()
            ->withProgressPercentage()
            ->with([
                'course' => fn($q) => $q->withCount('lessons'),
                'course.lessons' => fn($q) => $q->orderBy('order')
            ])
            ->addSelect([
                'course_lessons_count' => Lesson::selectRaw('COUNT(*)')
                    ->whereColumn('course_id', 'enrollments.course_id')
            ])
            ->orderByDesc('course_lessons_count')
            ->latest('updated_at')
            ->paginate(6);

        $continueWatching = $this->getNextLessonToWatch($user);

        $recommendedCourses = Course::published()
            ->withLessons()
            ->withCount('lessons')
            ->whereDoesntHave('users', fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->take(6)
            ->get();

        $totalPublishedCourses = Course::published()->count();

        return view('home.user', compact(
            'user',
            'enrollments',
            'recommendedCourses',
            'continueWatching',
            'totalPublishedCourses'
        ));

    }

    /**
     * Home page for guest users.
     */

    private function guestHome(): View
    {
        $popularCourses = Course::published()
            ->withLessons()
            ->withCount('lessons')
            ->popular()
            ->latest()
            ->take(6)
            ->get();

        return view('home.guest', compact('popularCourses'));
    }

    /**
     * Get the next lesson to watch for the user.
     */

    private function getNextLessonToWatch($user): ?object
    {
        // Get the most recent lesson progress.

        $lastProgress = UserLessonProgress::where('user_id', $user->id)
            ->where('updated_at', '>=', now()->subDays(30))
            ->with(['lesson.course'])
            ->latest('updated_at')
            ->first();

        if (!$lastProgress) {
            return null;
        }

        $course = $lastProgress->lesson->course;

        // Check if user is still enrolled in this course.

        $enrollment = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return null;
        }

        $lessons = $course->lessons()->orderBy('order')->get();

        $completedLessonIds = UserLessonProgress::where('user_id', $user->id)
            ->whereHas('lesson', fn($q) => $q->where('course_id', $course->id))
            ->where('completed', true)
            ->pluck('lesson_id')
            ->toArray();

        // Find the first incomplete lesson.

        $nextLesson = $lessons->first(function ($lesson) use ($completedLessonIds) {
            return !in_array($lesson->id, $completedLessonIds);
        });

        if (!$nextLesson) {
            $nextLesson = $lessons->last();
        }

        // If course has no lessons at all.

        if (!$nextLesson) {
            return null;
        }

        return (object) [
            'lesson' => $nextLesson,
            'enrollment' => $enrollment,
            'course' => $course,
        ];

    }

}