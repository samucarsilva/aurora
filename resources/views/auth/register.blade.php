@extends('layouts.app')

@section('title', trans('pages.register.title'))

@section('content')

    <div class="container-fluid display-flex justify-center align-center flex-grow-1 p-3">

        <div class="aurora-form">

            <div class="text-center mb-4">

                <h1 class="form-title">
                    {{ trans('pages.register.heading') }}
                </h1>

            </div>

            <form action="{{ localizedRoute('register.store') }}" 
                  method="POST">
                @csrf

                <div class="form-floating mb-3">

                    <input class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" type="text" 
                           value="{{ old('name') }}" 
                           autocomplete="username" 
                           placeholder=" ">

                    <label class="form-label" 
                           for="name">
                        {{ trans('pages.register.name') }}
                    </label>

                    @error('name')

                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>

                    @enderror

                </div>

                <div class="form-floating mb-3">

                    <input class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           type="email" 
                           value="{{ old('email') }}" 
                           autocomplete="email" 
                           placeholder=" ">

                    <label class="form-label" 
                           for="email">
                        {{ trans('pages.register.email') }}
                    </label>

                    @error('email')

                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>

                    @enderror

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
                        {{ trans('pages.register.password') }}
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

                    <button class="password-toggle @error('password_confirmation') is-invalid @enderror" 
                            type="button">

                        <span class="bi bi-eye" 
                              aria-hidden="true"> </span>

                    </button>

                    <label class="form-label" 
                           for="password_confirmation">
                        {{ trans('pages.register.confirm') }}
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
                            {{ trans('pages.register.button') }}
                        </button>

                    </div>

                    <div>
                        <a class="aurora-link muted-link small-link" 
                           href="{{ localizedRoute('login.create') }}">
                           {{ trans('pages.register.login') }}
                        </a>
                    </div>

                </div>

            </form>

        </div>

    </div>

@endsection