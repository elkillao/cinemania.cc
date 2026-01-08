<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$live_tv->status}}">
    <div class="setting-check">
        <input type="checkbox" value="live-tv-status/1" data-id="{{$live_tv->id}}" id="status{{$live_tv->id}}" {{$live_tv->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$live_tv->id}}"></label>
    </div>
</div>