<div class="display-flex justify-center align-center flex-grow-1">

    <div class="col-10 py-5">

        <div class="aurora-card card-rounded custom-card align-center text-center p-3">

            <div class="mb-4">
                <span class="bi bi-tools aurora-text-primary" 
                      style="font-size: 5rem" 
                      aria-hidden="true"> </span>
            </div>

            <div class="mb-4">

                <h1 class="h2 aurora-text-light font-semibold mb-3">
                    {{ trans('aurora.components.construction.title') }}
                </h1>

                <p class="aurora-text-muted lead mb-4">
                    {{ trans('aurora.components.construction.description') }}
                </p>

            </div>

            <div class="display-grid">
                <a class="aurora-button primary-button" 
                   href="{{ localizedRoute('home') }}">{{ trans('navigation.home') }}</a>
            </div>

        </div>

    </div>

</div>