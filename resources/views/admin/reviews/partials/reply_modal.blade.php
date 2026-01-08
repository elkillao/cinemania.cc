<form action="{{ route('admin.review.reply', $review->id) }}" method="post" enctype="multipart/form-data"
    class="form-validate form">
    @csrf
    <div class="mb-2 mt-3">
        <label for="reply" class="form-label"> {{ __('reply') }} <span class="text-danger">*</span> </label>
        <input type="text" class="form-control rounded-2" id="reply" name="reply"
            value="{{ old('reply', $review->reply ?? '') }}" placeholder="{{ __('enter_reply') }}">
        <div class="nk-block-des text-danger">
            <p class="error">{{ $errors->first('reply') }}</p>
        </div>
    </div>
    <button type="submit" class="btn sg-btn-primary my-2">{{ __('submit') }}</button>
    @include('layouts.loading_button', ['class' => 'btn sg-btn-primary'])
</form>