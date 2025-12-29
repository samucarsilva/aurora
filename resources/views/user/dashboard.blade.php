@extends('layouts.app')

@section('title', trans('pages.dashboard.title'))

@section('content')

    @php
        $user = auth()->user();
    @endphp

    <div class="container-fluid py-3">

        <div class="row justify-center">

            <div class="col-12">

                <section>

                    <div class="aurora-card card-rounded background-surface-2 mb-4 p-2">

                        <div class="display-flex flex-column align-center py-5">

                            <div>
                                <img class="profile-picture mb-3" 
                                     src="{{ $user->profile_picture_url }}"
                                     alt="{{ trans('pages.dashboard.profile-picture-alt', ['name' => $user->name]) }}"
                                     loading="lazy">
                            </div>

                            <div>
                                <h2>
                                    {{ $user->name }}

                                    <a class="aurora-link light-link" 
                                       href="{{ localizedRoute('profile.edit') }}"
                                       title="{{ trans('pages.dashboard.edit-profile-title') }}">

                                        <span class="bi bi-pencil-square ms-1" 
                                              aria-hidden="true"> </span>

                                    </a>

                                </h2>
                            </div>

                        </div>

                        @can('access-admin-panel')

                            <div class="mt-5">

                                <div class="position-absolute bottom-0 end-0">

                                    <a class="aurora-button warning-button m-3 font-semibold"
                                       href="{{ localizedRoute('admin.dashboard') }}"
                                       title="{{ trans('pages.dashboard.admin-panel-title') }}">

                                        {{ trans('navigation.admin') }}

                                        <span class="bi bi-shield-lock-fill ms-1" 
                                              aria-hidden="true"> </span>

                                    </a>

                                </div>

                            </div>

                        @endcan

                    </div>

                </section>

                <section>

                    <div class="aurora-card card-rounded background-surface-2">

                        <div class="card-body">

                            <h1 class="h5 mb-3">
                                {{ trans('pages.dashboard.my-courses-title') }}
                            </h1>

                            @if ($enrollments->isEmpty())

                                <div class="aurora-alert aurora-text-muted text-center" 
                                     role="status">

                                    <p class="mb-3">
                                        {{ trans('pages.dashboard.no-enrollments') }}
                                    </p>

                                    <a class="aurora-button outline-button primary-button"
                                       href="{{ localizedRoute('courses.index') }}">
                                        {{ trans('buttons.explore-courses') }}
                                    </a>

                                </div>

                            @else

                                <ul class="list-unstyled">

                                    @foreach ($enrollments as $enrollment)

                                        @php
                                            $progress = $enrollment->progress_percentage;
                                            $progressColor = $progress >= 100 ? '#79B791' : '#A1ACE6';
                                            $isCompleted = !is_null($enrollment->completed_at);
                                        @endphp

                                        <li class="border-low mb-3 p-3">

                                            <div class="display-flex justify-between align-center">

                                                <h2 class="h6 mb-0">
                                                    <a class="aurora-link"
                                                       href="{{ localizedRoute('courses.show', $enrollment->course) }}">
                                                        {{ $enrollment->course->title }}
                                                    </a>
                                                </h2>

                                                <div class="progress-text-color font-size-2"
                                                     style="--progress-text-color: {{ $progressColor }};">

                                                    @if ($isCompleted)
                                                        <small>
                                                            {{ trans('pages.dashboard.completed-on') }}:
                                                            <time datetime="{{ $enrollment->completed_at->format('Y-m-d') }}">
                                                                {{ formatDate($enrollment->completed_at) }}
                                                            </time>
                                                        </small>
                                                    @else
                                                        <small>
                                                            {{ trans('pages.dashboard.progress-percentage', ['percentage' => round($progress)]) }}
                                                        </small>
                                                    @endif

                                                </div>

                                            </div>

                                            <div class="aurora-progress" 
                                                 role="progressbar" 
                                                 aria-valuenow="{{ round($progress) }}"
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100" 
                                                 aria-label="{{ trans('pages.dashboard.progress-label', [
                                                                'course' => $enrollment->course->title,
                                                                'percentage' => round($progress)]) }}">

                                                <div class="progress-bar"
                                                     style="--progress-width: {{ $progress }}%; --progress-background-color: {{ $progressColor }};">
                                                </div>

                                            </div>

                                            <div class="display-flex flex-wrap justify-end gap-2">

                                                @php
                                                    $firstLesson = $enrollment->course->lessons->sortBy('order')->first();
                                                @endphp

                                                @if ($firstLesson)
                                                    <a class="aurora-button success-button outline-button small-button" 
                                                       href="{{ localizedRoute('course.lessons', [
                                                                    'course' => $enrollment->course, 
                                                                    'lesson' => $firstLesson]) }}"
                                                       aria-label="{{ trans('pages.dashboard.continue-course', [
                                                                    'course' => $enrollment->course->title]) }}">
                                                        {{ trans('buttons.keep-learning') }}
                                                    </a>
                                                @else
                                                    <small class="aurora-text-muted font-size-1">
                                                        {{ trans('pages.dashboard.no-lessons-available') }}
                                                    </small>
                                                @endif

                                                @if($isCompleted)
                                                    <a class="aurora-button success-button small-button"
                                                       href="{{ localizedRoute('certificate.download', $enrollment->course) }}"
                                                       aria-label="{{ trans('pages.dashboard.download-certificate', [
                                                                        'course' => $enrollment->course->title]) }}">
                                                        {{ trans('buttons.certificate') }}
                                                        <span class="bi bi-download ms-1" 
                                                              aria-hidden="true"> </span>
                                                    </a>
                                                @endif

                                            </div>

                                        </li>

                                    @endforeach

                                </ul>

                                @if($enrollments->hasPages())
                                    <div class="pagination-section">
                                        <nav aria-label="{{ trans('pagination.label') }}">
                                            <small>
                                                {{ $enrollments->links() }}
                                            <small>
                                        </nav>
                                    </div>
                                @endif

                            @endif

                        </div>

                    </div>

                </section>

            </div>

        </div>

    </div>

@endsection