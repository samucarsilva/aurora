@extends('layouts.admin')

@section('title', trans('pages.admin.courses.create.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <h3 class="h3">
                {{ trans('pages.admin.courses.create.title') }}
            </h3>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card background-surface-2 mt-4">

            @include('admin.courses.partials.form', [
                'course' => new \App\Models\Course(),
                'action' => localizedRoute('admin.courses.store'),
                'submitButtonText' => trans('buttons.add')
            ])

        </div>

    </div>

@endsection