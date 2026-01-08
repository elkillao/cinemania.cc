<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.interest.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.interest.edit', ['id'=>$interest->id])}}', '{{__('interest_Update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.interest.delete')
	<li><a onclick="delete_row('{{ route('admin.interest.delete', $interest->id) }}','{{$interest->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>