<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$staff->status}}">
    <div class="setting-check">
        <input type="checkbox" value="staff-status/1" data-id="{{$staff->id}}" id="status{{$staff->id}}" {{$staff->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$staff->id}}"></label>
    </div>
</div>