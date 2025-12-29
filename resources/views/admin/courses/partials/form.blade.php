<form class="display-flex flex-column p-3" 
      action="{{ $action }}" 
      method="POST" 
      enctype="multipart/form-data"
      novalidate>
    @csrf

    @if(isset($formMethod))
        @method($formMethod)
    @endif

    <div class="row">

        <div class="col-md-8">

            <div class="mb-3">

                <label class="form-label" 
                       for="title">
                    {{ trans('pages.admin.courses.partials.form.title') }}
                </label>

                <input class="form-control @error('title') is-invalid @enderror" 
                       id="title" 
                       name="title" 
                       type="text" 
                       value="{{ old('title', $course->title ?? '') }}"
                       required>

                @error('title')
                    <div class="display-block invalid-feedback">
                        <small class="font-size-1">{{ $message }}</small>
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label" 
                       for="slug">
                    {{ trans('pages.admin.courses.partials.form.slug') }}
                </label>

                @if($course->is_published && $course->users_count > 0)
                    <div class="float-end">

                        <small class="aurora-text-warning px-1">

                            <span class="bi bi-exclamation-triangle me-1" 
                                  aria-hidden="true"> </span>

                            {{ trans('pages.admin.courses.partials.form.slug-warning', [
                                'count' => $course->users_count
                            ]) }}

                        </small>

                    </div>
                @endif

                <input class="form-control @error('slug') is-invalid @enderror" 
                       id="slug" 
                       name="slug" 
                       type="text" 
                       value="{{ old('slug', $course->slug ?? '') }}"
                       required>

                <small class="aurora-text-muted">
                    {{ trans('pages.admin.courses.partials.form.slug-help') }}
                </small>

                @error('slug')
                    <div class="display-block invalid-feedback">
                        <small class="font-size-1">{{ $message }}</small>
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label" 
                       for="description">
                    {{ trans('pages.admin.courses.partials.form.description') }}
                </label>

                <textarea class="form-control @error('description') is-invalid @enderror vh-100" 
                          id="description" 
                          name="description" 
                          rows="8">{{ old('description', $course->description ?? '') }}</textarea>

                @error('description')
                    <div class="display-block invalid-feedback">
                        <small class="font-size-1">{{ $message }}</small>
                    </div>
                @enderror

            </div>

        </div>

        <div class="col-md-4">

            <div class="aurora-card mb-3">

                <div class="card-body background-surface-4">

                    <label class="form-label">
                        {{ trans('pages.admin.courses.partials.form.published') }}
                    </label>

                    <div class="form-check form-switch">

                        <input class="form-check-input" 
                               id="is_published" 
                               name="is_published" 
                               type="checkbox" 
                               value="1" 
                               role="switch" 
                               @if(old('is_published', $course->is_published ?? false)) checked @endif>

                        <label class="form-label font-size-2" 
                               for="is_published">
                            {{ trans('pages.admin.courses.partials.form.label-yes') }}
                        </label>

                    </div>

                    <small class="aurora-text-muted form-text">
                        {{ trans('pages.admin.courses.partials.form.published-help') }}
                    </small>

                </div>

            </div>

            <div class="aurora-card">

                <div class="card-body background-surface-4">

                    <label class="form-label" 
                           for="thumbnail_path">
                        {{ trans('pages.admin.courses.partials.form.label-thumbnail') }}
                    </label>

                    <div class="my-3">
                         <img class="card-image" 
                              id="picture_preview" 
                              src="{{ $course->thumbnail_url }}" 
                              alt="{{ $course->title ?? trans('pages.admin.courses.partials.form.thumbnail-preview') }}"
                              loading="lazy">
                    </div>

                    <input class="form-control @error('thumbnail_path') is-invalid @enderror" 
                           id="thumbnail_path" 
                           name="thumbnail_path" 
                           type="file"
                           accept="image/*"
                           data-preview="#picture_preview">

                    @error('thumbnail_path')
                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>
                    @enderror

                </div>

            </div>

        </div>

    </div>

    <div class="display-flex justify-between border-high pt-3 mt-4">

        <a class="aurora-button secondary-button" 
           href="{{ localizedRoute('admin.courses.index') }}">
            <span class="bi bi-chevron-left" 
                  aria-hidden="true"> </span> 
            {{ trans('buttons.back') }}
        </a>

        <button class="aurora-button success-button" 
                type="submit">
            {{ $submitButtonText }}
        </button>

    </div>

</form>