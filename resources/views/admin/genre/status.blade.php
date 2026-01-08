<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$genre->status}}">
    <div class="setting-check">
        <input type="checkbox" value="genre-status/1" data-id="{{$genre->id}}" id="status{{$genre->id}}" {{$genre->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$genre->id}}"></label>
    </div>
</div>