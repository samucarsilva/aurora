@extends('layouts.admin')

@section('title', trans('pages.admin.lessons.edit.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <h3 class="h3">
                {{ trans('pages.admin.lessons.edit.title') }}
            </h3>

            <p class="aurora-text-muted">
                {{ $lesson->title }}
            </p>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card background-surface-2 mt-4">

            @include('admin.lessons.partials.form', [
                'course' => $course,
                'lesson' => $lesson,
                'action' => localizedRoute('admin.lessons.update', ['course' => $course, 'lesson' => $lesson]),
                'formMethod' => 'PUT',
                'submitButtonText' => trans('buttons.save')
            ])

        </div>

    </div>

@endsection