@extends('layouts.app')

@section('title', trans('pages.about.title'))

@section('content')

    <section>

        <div class="display-flex align-center background-surface-2">

            <div class="container">

                <div class="display-flex flex-column align-center py-5">

                    <h1 class="display-4 font-semibold mb-3">
                        {{ trans('pages.about.hero-heading') }}
                    </h1>

                    <p class="aurora-text-muted lead text-center col-lg-8">
                        {{ trans('pages.about.hero-description') }}
                    </p>

                </div>

            </div>

        </div>

        <div class="container py-5">

            <div class="row gx-lg-5 aurora-text-light">

                <div class="col-lg-6 mb-4 mb-lg-0">

                    <h3 class="h4 aurora-text-primary font-semibold mb-3">
                        <span class="bi bi-mortarboard-fill me-2" 
                              aria-hidden="true"> </span>
                        {{ trans('pages.about.origin.title') }}
                    </h3>

                    <p class="aurora-text-muted mb-3">
                        {{ trans('pages.about.origin.description') }}
                    </p>

                </div>

                <div class="col-lg-6 mb-4 mb-lg-0">

                    <h3 class="h4 aurora-text-primary font-semibold mb-3">
                        <span class="bi bi-code-square me-2" 
                              aria-hidden="true"> </span>
                        {{ trans('pages.about.technical.title') }}
                    </h3>

                    <p class="aurora-text-muted mb-3">
                        {{ trans('pages.about.technical.description') }}
                    </p>

                </div>

            </div>

        </div>

    </section>

        <hr class="container border-high">

    <section>

        <div class="container py-5">

            <div class="text-center mb-5">

                <h2 class="h1 font-semibold">
                    {{ trans('pages.about.team.title') }}
                </h2>

                <p class="aurora-text-muted lead">
                    {{ trans('pages.about.team.subtitle') }}
                </p>

            </div>

            <div class="row justify-center align-center text-center">

                @foreach ($team as $member)

                    <div class="col-lg-2 col-md-4 col-sm-6 mb-4">

                        <div class="display-flex flex-column justify-center align-center gap-1">

                            <div>
                                <img class="team-avatar" 
                                     src="{{ $member['avatar'] }}" 
                                     alt="{{ $member['name'] }}" 
                                     width="240"
                                     height="240"
                                     loading="lazy">
                            </div>

                            <div>

                                <h5 class="font-semibold">
                                    {{ $member['name'] }}
                                </h5>

                                <p class="aurora-text-muted">
                                    {{ $member['role'] }}
                                </p>

                            </div>

                            <div>
                                <a class="aurora-button primary-button my-2" 
                                   href="{{ $member['github'] }}" 
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    {{ trans('buttons.github') }}
                                    <span class="bi bi-box-arrow-up-right" 
                                          aria-hidden="true"> </span>
                                </a>
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

        <hr class="container border-high">

    <section>

        <div class="container py-5">

            <div class="text-center">

                <h2 class="h1 font-semibold aurora-text-light">
                    {{ trans('pages.about.getting-started.title') }}
                </h2>

                <p class="aurora-text-muted lead col-lg-8 mx-auto mb-4">
                    {{ trans('pages.about.getting-started.description') }}
                </p>

                <div class="display-flex flex-wrap justify-center gap-3 my-4">

                    <div>
                        <a class="aurora-button primary-button px-5" 
                           href="https://github.com/samucarsilva/aurora"
                           target="_blank" 
                           rel="noopener noreferrer">
                            {{ trans('buttons.github') }}
                        </a>
                    </div>

                    <div>
                        <a class="aurora-button secondary-button px-5"
                           href="https://github.com/samucarsilva/aurora/blob/main/docs/{{config('app.locale','en')}}/INSTALL.md" 
                           target="_blank"
                           rel="noopener noreferrer">
                            {{ trans('buttons.manual') }}
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection