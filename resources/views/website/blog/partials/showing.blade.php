<span id="showing"> {{__('showing')}} {{ $blogs->firstItem() }} - {{ $blogs->lastItem() }}
    {{__('of')}} {{ $blogs->total() }} {{__('categories')}}</span>