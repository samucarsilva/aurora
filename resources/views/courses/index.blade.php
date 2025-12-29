@extends('layouts.app')

@section('title', trans('pages.courses.index.title'))

@section('content')

    <section>

        <div class="display-flex flex-wrap flex-column background-surface-2 border-low">

            <div class="container py-5">

                <div class="display-flex justify-center">

                    <h1 class="display-6 font-semibold">
                        {{ trans('pages.courses.index.heading') }}
                    </h1>

                </div>

                <div class="row align-center">

                    <form action="{{ localizedRoute('courses.index') }}" 
                          method="GET">

                        <div class="mt-5">

                            <div class="aurora-search">

                                <label class="visually-hidden" 
                                       for="search">
                                    {{ trans('buttons.search') }}
                                </label>

                                <input class="form-control search-input" 
                                       id="search" 
                                       name="search" 
                                       type="text"
                                       value="{{ request('search') }}" 
                                       autocomplete="off"
                                       placeholder="{{ trans('buttons.search') }}">

                                <button class="search-button" 
                                        type="submit"
                                        title="{{ trans('buttons.search') }}">

                                    <span class="bi bi-search" 
                                          aria-hidden="true"> </span>

                                </button>

                            </div>

                        </div>

                        <div class="display-flex justify-center mt-3">
                            @if($search)
                                <a class="aurora-button outline-button small-button light-button" 
                                   href="{{ localizedRoute('courses.index') }}">
                                    {{ trans('buttons.clear') }}
                                </a>
                            @endif
                        </div>

                    </form>

                </div>

            </div>

        </div>

        <div class="background-surface-3 py-5">

            <div class="container-fluid">
                @include('courses.partials.list', [
                    'courses' => $courses,
                    'searchTerm' => $search,
                    'variant' => 'compact',
                    'showFooter' => true,
                    'titleLimit' => 50
                ])
            </div>

        </div>

        @if($courses->hasPages())
            <div class="background-surface-2 border-high py-5">
                <div class="pagination-section">
                    <nav aria-label="{{ trans('pagination.label') }}">
                        <small>
                            {{ $courses->links() }}
                        </small>
                    </nav>
                </div>
            </div>
        @endif

    </section>

@endsection