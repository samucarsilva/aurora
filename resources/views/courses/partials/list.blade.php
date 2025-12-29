@if($courses->isNotEmpty())

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 p-3 g-4">
        @foreach($courses as $course)
            <div class="col-md-6">
                @include('courses.partials.card', [
                    'course' => $course,
                    'variant' => $variant ?? 'compact',
                    'showFooter' => $showFooter ?? false,
                    'titleLimit' => $titleLimit ?? null
                ])
            </div>
        @endforeach
    </div>

@else

    <div class="aurora-card card-rounded background-surface-2 text-center p-5">

        @if(isset($searchTerm) && 
                !empty($searchTerm))

            <span class="bi bi-search fs-1 aurora-text-primary mb-3" 
                  aria-hidden="true"> </span>

            <h2 class="h5 aurora-text-light">
                {{ trans('pages.courses.partials.card.no-courses-found') }}
            </h2>

            <p class="aurora-text-muted">
                {{ trans('pages.courses.partials.card.no-results-for') }}
                <strong>"{{ $searchTerm }}"</strong>.
            </p>

            <p class="aurora-text-muted mt-2">
                {{ trans('pages.courses.partials.card.try-adjusting') }}
                <a class="aurora-link light-link" 
                   href="{{ localizedRoute('courses.index') }}">
                    {{ trans('pages.courses.partials.card.clear-search') }}
                </a>
                {{ trans('pages.courses.partials.card.to-see-all') }}
            </p>
            
        @else
            
            <h2 class="h5 aurora-text-light">
                {{ trans('pages.courses.partials.card.no-courses-available') }}
            </h2>

            <p class="aurora-text-muted">
                {{ trans('pages.courses.partials.card.check-back-soon') }}
            </p>
            
        @endif

    </div>

@endif