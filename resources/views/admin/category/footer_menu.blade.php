<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div mb-4">
    <input type="hidden" name="footer_menu" value="{{$category->footer_menu}}">
    <div class="setting-check">
        <input type="checkbox" value="category-footer-status/1" data-id="{{$category->id}}" id="footer_menu{{$category->id}}" {{$category->footer_menu == 1 ? 'checked':''}} class="status-change">
        <label for="footer_menu{{$category->id}}"></label>
    </div>
</div>