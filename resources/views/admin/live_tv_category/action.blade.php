<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.live.tv.category.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.live.tv.category.edit', ['id'=>$category->id])}}', '{{__('category_Update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.live.tv.category.delete')
	<li><a onclick="delete_row('{{ route('admin.live.tv.category.delete', $category->id) }}','{{$category->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>