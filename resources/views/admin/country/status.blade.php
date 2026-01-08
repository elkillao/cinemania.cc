<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$country->status}}">
    <div class="setting-check">
        <input type="checkbox" value="country-status/1" data-id="{{$country->id}}" id="status{{$country->id}}" {{$country->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$country->id}}"></label>
    </div>
</div>