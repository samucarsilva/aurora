<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLessonRequest;
use App\Http\Requests\Admin\UpdateLessonRequest;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Traits\UploadImages;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LessonController extends Controller
{

    use UploadImages;

    /**
     * Show form to create new lesson.
     */

    public function create(Course $course): View
    {
        return view('admin.lessons.create', compact('course'));
    }

    /**
     * Store new lesson.
     */

    public function store(StoreLessonRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail_path')) {

            $data['thumbnail_path'] = $this->uploadImage(
                file: $request->file('thumbnail_path'),
                directory: 'lessons/thumbnails',
                width: 400,
                height: 300
            );
        }

        $lessonData = [
            'title' => $data['title'],
            'content' => '',
            'type' => $data['type'],
            'order' => ($course->lessons()->max('order') ?? 0) + 1,
            'video_source' => null,
            'thumbnail_path' => $data['thumbnail_path'] ?? null, 
        ];

        if ($data['type'] === 'video') {

            $lessonData['video_source'] = $data['video_source'];

            if ($data['video_source'] === 'upload' && $request->hasFile('content_upload')) {
                $lessonData['content'] = $request->file('content_upload')
                    ->store('lessons/videos', 'public');
            } elseif ($data['video_source'] === 'url') {
                $lessonData['content'] = $data['content_url'];
            }

        } else {
            $lessonData['content'] = $data['content_text'];
        }

        $course->lessons()->create($lessonData);

        $course->enrollments()
            ->whereNotNull('completed_at')
            ->update(['completed_at' => null]);

        Certificate::where('course_id', $course->id)->delete();

        return redirect(localizedRoute('admin.courses.show', $course))
            ->with('success', trans('messages.lesson-created'));
    }

    /**
     * Show form to edit lesson.
     */

    public function edit(Course $course, Lesson $lesson): View
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        return view('admin.lessons.edit', compact('lesson', 'course'));
    }

    /**
     * Update lesson.
     */

    public function update(UpdateLessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail_path')) {

            $data['thumbnail_path'] = $this->uploadImage(
                file: $request->file('thumbnail_path'),
                directory: 'lessons/thumbnails',
                width: 400,
                height: 300,
                oldPath: $lesson->thumbnail_path
            );
        }
        
        // Delete the old file if the type or source changes.

        $shouldDeleteOldVideo = false;

        if ($lesson->type === 'video' && $lesson->video_source === 'upload') {

            $isChangingToText = $data['type'] === 'text';
            $isChangingToUrl = $data['type'] === 'video' && $data['video_source'] === 'url';
            $isUploadingNewVideo = $request->hasFile('content_upload');
            
            if ($isChangingToText || $isChangingToUrl || $isUploadingNewVideo) {
                $shouldDeleteOldVideo = true;
            }
        }

        $lessonData = [
            'title' => $data['title'],
            'type' => $data['type'],
            'video_source' => null,
            'content' => '',
        ];

        if (isset($data['thumbnail_path'])) {
            $lessonData['thumbnail_path'] = $data['thumbnail_path'];
        }

        if ($data['type'] === 'video') {

            $lessonData['video_source'] = $data['video_source'];

        if ($data['video_source'] === 'upload' && $request->hasFile('content_upload')) {
            if ($shouldDeleteOldVideo && $lesson->content) {
                Storage::disk('public')->delete($lesson->content);
            }
            $lessonData['content'] = $request->file('content_upload')
                ->store('lessons/videos', 'public');
        } else if ($data['video_source'] === 'url') {
                $lessonData['content'] = $data['content_url'];
            } else {
                unset($lessonData['content']);
            }

        } else {
            $lessonData['content'] = $data['content_text'];
        }

        $lesson->update($lessonData);

        return redirect(localizedRoute('admin.courses.show', $lesson->course))
            ->with('success', trans('messages.lesson-updated'));
    }

    /**
     * Delete lesson.
     */

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        if ($lesson->thumbnail_path) {
            Storage::disk('public')->delete($lesson->thumbnail_path);
        }

        if ($lesson->video_source === 'upload' && $lesson->content) {
            Storage::disk('public')->delete($lesson->content);
        }

        $course = $lesson->course;

        $lesson->delete();

        return redirect(localizedRoute('admin.courses.show', $course))
            ->with('success', trans('messages.lesson-deleted'));
    }

    /**
     * Reorder lessons via AJAX.
     */

    public function reorder(Request $request, Course $course): JsonResponse
    {
        $request->validate([
            'lesson_ids' => ['required', 'array'],
            'lesson_ids.*' => ['integer', 'exists:lessons,id']
        ]);

        foreach ($request->input('lesson_ids') as $index => $lessonId) {
            Lesson::where('id', $lessonId)
                ->where('course_id', $course->id)
                ->update(['order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

}