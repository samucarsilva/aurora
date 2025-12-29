<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Lesson;
use App\Models\User;

class LessonCompletionService
{

    /**
     * Toggle lesson completion status for a user.
     */

    public function toggleCompletion(User $user, Lesson $lesson): array
    {
        $progress = $user->lessonProgress()->where('lesson_id', $lesson->id)->first();

        // Toggle or create progress

        if ($progress) {

            $newStatus = !$progress->completed;
            $user->lessonProgress()
                ->where('lesson_id', $lesson->id)
                ->update(['completed' => $newStatus]);


        } else {

            $user->lessonProgress()->create([
                'lesson_id' => $lesson->id,
                'completed' => true,
            ]);

            $newStatus = true;

        }

        // Handle based on new status.

        if ($newStatus) {
            return $this->handleCompletion($user, $lesson);
        } else {
            return $this->handleUncompletion($user, $lesson);
        }

    }

    /**
     * Handle lesson marked as completed.
     */

    private function handleCompletion(User $user, Lesson $lesson): array
    {
        $nextLesson = $lesson->nextLesson();

        // If there's a next lesson, go to it.

        if ($nextLesson) {

            return [
                'redirectUrl' => localizedRoute('course.lessons', [
                    'course' => $lesson->course,
                    'lesson' => $nextLesson
                ]),
                'status' => 'success',
                'message' => 'messages.lesson-completed-next'
            ];

        }

        // Last lesson - check if course is complete.

        if ($this->isCourseComplete($user, $lesson->course)) {

            $this->completeCourse($user, $lesson->course);

            return [
                'redirectUrl' => localizedRoute('user.dashboard', ['user' => $user->username]),
                'status' => 'success',
                'message' => 'messages.course-completed-certificate'
            ];

        }

        // Last lesson but course not complete.

        return [
            'redirectUrl' => localizedRoute('user.dashboard', ['user' => $user->username]),
            'status' => 'info',
            'message' => 'messages.last-lesson-incomplete-course'
        ];

    }

    /**
     * Handle lesson unmarked as completed.
     */

    private function handleUncompletion(User $user, Lesson $lesson): array
    {
        // Remove course completion.

        $user->enrollments()
            ->where('course_id', $lesson->course->id)
            ->update(['completed_at' => null]);

        // Delete certificate.

        Certificate::where('user_id', $user->id)
            ->where('course_id', $lesson->course->id)
            ->delete();

        return [
            'redirectUrl' => url()->previous(),
            'status' => 'success',
            'message' => 'messages.lesson-uncompleted'
        ];

    }

    /**
     * Check if user completed all lessons in course.
     */

    private function isCourseComplete(User $user, $course): bool
    {
        $totalLessons = $course->lessons()->count();
        $completedLessons = $user->lessonProgress()
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->where('completed', true)
            ->count();

        return $totalLessons > 0 && $completedLessons === $totalLessons;
    }

    /**
     * Mark course as complete and generate certificate.
     */

    private function completeCourse(User $user, $course): void
    {
        // Mark enrollment as complete.

        $user->enrollments()
            ->where('course_id', $course->id)
            ->whereNull('completed_at')
            ->update(['completed_at' => now()]);

        // Generate certificate.

        Certificate::firstOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => $course->id
            ],
            [
                'unique_code' => Certificate::generateUniqueCode($course, $user),
                'issued_at' => now(),
            ]
        );

    }

}