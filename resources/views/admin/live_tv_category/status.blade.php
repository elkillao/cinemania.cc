<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$category->status}}">
    <div class="setting-check">
        <input type="checkbox" value="live-tv-category-status/1" data-id="{{$category->id}}" id="status{{$category->id}}" {{$category->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$category->id}}"></label>
    </div>
</div>