@extends('layouts.app')

@section('title', trans('pages.courses.show.title'))

@section('content')

<div class="display-flex flex-wrap flex-column">

    <div class="container-fluid py-3">

        <div class="row">

            <div class="col-lg-8 pb-3">

                <article class="aurora-card custom-card">

                    <div class="card-header border-none">

                        <h1 class="display-6 font-semibold mb-3">
                            {{ $course->title }}
                        </h1>

                        <p class="aurora-text-muted mb-4">
                            @if(isset($course->description))
                                {{ $course->description }}
                            @else
                                {{ trans('pages.courses.show.no-description') }}
                            @endif
                        </p>

                    </div>

                    <div class="card-body">

                        <section>

                            <h2 class="h5 mb-3 py-3 border-low">
                                {{ trans('pages.courses.show.learning') }}
                            </h2>

                            @if($course->lessons->isEmpty())

                                <div class="aurora-alert alert-warning text-center" 
                                     role="status">
                                    <small>
                                        {{ trans('pages.courses.show.curriculum') }}
                                    </small>
                                </div>

                            @else
                                <div class="aurora-card card-rounded background-surface-4">

                                    <div class="card-body py-0">

                                        <ul class="list-unstyled mb-0">

                                            @foreach($course->lessons as $lesson)

                                                <li class="aurora-text-muted border-low py-3">

                                                    <small>
                                                        <span class="bi {{ $lesson->type == 'video' 
                                                                            ? 'bi-play-circle-fill' 
                                                                            : 'bi-file-text-fill' }} aurora-text-primary me-2"
                                                              aria-hidden="true">
                                                        </span>
                                                        {{ $lesson->title }}
                                                    </small>

                                                </li>

                                            @endforeach

                                        </ul>

                                    </div>

                                </div>
                            @endif

                        </section>

                    </div>

                </article>

            </div>

            <aside class="col-lg-4">

                <div class="aurora-card custom-card background-surface-1">

                    <div class="card-header border-none background-surface-1">
                        <img class="card-image" 
                             src="{{ $course->thumbnail_url }}" 
                             alt="{{ $course->title }}" 
                             width="480"
                             height="240" 
                             loading="lazy">
                    </div>

                    <div class="card-body p-3">

                        @if($userIsEnrolled)

                        @php
                            $firstLesson = $course->lessons()->orderBy('order')->first();
                        @endphp

                        @if ($firstLesson)

                        <div class="display-grid justify-center">
                            <a class="aurora-button outline-button primary-button large-button"
                                href="{{ localizedRoute('course.lessons', ['course' => $course, 'lesson' => $firstLesson]) }}"
                                aria-label="{{ trans('pages.courses.show.continue-learning-label', ['course' => $course->title]) }}">
                                {{ trans('buttons.keep-learning') }}
                                <span class="bi bi-chevron-right" 
                                      aria-hidden="true"> </span>
                            </a>
                        </div>

                        @else

                        <div class="aurora-alert alert-warning text-center" 
                             role="status">
                            <small>
                                {{ trans('pages.courses.show.no-classes-yet') }}
                            </small>
                        </div>

                        @endif

                        <div class="float-end mt-3">

                            <form action="{{ localizedRoute('course.unenroll', $course) }}" 
                                  method="POST"
                                  data-confirm="true"
                                  data-confirm-message="{{ trans('pages.courses.show.unenroll-confirm') }}">
                                @csrf
                                @method('DELETE')

                                <div class="display-grid">

                                    <button class="aurora-link danger-link small-link" 
                                            type="submit"
                                            aria-label="{{ trans('pages.courses.show.unenroll-label', ['course' => $course->title]) }}">
                                        {{ trans('pages.courses.show.unenroll') }}
                                    </button>

                                </div>

                            </form>

                        </div>

                        @else

                        <form action="{{ localizedRoute('course.enroll', ['course' => $course]) }}" 
                              method="POST">
                            @csrf

                            <div class="display-grid justify-center">

                                <button class="aurora-button primary-button large-button" 
                                        type="submit"
                                        aria-label="{{ trans('pages.courses.show.enroll-label', ['course' => $course->title]) }}">
                                    {{ trans('pages.courses.show.enroll') }}
                                </button>

                            </div>

                        </form>

                        @endif

                    </div>

                    <div class="card-footer p-3">

                        <ul class="list-unstyled aurora-text-muted font-size-2 mb-0">

                            <li class="mb-2">

                                <span class="bi bi-journal-text me-2" 
                                      aria-hidden="true"> </span>
                                <strong>
                                    {{ $course->lessons->count() }}
                                </strong>
                                {{ trans('pages.courses.show.classes') }}

                            </li>

                        </ul>

                    </div>

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection