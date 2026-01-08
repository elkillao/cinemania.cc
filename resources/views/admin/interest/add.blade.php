<form action="{{route('admin.interest.store')}}" method="post" enctype="multipart/form-data" class="form-validate form">
    @csrf
    <div class="mb-2">
        <label for="title" class="form-label"> {{ __('interest_title') }} <span
                class="text-danger">*</span> </label>
        <input type="text" class="form-control rounded-2" id="title" name="title" value="{{ old('title') }}" placeholder="{{ __('interest_title') }}">
        <div class="nk-block-des text-danger">
            <p class="error">{{ $errors->first('name') }}</p>
        </div>
    </div>

    <div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div mb-4">
        <input type="hidden" name="status" value="1">
        <label class="form-label" for="status"> {{__('interest_status')}} </label>
        <div class="setting-check">
            <input type="checkbox" value="1" id="status" checked class="sandbox_mode">
            <label for="status"></label>
        </div>
    </div>
    
    <button type="submit" class="btn sg-btn-primary">{{ __('submit') }}</button>
    @include('layouts.loading_button',['class' => 'btn sg-btn-primary'])
</form>