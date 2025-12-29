@extends('layouts.admin')

@section('title', trans('pages.admin.courses.show.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card flex-row justify-between align-center background-surface-2 p-4 mb-4">

            <div>
                <h3 class="h3">
                    {{ $course->title }}
                </h3>

                <p class="aurora-text-muted">
                    {{ trans('pages.admin.courses.show.subtitle') }}
                </p>
            </div>

            <a class="aurora-button secondary-button" 
               href="{{ localizedRoute('admin.courses.index') }}">
                <span class="bi bi-chevron-left" 
                      aria-hidden="true"> </span> 
                {{ trans('buttons.back') }}
            </a>

        </div>

        @include('aurora.components.alerts')

        <div class="row gx-lg-4">

            <div class="col-lg-8 mb-5">

                <div class="aurora-card background-surface-2 p-4 mb-4">

                    <div class="card-header display-flex justify-between align-center border-low">

                        <h5 class="h5 mb-0">
                            <span class="bi bi-list-ol me-2" 
                                  aria-hidden="true"> </span>
                            {{ trans('pages.admin.courses.show.course-lessons') }}
                        </h5>

                        <a class="aurora-button success-button" 
                           href="{{ localizedRoute('admin.lessons.create', $course) }}">
                            {{ trans('buttons.add') }}
                        </a>

                    </div>

                    <div class="card-body">

                        @if($course->lessons->isEmpty())
                            <div class="aurora-alert alert-warning text-center" 
                                 role="alert">
                                <p>
                                    {{ trans('pages.admin.courses.show.no-lessons') }}
                                </p>
                            </div>
                        @else

                            <p class="aurora-text-muted text-small">
                                <span class="bi bi-info-circle me-2" 
                                      aria-hidden="true"> </span> 
                                {{ trans('pages.admin.courses.show.drag-drop-info') }}
                            </p>

                            <ul class="list-group list-group-flush mt-3" 
                                id="lessons-list">

                                @foreach($lessons as $lesson)

                                    <li class="aurora-border card-rounded display-flex justify-between align-center background-surface-4 p-3 mb-1" 
                                        data-id="{{ $lesson->id }}">

                                        <div class="my-2">

                                            <span class="bi bi-grip-vertical aurora-text-light handle me-2" 
                                                  style="cursor: grab;" 
                                                  aria-hidden="true">  </span>

                                            <p class="aurora-text-light my-1">
                                                {{ $lesson->title }}
                                            </p>

                                            <small class="aurora-badge badge-tertiary">
                                                {{ ucfirst($lesson->type) }}
                                            </small>

                                        </div>

                                        <div class="actions-cell">

                                            <a class="aurora-button small-button primary-button" 
                                               href="{{ localizedRoute('admin.lessons.edit', ['course' => $course, 'lesson' => $lesson]) }}">
                                                <span class="bi bi-pencil-fill" 
                                                      aria-hidden="true"> </span>
                                            </a>

                                            <form class="display-inline" 
                                                  action="{{ localizedRoute('admin.lessons.destroy', ['course' => $course, 'lesson' => $lesson]) }}" 
                                                  method="POST" 
                                                  data-confirm="true" 
                                                  data-confirm-message="{{ trans('pages.admin.courses.show.delete-lesson-confirm') }}">
                                                @csrf
                                                @method('DELETE')

                                                <button class="aurora-button small-button danger-button" 
                                                        type="submit">

                                                    <span class="bi bi-trash-fill" 
                                                          aria-hidden="true">  </span>

                                                </button>

                                            </form>

                                        </div>

                                    </li>

                                @endforeach

                            </ul>

                        @endif

                    </div>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="aurora-card background-surface-4">

                    <div class="card-header">
                        <img class="card-image"
                             src="{{ $course->thumbnail_url }}" 
                             alt="{{ $course->title }}"
                             width="480"
                             height="240"
                             loading="lazy">
                    </div>


                    <div class="card-body">

                        <h5 class="h5">
                            {{ $course->title }}
                        </h5>

                        <p class="aurora-text-muted">
                            {{ Str::limit($course->description, 150) }}
                        </p>

                        <p class="float-end text-small mt-3">
                           <span class="font-semibold">
                            {{ trans('pages.admin.courses.show.total-lessons') }}
                            </span>: {{ $course->lessons->count() }}
                        </p>

                    </div>


                    <div class="card-footer background-surface-2 display-flex justify-center p-3">
                        <a class="aurora-button primary-button px-5" 
                           href="{{ localizedRoute('admin.courses.edit', $course) }}">
                            {{ trans('buttons.edit') }}
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js">  </script>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const list = document.getElementById('lessons-list');

            if (list) {

                new Sortable(list, {
                    animation: 150,
                    handle: '.handle',
                    onEnd: function(evt) {

                        const lessonIds = Array.from(list.children).map(li => li.dataset.id);

                        fetch('{{ localizedRoute("admin.lessons.reorder", $course) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    lesson_ids: lessonIds
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    console.log('Order saved successfully!');
                                } else {
                                    console.error('Failed to save order.');
                                }
                            });

                    }

                });

            }

        });

    </script>

@endpush