<div class="d-flex gap-12 align-items-center justify-content-between sandbox_mode_div mb-4">
    <input type="hidden" name="primary_menu" value="{{$category->primary_menu}}">
    <div class="setting-check">
        <input type="checkbox" value="category-primary-status/1" data-id="{{$category->id}}" id="primary_menu{{$category->id}}" {{$category->primary_menu == 1 ? 'checked':''}} class="status-change">
        <label for="primary_menu{{$category->id}}"></label>
    </div>
</div>