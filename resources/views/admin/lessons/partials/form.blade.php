<form class="display-flex flex-column p-3" 
      action="{{ $action }}" 
      method="POST" 
      enctype="multipart/form-data"
      novalidate>
    @csrf

    @if(isset($formMethod))
        @method($formMethod)
    @endif

    <div class="row gx-lg-4">

        <div class="col-lg-8">

            <div class="mb-3">

                <label class="form-label" 
                       for="title">
                    {{ trans('pages.admin.lessons.partials.form.title') }}
                </label>

                <input class="form-control @error('title') is-invalid @enderror" 
                       id="title" 
                       name="title" 
                       type="text" 
                       value="{{ old('title', $lesson->title ?? '') }}"
                       required>

                @error('title')
                    <div class="display-block invalid-feedback">
                        <small class="font-size-1">{{ $message }}</small>
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label" 
                       for="type-selector">
                    {{ trans('pages.admin.lessons.partials.form.type') }}
                </label>

                <select class="form-select" 
                        id="type-selector" 
                        name="type">

                    <option value="text" @if(old('type', $lesson->type ?? 'text') == 'text') selected @endif>
                        {{ trans('pages.admin.lessons.partials.form.text') }}
                    </option>

                    <option value="video" @if(old('type', $lesson->type ?? '') == 'video') selected @endif>
                        {{ trans('pages.admin.lessons.partials.form.video') }}
                    </option>

                </select>

            </div>

            <div class="mb-3" 
                 id="text-input-container">

                <label class="form-label" 
                       for="content_text">
                    {{ trans('pages.admin.lessons.partials.form.text-content') }}
                </label>

                <textarea class="form-control @error('content_text') is-invalid @enderror" 
                          id="content_text" 
                          name="content_text" 
                          rows="5">{{ old('content_text', $lesson->type == 'text' ? $lesson->content : '') }}</textarea>

                @error('content_text')
                    <div class="display-block invalid-feedback">
                        <small class="font-size-1">{{ $message }}</small>
                    </div>
                @enderror

            </div>

            <div class="mb-3" 
                 id="video-options-container">

                <div class="mb-3">

                    <label class="form-label" 
                           for="video-source-selector">
                        {{ trans('pages.admin.lessons.partials.form.origin') }}
                    </label>

                    <select class="form-select" 
                            id="video-source-selector" 
                            name="video_source">

                        <option value="upload" @if(old('video_source', $lesson->video_source ?? 'upload') == 'upload') selected @endif>
                            {{ trans('pages.admin.lessons.partials.form.file') }}
                        </option>

                        <option value="url" @if(old('video_source', $lesson->video_source ?? '') == 'url') selected @endif>
                            {{ trans('pages.admin.lessons.partials.form.url') }}
                        </option>

                    </select>

                </div>

                <div class="mb-3" 
                     id="upload-input-container">

                    <label class="form-label" 
                           for="content_upload">
                        {{ isset($lesson->id) 
                            ? trans('pages.admin.lessons.partials.form.replace-video') 
                            : trans('pages.admin.lessons.partials.form.video-file') 
                        }}
                    </label>

                    <input class="form-control @error('content_upload') is-invalid @enderror" 
                           id="content_upload" 
                           name="content_upload" 
                           type="file"
                           accept="video/*">

                    @if (isset($lesson->id) && $lesson->video_source == 'upload' && $lesson->content)
                        <small class="aurora-text-muted form-text">
                            {{ trans('pages.admin.lessons.partials.form.current-video') }}: 
                            {{ basename($lesson->content) }}
                        </small>
                    @endif
                    
                    @error('content_upload')
                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>
                    @enderror

                </div>

                <div class="mb-3" 
                     id="url-input-container">

                    <label class="form-label" 
                           for="content_url">
                        {{ trans('pages.admin.lessons.partials.form.video-url') }}
                    </label>

                    <input class="form-control @error('content_url') is-invalid @enderror" 
                           id="content_url" 
                           name="content_url" 
                           type="text" 
                           value="{{ old('content_url', $lesson->video_source == 'url' ? $lesson->content : '') }}" 
                           autocomplete="off">

                    @error('content_url')
                        <div class="display-block invalid-feedback">
                            <small class="font-size-1">{{ $message }}</small>
                        </div>
                    @enderror

                </div>

            </div>

        </div>

        <div class="col-md-4" 
             id="thumbnail-container">

            <label class="form-label" 
                   for="thumbnail_path">
                {{ trans('pages.admin.lessons.partials.form.label-thumbnail') }}
            </label>

            <div class="aurora-card">

                <div class="card-body background-surface-4">

                    <div class="my-3">
                        <img class="card-image" 
                             id="picture_preview" 
                             src="{{ $lesson->thumbnail_url }}" 
                             alt="{{ $lesson->title ?? trans('pages.admin.lessons.partials.form.thumbnail-preview') }}"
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

@push('scripts')

    <script>

        document.addEventListener('DOMContentLoaded', function() {

            const typeSelector = document.getElementById('type-selector');
            const videoSourceSelector = document.getElementById('video-source-selector');

            const textContainer = document.getElementById('text-input-container');
            const videoOptionsContainer = document.getElementById('video-options-container');
            const uploadContainer = document.getElementById('upload-input-container');
            const urlContainer = document.getElementById('url-input-container');
            
            const thumbnailContainer = document.getElementById('thumbnail-container'); 

            const textInput = document.getElementById('content_text');
            const uploadInput = document.getElementById('content_upload');
            const urlInput = document.getElementById('content_url');
            const thumbnailInput = document.getElementById('thumbnail_path'); 

            function toggleMainTypeFields() {

                if (typeSelector.value === 'video') {
                    textContainer.style.display = 'none';
                    textInput.disabled = true;
                    videoOptionsContainer.style.display = 'block';
                    videoSourceSelector.disabled = false;
                    
                    toggleVideoSourceFields();
                } else {
                    textContainer.style.display = 'block';
                    textInput.disabled = false;
                    videoOptionsContainer.style.display = 'none';
                    videoSourceSelector.disabled = true;
                    uploadInput.disabled = true;
                    urlInput.disabled = true;
                    thumbnailContainer.style.display = 'none'; 
                    thumbnailInput.disabled = true;
                }
            }

            function toggleVideoSourceFields() {

                if (videoSourceSelector.value === 'upload') {
                    uploadContainer.style.display = 'block';
                    uploadInput.disabled = false;
                    urlContainer.style.display = 'none';
                    urlInput.disabled = true;
                    thumbnailContainer.style.display = 'block';
                    thumbnailInput.disabled = false;

                } else {
                    uploadContainer.style.display = 'none';
                    uploadInput.disabled = true;
                    urlContainer.style.display = 'block';
                    urlInput.disabled = false;
                    thumbnailContainer.style.display = 'none';
                    thumbnailInput.disabled = true;
                }
            }

            typeSelector.addEventListener('change', toggleMainTypeFields);
            videoSourceSelector.addEventListener('change', toggleVideoSourceFields);

            toggleMainTypeFields(); 

        });

    </script>

@endpush