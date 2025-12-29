@extends('layouts.admin')

@section('title', trans('pages.admin.courses.index.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <div class="display-flex justify-between align-center">

                <h1 class="h2">
                    {{ trans('pages.admin.courses.index.title') }}
                </h1>

                <a class="aurora-button success-button" 
                   href="{{ localizedRoute('admin.courses.create') }}">
                    {{ trans('buttons.add') }}
                </a>

            </div>

            <div class="container">

                <form class="row align-center" 
                      action="{{ localizedRoute('admin.courses.index') }}" 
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
                               href="{{ localizedRoute('admin.courses.index') }}">
                                {{ trans('buttons.clear') }}
                            </a>
                        @endif

                    </div>

                </form>

            </div>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card">

            <div class="table-container p-1">

                <table class="aurora-table striped hover">
            
                    <thead>
                        <tr>
                            <th scope="col">
                                {{ trans('pages.admin.courses.index.table.id') }}
                            </th>

                            <th scope="col">
                                {{ trans('pages.admin.courses.index.table.thumbnail') }}
                            </th>

                            <th scope="col">
                                {{ trans('pages.admin.courses.index.table.title') }}
                            </th>
                            
                            <th class="text-center" 
                                scope="col">
                                {{ trans('pages.admin.courses.index.table.lessons') }}
                            </th>

                            <th class="text-center" 
                                scope="col">
                                {{ trans('pages.admin.courses.index.table.status') }}
                            </th>

                            <th class="text-center" 
                                scope="col">
                                {{ trans('pages.admin.courses.index.table.actions') }}
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($courses as $course)

                            <tr>
                                <th scope="row">
                                    {{ $course->id }}
                                </th>

                                <td>
                                    <img class="admin-thumbnail rounded" 
                                         src="{{ $course->thumbnail_url }}" 
                                         alt="{{ $course->title }}"
                                         loading="lazy">
                                </td>

                                <td>
                                    {{ $course->title }}
                                </td>

                                <td class="text-center">
                                    {{ $course->lessons->count() }}
                                </td>

                                <td class="text-center">

                                    @if($course->is_published)
                                        <span class="aurora-badge badge-success">
                                            {{ trans('pages.admin.courses.index.table.published') }}
                                        </span>
                                    @else
                                        <span class="aurora-badge badge-tertiary">
                                            {{ trans('pages.admin.courses.index.table.unpublished') }}
                                        </span>
                                    @endif

                                </td>

                                <td class="actions-cell text-center">

                                    <a class="aurora-button secondary-button small-button" 
                                       href="{{ localizedRoute('admin.courses.show', $course) }}">
                                        <span class="bi bi-eye-fill" 
                                              aria-hidden="true"> </span>
                                    </a>

                                    <a class="aurora-button primary-button small-button" 
                                       href="{{ localizedRoute('admin.courses.edit', $course) }}">
                                        <span class="bi bi-pencil-fill" 
                                              aria-hidden="true"> </span>
                                    </a>

                                    <form class="display-inline" 
                                          action="{{ localizedRoute('admin.courses.destroy', $course) }}" 
                                          method="POST" 
                                          data-confirm="true" 
                                          data-confirm-message="{{ trans('pages.admin.courses.index.table.delete-confirm') }}">
                                        @csrf
                                        @method('DELETE')

                                        <button class="aurora-button danger-button small-button" 
                                                type="submit">

                                            <span class="bi bi-trash-fill" 
                                                  aria-hidden="true"> </span>

                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td class="text-center py-4" 
                                    colspan="6">
                                    @if($search)
                                        {{ trans('pages.admin.courses.index.table.no-courses-search', ['search' => $search]) }}
                                    @else
                                        {{ trans('pages.admin.courses.index.table.no-courses-yet') }}
                                    @endif
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($courses->hasPages())
                <div class="pagination-section">
                    <nav aria-label="{{ trans('pagination.label') }}">
                        <small>
                            {{ $courses->withQueryString()->links() }}
                        </small>
                    </nav>
                </div>
            @endif

        </div>

    </div>

@endsection