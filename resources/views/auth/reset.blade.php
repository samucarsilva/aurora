@extends('layouts.app')

@section('title', trans('pages.reset.title'))

@section('content')

    <div class="container-fluid display-flex justify-center align-center flex-grow-1 p-3">

        <div class="aurora-form">

            <div class="text-center mb-4">

                <h1 class="form-title">
                    {{ trans('pages.reset.heading') }}
                </h1>

            </div>

            <form action="{{ localizedRoute('password.store') }}" 
                  method="POST">
                @csrf

                <input name="token" 
                       type="hidden" 
                       value="{{ $token }}">

                <input name="email" 
                       type="hidden" 
                       value="{{ $email }}">

                <div class="form-floating mb-3">

                    <input class="form-control" 
                           id="email_display" 
                           name="email" 
                           type="email" 
                           value="{{ $email }}" 
                           disabled>

                    <label class="form-label" 
                           for="email_display">
                        {{ trans('pages.reset.email') }}
                    </label>

                </div>

                <div class="aurora-password form-floating mb-3">

                    <input class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           type="password" 
                           autocomplete="new-password" 
                           placeholder=" ">

                    <button class="password-toggle @error('password') is-invalid @enderror" 
                            type="button">

                        <span class="bi bi-eye" 
                              aria-hidden="true"> </span>

                    </button>

                    <label class="form-label" 
                           for="password">
                           {{ trans('pages.reset.password') }}
                    </label>

                    @error('password')

                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>

                    @enderror

                </div>

                <div class="aurora-password form-floating mb-3">

                    <input class="form-control @error('password_confirmation') is-invalid @enderror" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           type="password" 
                           autocomplete="new-password" 
                           placeholder=" ">

                    <button class="password-toggle @error('password') is-invalid @enderror" 
                            type="button">

                        <span class="bi bi-eye" 
                              aria-hidden="true"> </span>

                    </button>

                    <label class="form-label" 
                           for="password_confirmation">
                        {{ trans('pages.reset.confirm') }}
                    </label>

                    @error('password_confirmation')

                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>

                    @enderror

                </div>

                <div class="display-flex flex-column">

                    <div class="display-grid my-5">

                        <button class="aurora-button form-button" 
                                type="submit">
                            {{ trans('pages.reset.button') }}
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

@endsection