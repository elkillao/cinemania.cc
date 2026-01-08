<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.ads.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.ads.edit', ['id'=>$ads->id])}}', '{{__('ads_update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
</ul>