<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.package.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-xl', '{{route('admin.package.edit', ['id'=>$package->id])}}', '{{__('package_update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.package.delete')
	<li><a onclick="delete_row('{{ route('admin.package.delete', $package->id) }}','{{$package->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>