<form action="{{ route('admin.season.update',['id'=>$season->id]) }}" method="post" enctype="multipart/form-data" class="form-validate form">
    @csrf
    <div class="mb-2">
        <label for="season_name" class="form-label"> {{ __('season_name') }} <span class="text-danger">*</span> </label>
        <input type="text" class="form-control rounded-2" id="season_name" name="season_name"
            value="{{ $season->season_name }}" placeholder="{{ __('enter_season_name') }}">
        <div class="nk-block-des text-danger">
            <p class="error">{{ $errors->first('name') }}</p>
        </div>
    </div>
    <div class="mb-4">
        <label for="order" class="form-label"> {{ __('season_order') }} <span class="text-danger">*</span> </label>
        <input type="number" class="form-control rounded-2" id="order" name="order"
            value="{{ $season->order }}" placeholder="{{ __('enter_order_number') }}">
        <div class="nk-block-des text-danger">
            <p class="error">{{ $errors->first('order') }}</p>
        </div>
    </div>

    <button type="submit" class="btn sg-btn-primary">{{ __('submit') }}</button>
    @include('layouts.loading_button', ['class' => 'btn sg-btn-primary'])
</form>
