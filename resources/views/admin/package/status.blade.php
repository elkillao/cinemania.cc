<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$package->status}}">
    <div class="setting-check">
        <input type="checkbox" value="package-status/1" data-id="{{$package->id}}" id="status{{$package->id}}" {{$package->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$package->id}}"></label>
    </div>
</div>