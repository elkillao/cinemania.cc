<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$interest->status}}">
    <div class="setting-check">
        <input type="checkbox" value="interest-status/1" data-id="{{$interest->id}}" id="status{{$interest->id}}" {{$interest->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$interest->id}}"></label>
    </div>
</div>