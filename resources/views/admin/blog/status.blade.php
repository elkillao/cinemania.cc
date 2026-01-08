<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$blog->status}}">
    <div class="setting-check">
        <input type="checkbox" value="blog-status/1" data-id="{{$blog->id}}" id="status{{$blog->id}}" {{$blog->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$blog->id}}"></label>
    </div>
</div>