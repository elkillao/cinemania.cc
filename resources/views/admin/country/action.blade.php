<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.country.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.country.edit', ['id'=>$country->id])}}', '{{__('country_Update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
</ul>