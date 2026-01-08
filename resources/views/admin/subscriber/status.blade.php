<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$subscriber->status}}">
    <div class="setting-check">
        <input type="checkbox" value="subscriber-status/1" data-id="{{$subscriber->id}}" id="status{{$subscriber->id}}" {{$subscriber->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$subscriber->id}}"></label>
    </div>
</div>