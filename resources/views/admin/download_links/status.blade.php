<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$downloadLink->status}}">
    <div class="setting-check">
        <input type="checkbox" value="download-link-status/1" data-id="{{$downloadLink->id}}"
            id="status{{$downloadLink->id}}" {{$downloadLink->status == 1 ? 'checked' : ''}} class="status-change">
        <label for="status{{$downloadLink->id}}"></label>
    </div>
</div>