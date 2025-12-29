@extends('layouts.admin')

@section('title', trans('pages.admin.lessons.create.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <h3 class="h3">
                {{ trans('pages.admin.lessons.create.title') }}
            </h3>

            <p class="aurora-text-muted">
                {{ $course->title }}
            </p>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card background-surface-2 mt-4">

            @include('admin.lessons.partials.form', [
                'course' => $course,
                'lesson' => new \App\Models\Lesson(),
                'action' => localizedRoute('admin.lessons.store', ['course' => $course]),
                'submitButtonText' => trans('buttons.add')
            ])

        </div>

    </div>

@endsection