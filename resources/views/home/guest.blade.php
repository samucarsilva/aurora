@extends('layouts.app')

@section('title', trans('pages.home.title'))

@section('content')

    <section>

        <div class="aurora-hero">

            <div class="display-flex flex-column justify-center border-low h-100 p-3">

                <div class="container">

                    <h1 class="display-4 font-semibold text-center mb-3" 
                        id="hero-heading">
                        {{ trans('pages.home.guest.hero-heading', 
                                ['site_name' => $config['site_name']]) }}
                    </h1>

                    <p class="aurora-text-muted lead text-center mb-5">
                        {{ trans('pages.home.guest.hero-description') }}
                    </p>

                    <div class="display-flex flex-wrap justify-center gap-3">

                        <div>
                            <a class="aurora-button primary-button p-2 px-5" 
                               href="{{ localizedRoute('register.create') }}">
                                {{ trans('pages.home.guest.create-account') }}
                            </a>
                        </div>

                        <div>
                            <a class="aurora-button secondary-button p-2 px-5" 
                               href="#popular-courses">
                                {{ trans('buttons.explore-courses') }}
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section>

        <div class="aurora-card border-none background-surface-3 py-5">

            <div class="container">

                <div class="row text-center">

                    <div class="col-md-6 mb-4 mb-md-0">

                        <div class="value-prop-card h-100 p-4">

                            <span class="bi bi-building-fill fs-1 mb-3" 
                                  aria-hidden="true"> </span>

                            <h2 class="h4">
                                {{ trans('pages.home.guest.for-businesses-title') }}
                            </h2>

                            <p class="aurora-text-muted">
                                {{ trans('pages.home.guest.for-businesses-description') }}
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="value-prop-card h-100 p-4">

                            <span class="bi bi-github fs-1 mb-3" 
                                  aria-hidden="true"> </span>

                            <h2 class="h4">
                                {{ trans('pages.home.guest.for-developers-title') }}
                            </h2>

                            <p class="aurora-text-muted">
                                {{ trans('pages.home.guest.for-developers-description') }}
                            </p>

                            <a class="aurora-button primary-button mt-3" 
                               href="https://github.com/samucarsilva/aurora"
                               target="_blank" 
                               rel="noopener noreferrer">
                                {{ trans('buttons.github') }}
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="background-surface-2 shadow-sm rounded-bottom py-5" 
             id="popular-courses">

        <div class="container">

            <div class="aurora-text-light text-center mb-5">

                <h2 class="h1 font-semibold">
                    {{ trans('pages.home.guest.featured-courses-title') }}
                </h2>

            </div>

            @if($popularCourses->isEmpty())

                <div class="aurora-card card-rounded align-center background-surface-4 p-5 mb-5">

                    <h3 class="h5">
                        {{ trans('pages.home.guest.no-courses-heading') }}
                    </h3>

                    <p class="aurora-text-muted mt-2">
                        {{ trans('pages.home.guest.no-courses-description') }}
                    </p>

                </div>

            @else

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mt-4">

                    @foreach($popularCourses as $course)

                        <div class="col m-0 my-2">
                            @include('courses.partials.card', ['course' => $course])
                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </section>

@endsection