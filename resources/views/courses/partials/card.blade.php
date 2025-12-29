@php
    $variant = $variant ?? 'default';
    $showFooter = $showFooter ?? false;
    $titleLimit = $titleLimit ?? null;
    $lessonsCount = $course->lessons_count;
@endphp

<a href="{{ localizedRoute('courses.show', $course) }}">
    
    <article class="aurora-card secondary-card animated-card">
        
        <div class="display-flex align-center height-full">
            <img class="card-image" 
                 src="{{ $course->thumbnail_url }}" 
                 alt="{{ $course->title }}"
                 width="480"
                 height="240"
                 loading="lazy">
        </div>

        <div class="display-flex flex-column mt-auto p-3">
            
            <h3 class="font-semibold @if($variant === 'compact') font-size-default @else font-size-3 @endif mb-2">
                @if($titleLimit)
                    {{ Str::limit($course->title, $titleLimit) }}
                @else
                    {{ $course->title }}
                @endif
            </h3>

            @if($variant === 'default')

                @if(isset($course->description))
                    <p class="aurora-text-muted flex-grow-1">
                        {{ Str::limit($course->description, 100) }}
                    </p>
                @else
                    <p class="aurora-text-muted flex-grow-1">
                        {{ trans('pages.courses.partials.card.no-description') }}
                    </p>
                @endif

            @endif

            <div class="display-flex @if($variant === 'default') justify-between pt-3 @endif align-center aurora-text-muted font-size-2">
                <span @if($variant === 'compact') class="bi bi-journal-text me-1" @endif 
                                                  aria-hidden="true"> </span>

                <span @if($variant === 'default') class="aurora-badge badge-primary" @endif 
                                                  aria-hidden="true">
                    {{ $lessonsCount }} {{ trans('pages.courses.partials.card.classes') }}</span>
            </div>

        </div>

        @if($showFooter)
            <div class="card-footer display-flex justify-center background-surface-3 p-1">
                <span class="aurora-button secondary-button px-5">
                    {{ trans('pages.courses.partials.card.details') }}
                </span>
            </div>
        @endif

    </article>
    
</a>