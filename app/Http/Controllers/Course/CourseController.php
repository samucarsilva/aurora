<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CourseController extends Controller
{

    /**
     * Display list of published courses.
     */

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $courses = Course::published()
            ->withCount(['lessons', 'users'])
            ->when($search, function ($query, $search) {
                $query->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            })
            ->orderByDesc('users_count')
            ->orderByRaw('lessons_count > 0 DESC')
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('courses.index', compact('courses', 'search'));
    }

    /**
     * Display course details.
     */

    public function show(Request $request, Course $course): View
    {
        $user = $request->user();

        if (!$course->is_published && 
                (!$user?->isAdmin())) {
            abort(404);
        }

        $userIsEnrolled = $user?->isEnrolledIn($course) ?? false;

        $course->load('lessons');

        return view('courses.show', [
            'course' => $course,
            'userIsEnrolled' => $userIsEnrolled
        ]);

    }

    /**
     * Enroll authenticated user in course.
     */

    public function enroll(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();

        if ($user->isEnrolledIn($course)) {
            return back()->with('info', trans('messages.already-enrolled'));
        }

        if (!$user->canEnroll()) {
            return back()->with('error', trans('messages.enrollment-limit-reached'));
        }

        $user->enrollments()->create(['course_id' => $course->id]);

        $firstLesson = $course->lessons()->orderBy('order')->first();

        if ($firstLesson) {
            return redirect(localizedRoute('course.lessons', [
                'course' => $course,
                'lesson' => $firstLesson
            ]))->with('success', trans('messages.enrollment-successful'));
        }

        return redirect(localizedRoute('user.dashboard', ['user' => $user->username]))
            ->with('success', trans('messages.enrollment-successful'));
    }

    /**
     * Unenroll authenticated user from course.
     */

    public function unenroll(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();

        // Using a transaction to ensure that everything or nothing is deleted.
    
        $deleted = DB::transaction(function () use ($user, $course) {
            
            $deletedCount = $user->enrollments()
                ->where('course_id', $course->id)
                ->delete();

            if ($deletedCount > 0) {
                $user->lessonProgress()
                    ->whereIn('lesson_id', $course->lessons->pluck('id'))
                    ->delete();

                Certificate::where('user_id', $user->id)
                    ->where('course_id', $course->id)
                    ->delete();
            }

            return $deletedCount;
        });

        if ($deleted === 0) {
            return back()->with('error', trans('messages.not-enrolled-in-course'));
        }

        return redirect(localizedRoute('courses.show', $course))
            ->with('success', trans('messages.unenrollment-successful'));
    }

}