@extends('layouts.app')

@section('title', trans('pages.home.title'))

@section('content')

    <section>

        <div class="display-flex flex-wrap flex-column background-surface-2">

            <div class="container-fluid py-5">

                <div class="display-flex justify-center mb-3 p-2">
        
                    <h1 class="display-6 font-semibold">
                        {{ trans('pages.home.user.greeting', 
                                ['name' => $user->name]) }}
                    </h1>

                </div>

                <div class="container my-4">

                    @if(isset($continueWatching))

                        <p class="aurora-text-muted lead">
                            {{ trans('pages.home.user.continue-watching-prompt') }}
                        </p>

                        @php
                            $progress = $continueWatching->enrollment->progress_percentage;
                            $progressColor = $progress >= 100 ? '#79B791' : '#757DA7';
                        @endphp

                        <div class="aurora-card {{ $progress >= 100 ? 'success-card' : 'primary-card' }} shadow my-3">

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <img class="card-image h-100" 
                                         src="{{ $continueWatching->course->thumbnail_url }}" 
                                         alt="{{ $continueWatching->course->title }}" 
                                         width="480" 
                                         height="240" 
                                         loading="lazy">
                                </div>

                                <div class="col-md-8">

                                    <div class="card-body display-flex flex-column gap-3">

                                        <h3 class="h6 card-subtitle {{ $progress >= 100 ? '' : 'aurora-text-primary' }} mb-2">
                                            {{ trans('pages.home.user.continue-watching-title', 
                                                    ['course' => $continueWatching->course->title]) }}
                                        </h3>

                                        <h4 class="card-title h4">
                                            {{ $continueWatching->lesson->title }}
                                        </h4>

                                        <p class="card-text aurora-text-muted flex-grow-1">
                                            {{ trans('pages.home.user.continue-watching-description') }}
                                        </p>

                                        <div class="aurora-progress" 
                                             role="progressbar" 
                                             aria-valuenow="{{ $progress }}"
                                             aria-valuemin="0" 
                                             aria-valuemax="100">

                                            <div class="progress-bar"
                                                 style="--progress-width: {{ $progress }}%; --progress-background-color: {{ $progressColor }};">
                                            </div>

                                        </div>

                                        <div class="display-flex justify-end mt-5">

                                            <a class="aurora-button {{ $progress >= 100 ? 'outline-button success-button' : 'primary-button' }}" 
                                               href="{{ localizedRoute('course.lessons', [
                                                                                'course' => $continueWatching->course, 
                                                                                'lesson' => $continueWatching->lesson]) }}">
                                                {{ trans('buttons.continue') }}
                                                <span class="bi bi-chevron-right" 
                                                      aria-hidden="true"> </span>
                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @else
                        <div class="display-flex justify-center">

                            <p class="aurora-text-muted">
                                {{ trans('pages.home.user.not-enrolled') }}
                            </p>

                        </div>
                    @endif

                </div>

            </div>

        </div>

    </section>

    <section>

        <div class="display-flex flex-column flex-wrap border-high">

            <div class="container-fluid py-5">

                <h3 class="h3 font-semibold pb-2 mb-4">
                    {{ trans('pages.home.user.my-courses-title') }}
                </h3>

                <div>

                    @if($enrollments->isEmpty())

                        <div class="aurora-card card-rounded container background-surface-1 align-center p-5">

                            <p class="aurora-text-muted">
                                {{ trans('pages.home.user.not-enrolled-any') }}
                            </p>

                            <a class="aurora-button outline-button primary-button mt-4" 
                               href="#discover-courses">
                                {{ trans('buttons.explore-courses') }}
                            </a>

                        </div>

                    @else

                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 pt-3">

                            @foreach($enrollments as $enrollment)

                                @php
                                    $progress = $enrollment->progress_percentage;
                                    $progressColor = $progress >= 100 ? '#79B791' : '#8C96C8';
                                    $course = $enrollment->course;
                                    $lessonsCount = $course->lessons_count;
                                    $firstLesson = $course->lessons->first();
                                @endphp

                                <div class="col m-0 my-3">

                                    <a href="{{ $firstLesson ? localizedRoute('course.lessons', ['course' => $course, 'lesson' => $firstLesson]) 
                                                            : localizedRoute('user.dashboard', ['user' => auth()->user()->username]) }}">

                                        <article class="aurora-card custom-card animated-card {{ $progress >= 100 ? 'success-card' : 'background-surface-1' }}">

                                            <div class="display-flex align-center height-full">
                                                <img class="card-image" 
                                                     src="{{ $course->thumbnail_url }}"
                                                     alt="{{ $course->title }}" 
                                                     width="480" 
                                                     height="240" 
                                                     loading="lazy">
                                            </div>

                                            <div class="card-body display-flex flex-column gap-1 mt-auto p-3">

                                                <h4 class="card-title font-size-3 font-semibold flex-grow-1">
                                                    {{ $course->title }}
                                                </h4>

                                                @if(isset($firstLesson))

                                                <small class="aurora-text-muted my-1">
                                                    {{ trans('pages.home.user.progress-label') }}
                                                </small>

                                                <div class="aurora-progress" 
                                                     style="height: 10px;" 
                                                     role="progressbar"
                                                     aria-valuenow="{{ $progress }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">

                                                    <div class="progress-bar"
                                                         style="--progress-width: {{ $progress }}%; --progress-background-color: {{ $progressColor }};">
                                                    </div>

                                                </div>

                                                @else
                                                    <small class="aurora-text-muted">
                                                        {{ trans('pages.home.user.no-lessons-available') }}
                                                    </small>
                                                @endif

                                            </div>

                                            <div class="card-footer display-flex justify-end p-3">

                                                <span class="bi bi-chevron-right font-size-4" 
                                                      aria-hidden="true"> </span>

                                            </div>

                                        </article>

                                    </a>

                                </div>

                            @endforeach

                        </div>

                        @if($enrollments->hasPages())
                            <div class="pagination-section">
                                <nav aria-label="{{ trans('pagination.label') }}">
                                    <small>
                                        {{ $enrollments->links() }}
                                    </small>
                                </nav>
                            </div>
                        @endif

                    @endif

                </div>

            </div>

        </div>

    </section>

    <section id="discover-courses">

        <div class="display-flex flex-wrap flex-column background-surface-2 border-high">

            <div class="container-fluid py-5">

                <h3 class="h3 font-semibold text-center pb-2 mb-4">
                    {{ trans('pages.home.user.discover-title') }}
                </h3>

                <div class="container">

                    @if($totalPublishedCourses === 0)

                        <div class="p-5">

                            <p class="aurora-text-muted text-center">
                                {{ trans('pages.home.user.no-published-courses') }}
                            </p>

                        </div>

                    @elseif($recommendedCourses->isEmpty())

                        <div class="p-5">

                            <p class="aurora-text-muted text-center">
                                {{ trans('pages.home.user.all-enrolled') }}
                            </p>

                        </div>

                    @else

                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mt-4">

                            @foreach($recommendedCourses as $course)

                                <div class="col m-0 my-2">
                                    @include('courses.partials.card', ['course' => $course])
                                </div>

                            @endforeach

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>

@endsection