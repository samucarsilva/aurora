@extends('layouts.app')

@section('title', trans('pages.forgot.title'))

@section('content')

    <div class="container-fluid display-flex justify-center align-center flex-grow-1 p-3">

        <div class="aurora-form">

            <div class="text-center mb-4">

                <h1 class="form-title">
                    {{ trans('pages.forgot.heading') }}
                </h1>

            </div>

            <form action="{{ localizedRoute('password.email') }}" 
                  method="POST">
                @csrf

                <div class="my-5">

                    <p class="aurora-text-muted font-size-1 mb-4">
                        {{ trans('pages.forgot.description') }}
                    </p>

                    @include('aurora.components.alerts')

                </div>

                <div class="form-floating mb-3">

                    <input class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           type="email" 
                           value="{{ old('email') }}" 
                           autocomplete="email" 
                           placeholder=" " 
                           autofocus>

                    <label class="form-label" 
                           for="email">
                        {{ trans('pages.forgot.email') }}
                    </label>

                    @error('email')

                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>

                    @enderror

                </div>


                <div class="display-flex flex-column">

                    <div class="display-grid my-5">

                        <button class="aurora-button form-button" 
                                type="submit">
                            {{ trans('pages.forgot.button') }}
                        </button>

                    </div>


                    <div>
                        <a class="aurora-link muted-link small-link" 
                           href="{{ localizedRoute('login.create') }}">
                           {{ trans('pages.forgot.login') }}
                        </a>
                    </div>

                </div>

            </form>

        </div>

    </div>

@endsection