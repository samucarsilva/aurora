@extends('layouts.admin')

@section('title', trans('pages.admin.courses.edit.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <h3 class="h3">
                {{ trans('pages.admin.courses.edit.title') }}
            </h3>

            <p class="aurora-text-muted">
                {{ $course->title }}
            </p>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card background-surface-2 mt-4">

            @include('admin.courses.partials.form', [
                'course' => $course,
                'action' => localizedRoute('admin.courses.update', $course),
                'formMethod' => 'PUT',
                'submitButtonText' => trans('buttons.save')
            ])

        </div>

    </div>

@endsection