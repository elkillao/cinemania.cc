<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$language->status}}">
    <div class="setting-check">
        <input type="checkbox" value="language-status/1" data-id="{{$language->id}}" id="status{{$language->id}}" {{$language->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$language->id}}"></label>
    </div>
</div>