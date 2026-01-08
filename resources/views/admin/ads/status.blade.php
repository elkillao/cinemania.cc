<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$ads->status}}">
    <div class="setting-check">
        <input type="checkbox" value="ads-status/1" data-id="{{$ads->id}}" id="status{{$ads->id}}" {{$ads->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$ads->id}}"></label>
    </div>
</div>