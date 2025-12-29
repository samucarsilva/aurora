@extends('layouts.app')

@section('title', trans('pages.certificate.verify.title'))

@section('content')

    <div class="display-flex flex-grow-1 align-center">

        <div class="container-fluid my-3">

            <div class="row justify-center">

                <div class="col-12">

                    <div class="aurora-card card-rounded background-surface-2 shadow-lg">

                        <div class="card-body p-lg-5">

                            <div class="text-center mb-4">

                                <span class="bi bi-patch-check-fill aurora-text-primary" 
                                      style="font-size: 3rem;" 
                                      aria-hidden="true"> </span>

                                <h1 class="h2 font-semibold mt-2">
                                    {{ trans('pages.certificate.verify.heading') }}
                                </h1>

                                <p class="aurora-text-muted">
                                    {{ trans('pages.certificate.verify.description') }}
                                </p>

                            </div>

                            <form action="{{ localizedRoute('certificate.verify') }}" 
                                  method="POST" 
                                  novalidate>
                                @csrf

                                <div class="input-group mb-3">

                                    <label class="visually-hidden" 
                                           for="certificate_code">
                                        {{ trans('pages.certificate.verify.code-label') }}
                                    </label>

                                    <input class="form-control @error('certificate_code') is-invalid @enderror" 
                                           id="certificate_code"
                                           name="certificate_code" 
                                           type="text" 
                                           autocomplete="off"
                                           placeholder="{{ trans('pages.certificate.verify.code-placeholder') }}">

                                    <button class="aurora-button secondary-button width-25" 
                                            type="submit">
                                        {{ trans('pages.certificate.verify.button') }}
                                    </button>

                                </div>

                            </form>

                            <div class="mt-5">

                                @if(isset($certificate))

                                    <div class="aurora-alert alert-success text-center">

                                        <h2 class="h6 font-semibold alert-heading my-1">
                                            <span class="bi bi-check-circle-fill me-1" 
                                                  aria-hidden="true"> </span> 
                                            {{ trans('pages.certificate.verify.valid-certificate') }}
                                        </h2>

                                        <hr>

                                        <p class="mb-1">
                                            {{ trans('pages.certificate.verify.issued-to') }}
                                        </p>

                                        <p class="h5 font-semibold">
                                            {{ $certificate->user->name }}
                                        </p>

                                        <p class="mb-1 mt-3">
                                            {{ trans('pages.certificate.verify.for-completion') }}
                                        </p>

                                        <p class="h5 font-semibold">
                                            {{ $certificate->course->title }}
                                        </p>

                                        <p class="mt-3 mb-0">
                                            {{ trans('pages.certificate.verify.issued-on') }}: 
                                            <time datetime="{{ $certificate->issued_at->format('Y-m-d') }}">
                                                {{ formatDate($certificate->issued_at) }}
                                            </time>
                                        </p>

                                    </div>

                                @endif

                                @if(isset($error))
            
                                    <div class="aurora-alert alert-danger text-center">

                                        <h2 class="h6 font-semibold alert-heading my-1">
                                            <span class="bi bi-x-octagon-fill me-1" 
                                                  aria-hidden="true"> </span> 
                                            {{ trans('pages.certificate.verify.invalid-certificate') }}
                                        </h2>

                                        <p>{{ $error }}</p>

                                    </div>

                                @endif

                                @error('certificate_code')

                                    <div class="aurora-alert alert-warning text-center">

                                        <h2 class="h6 font-semibold alert-heading my-1">
                                            <span class="bi bi-exclamation-circle-fill me-1" 
                                                  aria-hidden="true"> </span> 
                                            {{ trans('pages.certificate.verify.required-field') }}
                                        </h2>

                                        <p>{{ $message }}</p>

                                    </div>

                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection