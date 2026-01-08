<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div mb-4">
    <input type="hidden" name="primary_menu" value="{{$industry->status}}">
    <div class="setting-check">
        <input type="checkbox" value="movie-industry-status/1" data-id="{{$industry->id}}"
            id="primary_menu{{$industry->id}}" {{$industry->status == 1 ? 'checked' : ''}} class="status-change">
        <label for="primary_menu{{$industry->id}}"></label>
    </div>
</div>