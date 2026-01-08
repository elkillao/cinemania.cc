<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div">
    <input type="hidden" name="status" value="{{$faq->status}}">
    <div class="setting-check">
        <input type="checkbox" value="faq-status/1" data-id="{{$faq->id}}" id="status{{$faq->id}}" {{$faq->status == 1 ? 'checked':''}} class="status-change">
        <label for="status{{$faq->id}}"></label>
    </div>
</div>