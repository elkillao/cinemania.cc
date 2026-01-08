<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.language.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.language.edit', ['id'=>$language->id])}}', '{{__('language_Update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.language.delete')
	<li><a onclick="delete_row('{{ route('admin.language.delete', $language->id) }}','{{$language->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>