<header class="sidebar-header p-3">

    <div class="display-flex justify-between align-center mb-2">

        <h2 class="h5 font-semibold mb-0">
            {{ $course->title }}
        </h2>

    </div>

    <a class="aurora-link muted-link medium-link" 
       href="{{ localizedRoute('user.dashboard', ['user' => auth()->user()->username]) }}"
       aria-label="{{ trans('pages.courses.partials.sidebar.back-to-dashboard') }}">
        <span class="bi bi-layout-wtf me-1" 
              aria-hidden="true"> </span> 
        {{ trans('navigation.dashboard') }}
    </a>

</header>

@php
    $enrollment = auth()->user()->enrollments()->where('course_id', $course->id)->first();
    
    if ($enrollment) {
        $progress = $enrollment->progress_percentage;
        $progressColor = $progress >= 100 ? '#79B791' : '#8C96C8';
    }
@endphp

@if($enrollment)

    <section class="background-surface-3 border-low p-3" 
             aria-label="{{ trans('pages.courses.partials.sidebar.progress-section') }}">

        <div class="display-flex justify-between align-center progress-text-color mb-2" 
             style="--progress-text-color: {{ $progressColor }};">

            <small>
                {{ trans('pages.courses.partials.sidebar.progress') }}
            </small>

            <small aria-label="{{ trans('pages.courses.partials.sidebar.progress-percentage', ['percentage' => round($progress)]) }}">
                {{ round($progress) }}%
            </small>

        </div>

        <div class="aurora-progress progress-small" 
             role="progressbar" 
             aria-valuenow="{{ round($progress) }}" 
             aria-valuemin="0" 
             aria-valuemax="100"
             aria-label="{{ trans('pages.courses.partials.sidebar.course-progress', ['course' => $course->title, 'percentage' => round($progress)]) }}">

            <div class="progress-bar" 
                 style="--progress-width: {{ $progress }}%; --progress-background-color: {{ $progressColor }};">
            </div>

        </div>

    </section>

@endif

<nav class="sidebar-lessons-list" 
     aria-label="{{ trans('pages.courses.partials.sidebar.lessons-list') }}">

    <h3 class="visually-hidden">
        {{ trans('pages.courses.partials.sidebar.course-lessons') }}
    </h3>

    <ul class="list-unstyled mb-0">

        @foreach($courseLessons as $courseLesson)

            @php
                $isLessonCompleted = in_array($courseLesson->id, $completedLessonsIds);
                $isCurrentLesson = $lesson->id === $courseLesson->id;
            @endphp

            <li>
                <a class="{{ $isCurrentLesson ? 'active-lesson' : '' }} lesson-item" 
                   href="{{ localizedRoute('course.lessons', ['course' => $course, 'lesson' => $courseLesson]) }}"
                   @if($isCurrentLesson) aria-current="page" @endif
                   aria-label="{{ trans('pages.courses.partials.sidebar.lesson-link', [
                       'lesson' => $courseLesson->title,
                       'status' => $isLessonCompleted ? trans('pages.courses.partials.sidebar.completed') : trans('pages.courses.partials.sidebar.not-completed'),
                       'type' => $courseLesson->type === 'video' ? trans('pages.courses.partials.sidebar.video') : trans('pages.courses.partials.sidebar.text')
                   ]) }}">

                    <div class="class-status-icon">

                        @if($isLessonCompleted)
                            <span class="bi bi-check-circle-fill aurora-text-success"
                                  title="{{ trans('pages.courses.partials.sidebar.completed') }}" 
                                  aria-hidden="true"> </span>
                        @elseif($isCurrentLesson)
                            <span class="bi bi-play-circle-fill aurora-text-primary"
                                  title="{{ trans('pages.courses.partials.sidebar.current') }}" 
                                  aria-hidden="true"> </span>
                        @else
                            <span class="bi bi-circle aurora-text-muted"
                                  title="{{ trans('pages.courses.partials.sidebar.not-started') }}" 
                                  aria-hidden="true"> </span>
                        @endif

                    </div>

                    <div class="flex-grow-1">

                        <p class="font-size-2 mb-1">
                            {{ $courseLesson->title }}
                        </p>

                        <small class="aurora-text-muted">
                            {{ $courseLesson->type === 'video' 
                                ? trans('pages.courses.partials.sidebar.video') 
                                : trans('pages.courses.partials.sidebar.text') 
                            }}
                        </small>

                    </div>

                </a>
            </li>

        @endforeach

    </ul>

</nav>

@push('scripts')

    <script>

        window.addEventListener('load', function() {

            const activeLesson = document.querySelector('.lesson-item.active-lesson');

            if (activeLesson) {

                // Scroll the active lesson into view smoothly.

                activeLesson.scrollIntoView({
                    behavior: 'instant',
                    block: 'center',
                });

            }

        });

    </script>

@endpush