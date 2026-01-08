<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div mb-4">
    <input type="hidden" name="featured" value="{{$genre->featured}}">
    <div class="setting-check">
        <input type="checkbox" value="genre-featured/1" data-id="{{$genre->id}}" id="featured{{$genre->id}}" {{$genre->featured == 1 ? 'checked':''}} class="status-change">
        <label for="featured{{$genre->id}}"></label>
    </div>
</div>