@extends('layouts.app')

@section('title', trans('pages.profile.title'))

@section('content')

    @php
        $user = auth()->user();
    @endphp

    <div class="container-fluid py-3">

        <div class="row justify-center">

            <div class="col-12">

                <div class="aurora-card card-rounded background-surface-2 mb-4 p-2">

                    <div class="position-absolute">

                        <a class="aurora-link light-link"
                           href="{{ localizedRoute('user.dashboard', ['user' => $user->username]) }}" 
                           title="{{ trans('pages.profile.back-to-dashboard') }}">

                            <span class="bi bi-chevron-left" 
                                  aria-hidden="true"> </span>

                        </a>

                    </div>

                    <div class="display-flex flex-column align-center py-5">

                        <div>
                            <img class="profile-picture mb-3" 
                                src="{{ $user->profile_picture_url }}" 
                                alt="{{ trans('pages.profile.profile-picture-alt', ['name' => $user->name]) }}"
                                width="120" 
                                height="120"
                                loading="lazy">
                        </div>

                        <div>
                            <h2>
                                {{ $user->name }}
                            </h2>
                        </div>

                    </div>

                </div>

                @include('aurora.components.alerts')

                <div class="aurora-card card-rounded background-surface-2 mb-4 p-2">

                    <div class="card-header border-low">

                        <h3 class="h6 mb-0">
                            {{ trans('pages.profile.profile-section') }}
                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="{{ localizedRoute('profile.update') }}" 
                              method="POST" 
                              enctype="multipart/form-data"
                              novalidate>
                            @csrf
                            @method('PATCH')

                            <div class="row align-center">

                                <div class="col-md-8">

                                    <div class="mb-3">

                                        <label class="form-label" 
                                               for="name">
                                            {{ trans('pages.profile.name') }}
                                        </label>

                                        <input class="form-control @error('name') is-invalid @enderror" 
                                               id="name" 
                                               name="name" 
                                               type="text" 
                                               value="{{ old('name', $user->name) }}"
                                               autocomplete="name"
                                               required>

                                        @error('name')
                                            <div class="display-block invalid-feedback">
                                                <small class="font-size-1">{{ $message }}</small>
                                            </div>
                                        @enderror

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label" 
                                               for="username">
                                            {{ trans('pages.profile.username') }}
                                        </label>

                                        <input class="form-control @error('username') is-invalid @enderror" 
                                               id="username" 
                                               name="username" 
                                               type="text" 
                                               value="{{ old('username', $user->username) }}"
                                               autocomplete="username"
                                               required>

                                        @error('username')
                                            <div class="display-block invalid-feedback">
                                                <small class="font-size-1">{{ $message }}</small>
                                            </div>
                                        @enderror

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label" 
                                               for="email">
                                            {{ trans('pages.profile.email') }}
                                        </label>

                                        <input class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               type="email" 
                                               value="{{ old('email', $user->email) }}"
                                               autocomplete="email"
                                               required>
                                        
                                        @error('email')
                                            <div class="display-block invalid-feedback">
                                                <small class="font-size-1">{{ $message }}</small>
                                            </div>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="mb-3">

                                        <label class="form-label" 
                                               for="profile_picture_path">
                                            {{ trans('pages.profile.picture') }}
                                        </label>

                                        <div class="background-surface-4 rounded mb-3 p-3">

                                            <div class="display-flex justify-center my-3">
                                                <img class="profile-picture rounded-circle" 
                                                     id="picture-preview" 
                                                     src="{{ $user->profile_picture_url }}" 
                                                     alt="{{ trans('pages.profile.picture-preview-alt') }}"
                                                     width="120" 
                                                     height="120"
                                                     loading="lazy">
                                            </div>

                                        </div>

                                        <input class="form-control @error('profile_picture_path') is-invalid @enderror" 
                                               id="profile_picture_path" 
                                               name="profile_picture_path"
                                               data-preview="#picture-preview"
                                               type="file"
                                               accept="image/png, image/jpeg, image/jpg, image/webp">

                                        @error('profile_picture_path')
                                            <div class="display-block invalid-feedback">
                                                <small class="font-size-1">{{ $message }}</small>
                                            </div>
                                        @enderror
                                        
                                        <small class="aurora-text-muted form-text mt-2" 
                                               id="profile-picture-help">
                                            {{ trans('pages.profile.picture-help') }}
                                        </small>
                    
                                    </div>

                                </div>

                            </div>

                            <div class="display-flex justify-end mt-3">

                                <button class="aurora-button primary-button" 
                                        type="submit">
                                    {{ trans('buttons.save') }}
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                <div class="aurora-card card-rounded background-surface-2 mb-4 p-2">

                    <div class="card-header border-low">

                        <h3 class="h6 mb-0">
                            {{ trans('pages.profile.password-section') }}
                        </h3>

                    </div>

                    <div class="card-body">

                        <form action="{{ localizedRoute('password.update') }}" 
                              method="POST" 
                              novalidate>
                            @csrf
                            @method('PUT')

                            <div class="mb-3">

                                <label class="form-label" 
                                       for="current_password">
                                    {{ trans('pages.profile.current-password') }}
                                </label>

                                <input class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password" 
                                       type="password"
                                       autocomplete="current-password"
                                       required>
                                
                                @error('current_password')
                                    <div class="display-block invalid-feedback">
                                        <small class="font-size-1">{{ $message }}</small>
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label" 
                                       for="password">
                                    {{ trans('pages.profile.new-password') }}
                                </label>

                                <input class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       type="password" 
                                       autocomplete="new-password"
                                       minlength="8"
                                       required>
                                
                                <small class="aurora-text-muted form-text" 
                                       id="password-help">
                                    {{ trans('pages.profile.password-requirements') }}
                                </small>

                                @error('password')
                                    <div class="display-block invalid-feedback">
                                        <small class="font-size-1">{{ $message }}</small>
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label class="form-label" 
                                       for="password_confirmation">
                                    {{ trans('pages.profile.confirm-password') }}
                                </label>

                                <input class="form-control @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       type="password" 
                                       autocomplete="new-password"
                                       minlength="8"
                                       required>

                                @error('password_confirmation')
                                    <div class="display-block invalid-feedback">
                                        <small class="font-size-1">{{ $message }}</small>
                                    </div>
                                @enderror

                            </div>

                            <div class="display-flex justify-end mt-3">

                                <button class="aurora-button primary-button" 
                                        type="submit">
                                    {{ trans('buttons.change') }}
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                <div class="aurora-card card-rounded background-surface-2 p-2">

                    <div class="card-header border-low">

                        <h3 class="h6 mb-0">
                            {{ trans('pages.profile.account-section') }}
                        </h3>

                    </div>

                    <div class="aurora-card bg-danger-subtle text-danger-emphasis shadow-sm m-3">

                        <div class="card-header background-danger aurora-text-light">

                            <h4 class="h6 mb-0">
                                {{ trans('pages.profile.danger-zone') }}
                            </h4>

                        </div>

                        <div class="card-body">

                            <p class="mb-2">
                                {{ trans('pages.profile.delete-warning') }}
                            </p>

                            <button class="aurora-button danger-button" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#confirmUserDeletionModal" 
                                    type="button">
                                {{ trans('buttons.delete-account') }}
                            </button>

                            <div class="modal fade" 
                                 id="confirmUserDeletionModal"
                                 tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content background-surface-2 aurora-text-light">

                                        <form action="{{ localizedRoute('profile.destroy') }}" 
                                              method="POST" 
                                              novalidate>
                                            @csrf
                                            @method('DELETE')

                                            <div class="modal-header justify-between border-low">

                                                <h5 class="modal-title" 
                                                    id="confirmUserDeletionModalLabel">
                                                    {{ trans('pages.profile.delete-confirm-title') }}
                                                </h5>

                                                <button class="close-button float-end" 
                                                        data-bs-dismiss="modal" 
                                                        type="button">
                                                </button>

                                            </div>

                                            <div class="modal-body">

                                                <p class="mb-3">
                                                    {{ trans('pages.profile.delete-confirm-text') }}
                                                </p>

                                                <div class="mb-3">

                                                    <label class="form-label" 
                                                           for="password_delete">
                                                        {{ trans('pages.profile.password') }}
                                                    </label>

                                                    <input class="form-control @error('password') is-invalid @enderror" 
                                                           id="password_delete" 
                                                           name="password" 
                                                           type="password"
                                                           autocomplete="current-password"
                                                           required>
                                                    
                                                    @error('password')
                                                        <div class="display-block invalid-feedback">
                                                            <small class="font-size-1">{{ $message }}</small>
                                                        </div>
                                                    @enderror

                                                </div>

                                            </div>

                                            <div class="modal-footer border-high">

                                                <button class="aurora-button primary-button" 
                                                        data-bs-dismiss="modal" 
                                                        type="button">
                                                    {{ trans('buttons.cancel') }}
                                                </button>

                                                <button class="aurora-button danger-button" 
                                                        type="submit">
                                                    {{ trans('buttons.delete-account') }}
                                                </button>

                                            </div>

                                        </form>
                    
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection