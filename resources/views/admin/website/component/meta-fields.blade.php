<div class="{{ $meta_title_class ?? 'col-12' }}">
    <div class="mb-4">
        <label for="meta_title" class="form-label">{{ __('meta_title') }}</label>
        <input type="text" class="form-control rounded-2" id="meta_title" name="meta_title"
            placeholder="{{ __('enter_meta_title') }}" value="{{ $meta_title ?? '' }}">
        <div class="nk-block-des text-danger">
            <p class="meta_title_error error">{{ $errors->first('meta_title') }}</p>
        </div>
    </div>
</div>
<div class="{{ $meta_keywords_class ?? 'col-12' }}">
    <div class="mb-4">
        <label for="inputTagActive" class="form-label">{{ __('meta_keywords') }}</label>
        <input id="inputTagActive" type="text" class="form-control rounded-2" name="meta_keywords"
            placeholder="{{ __('enter_meta_keywords') }}" value="{{ $meta_keywords ?? '' }}">
        <div class="nk-block-des text-danger">
            <p class="meta_keywords_error error">{{ $errors->first('meta_keywords') }}</p>
        </div>
    </div>
</div>

<div class="{{ $meta_description_class ?? 'col-12' }}">
    <div class="mb-4">
        <div class="d-flex justify-content-between">
            <label for="meta_description" class="form-label">{{ __('meta_description') }}</label>

        </div>
        <textarea class="form-control ai_meta_description" id="meta_description" name="meta_description"
            placeholder="{{ __('enter_meta_description') }}">{{ $meta_description ?? '' }}</textarea>
        <div class="nk-block-des text-danger">
            <p class="meta_description_error error">{{ $errors->first('meta_description') }}</p>
        </div>
    </div>
</div>


@push('css_asset')
    <link rel="stylesheet" href="{{ static_asset('admin/css/inputTags.min.css') }}">
@endpush
@push('js_asset')
    <script src="{{ static_asset('admin/js/inputTags.jquery.min.js') }}"></script>
@endpush
@push('js')
    <script>
        "use strict";
        $("#inputTagActive").inputTags();
    </script>
@endpush
