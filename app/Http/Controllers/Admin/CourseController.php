<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCourseRequest;
use App\Http\Requests\Admin\UpdateCourseRequest;
use App\Models\Course;
use App\Traits\UploadImages;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{

    use UploadImages;

    /**
     * Display list of courses with search.
     */

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $courses = Course::query()
            ->withCount('lessons')
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', compact('courses', 'search'));
    }

    /**
     * Show form to create new course.
     */

    public function create(): View
    {
        return view('admin.courses.create');
    }

    /**
     * Store a newly created course.
     */

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = Course::generateUniqueSlugFromTitle($request->title);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('thumbnail_path')) {

            $data['thumbnail_path'] = $this->uploadImage(
                file: $request->file('thumbnail_path'),
                directory: 'courses/thumbnails',
                width: 400,
                height: 300
            );
        }

        Course::create($data);

        return redirect(localizedRoute('admin.courses.index'))
            ->with('success', trans('messages.course-created'));

    }

    /**
     * Display course details with lessons.
     */

    public function show(Course $course): View
    {
        $lessons = $course->lessons()->orderBy('order')->get();

        return view('admin.courses.show', compact('course', 'lessons'));
    }

    /**
     * Show form to edit course.
     */

    public function edit(Course $course): View
    {
        $course->loadCount('users');
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Update the specified course.
     */

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail_path')) {

            $data['thumbnail_path'] = $this->uploadImage(
                file: $request->file('thumbnail_path'),
                directory: 'courses/thumbnails',
                width: 400,
                height: 300,
                oldPath: $course->thumbnail_path
            );
        }

        $data['is_published'] = $request->boolean('is_published');

        $course->update($data);

        return redirect(localizedRoute('admin.courses.index'))
                ->with('success', trans('messages.course-updated'));

    }

    /**
     * Remove the specified course.
     */

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->thumbnail_path) {
            Storage::disk('public')->delete($course->thumbnail_path);
        }

        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', trans('messages.course-deleted'));
    }

}