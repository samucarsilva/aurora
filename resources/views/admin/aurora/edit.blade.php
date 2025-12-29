@extends('layouts.admin')

@section('title', trans('pages.admin.aurora.edit.title', ['site_name' => $config['site_name']]))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <h1 class="h2">
                {{ trans('pages.admin.aurora.edit.title', ['site_name' => $config['site_name']]) }}
            </h1>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card card-rounded background-surface-2 p-2">

            <div class="card-header border-low">
                <h3 class="h6 mb-0">
                    {{ trans('pages.admin.aurora.edit.general-settings') }}
                </h3>
            </div>

            <div class="card-body">

                <form action="{{ localizedRoute('admin.aurora.update') }}" 
                      method="POST" 
                      enctype="multipart/form-data"
                      novalidate>
                    @csrf
                    @method('PATCH')

                    <div class="row">

                        <div class="col-md-6">

                            <div class="mb-4">

                                <label class="form-label" 
                                       for="site_name">
                                    {{ trans('pages.admin.aurora.edit.platform-name') }}
                                </label>

                                <input class="form-control @error('site_name') is-invalid @enderror" 
                                       id="site_name" 
                                       name="site_name" 
                                       type="text" 
                                       value="{{ old('site_name', $config['site_name']) }}">
                                                    
                                @error('site_name')
                                    <div class="display-block invalid-feedback">
                                        <small class="font-size-1">{{ $message }}</small>
                                    </div>
                                @enderror

                                <p class="aurora-text-muted text-small p-1">
                                    {{ trans('pages.admin.aurora.edit.platform-name-help') }}
                                </p>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="mb-3">

                                <label class="form-label" 
                                       for="logo_path">
                                    {{ trans('pages.admin.aurora.edit.platform-logo') }}
                                </label>

                                <input class="form-control @error('logo_path') is-invalid @enderror" 
                                       id="logo_path" 
                                       name="logo_path" 
                                       type="file"
                                       accept="image/png,image/svg+xml"
                                       data-preview="#logo-preview">

                                @error('logo_path')
                                    <div class="display-block invalid-feedback">
                                        <small class="font-size-1">{{ $message }}</small>
                                    </div>
                                @enderror

                                <p class="aurora-text-muted text-small p-1">
                                    {{ trans('pages.admin.aurora.edit.platform-logo-help') }}
                                </p>

                            </div>

                            <div class="background-surface-4 rounded mt-3 p-3 text-center">

                                <p class="aurora-text-muted font-size-2 mb-2">
                                    {{ trans('pages.admin.aurora.edit.logo-preview') }}
                                </p>

                                <div class="display-flex justify-center">
                                    <img class="aurora-logo background-surface-7 width-25 rounded" 
                                         id="logo-preview" 
                                         src="{{ !empty($config['logo_path']) ? Storage::url($config['logo_path']) : asset('images/web/aurora-logo-white.png') }}" 
                                         alt="{{ trans('pages.admin.aurora.edit.logo-preview') }}"
                                         loading="lazy">
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer border-high mt-5">

                        <button class="aurora-button primary-button float-end" 
                                type="submit">
                            {{ trans('buttons.save') }}
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection