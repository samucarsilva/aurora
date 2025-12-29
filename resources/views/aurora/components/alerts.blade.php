@php
    $alerts = [
        'status'  => 'alert-primary',
        'success' => 'alert-success',
        'danger'  => 'alert-danger',
        'warning' => 'alert-warning',
        'info'    => 'alert-info'
    ];
@endphp


@if($errors->any())

    <div class="aurora-alert alert-danger alert-dismissible fade show close mb-4" 
         role="alert">

        <ul>
            @foreach($errors->all() as $error)
                <li>
                    <small>{{ $error }}</small>
                </li>
            @endforeach
        </ul>

        <button class="close-button" 
                data-dismiss="aurora-alert"
                type="button" 
                aria-label="{{ trans('buttons.close-alert') }}"> </button>

    </div>

@endif

@foreach ($alerts as $key => $class)

    @if(session($key))

        <div class="aurora-alert {{ $class }} alert-dismissible fade show close mb-4" 
             role="alert">

            <div class="display-flex align-center">

                @if($key === 'success')
                    <span class="bi bi-check-circle-fill me-2 fs-5" 
                          aria-hidden="true"> </span>
                @elseif($key === 'danger')
                    <span class="bi bi-exclamation-triangle-fill me-2 fs-5" 
                          aria-hidden="true"> </span>
                @elseif($key === 'warning')
                    <span class="bi bi-exclamation-circle-fill me-2 fs-5" 
                          aria-hidden="true"> </span>
                @else
                    <span class="bi bi-info-circle-fill me-2 fs-5" 
                          aria-hidden="true"> </span>
                @endif

                <small>{{ session($key) }}</small>

            </div>

            <button class="close-button" 
                    data-dismiss="aurora-alert"
                    type="button" 
                    aria-label="{{ trans('buttons.close-alert') }}"> </button>

        </div>

    @endif

@endforeach