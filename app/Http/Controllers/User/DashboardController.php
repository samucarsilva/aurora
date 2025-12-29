<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{

    /**
     * Display the user's dashboard.
     */

    public function index(User $user): View
    {
        if (Auth::id() !== $user->id) {
            abort(403, trans('messages.unauthorized-access'));
        }

        $enrollments = $user->enrollments()
            ->with([
                'course' => fn($query) => $query->withCount('lessons'),
                'course.lessons' => fn($query) => $query->orderBy('order')
            ])
            ->addSelect([

                // Counts the total number of classes in the course.

                'course_lessons_count' => Lesson::selectRaw('COUNT(*)')
                    ->whereColumn('course_id', 'enrollments.course_id'),
                
                // Counts the number of lessons completed by the user in this course.

                'completed_lessons_count' => DB::table('user_lesson_progress')
                    ->selectRaw('COUNT(*)')
                    ->whereIn('lesson_id', function ($query) {
                        $query->select('id')
                            ->from('lessons')
                            ->whereColumn('course_id', 'enrollments.course_id');
                    })
                    ->where('user_id', $user->id)
                    ->where('completed', true)
            ])
            ->orderByRaw('
                CASE 
                    WHEN course_lessons_count > 0 AND completed_lessons_count >= course_lessons_count THEN 1
                    WHEN course_lessons_count > 0 THEN 2
                    ELSE 3
                END
            ')
            ->latest('updated_at')
            ->paginate(6);

        return view('user.dashboard', compact('user', 'enrollments'));
    }

}