<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="primary_menu" value="{{$star->status}}">
    <div class="setting-check">
        <input type="checkbox" value="star-status/1" data-id="{{$star->id}}" id="primary_menu{{$star->id}}"
            {{$star->status == 1 ? 'checked' : ''}} class="status-change">
        <label for="primary_menu{{$star->id}}"></label>
    </div>
</div>