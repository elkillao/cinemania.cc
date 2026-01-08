<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.blog.category.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.blog.category.edit', ['id'=>$category->id])}}', '{{__('category_update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.blog.category.delete')
	<li><a onclick="delete_row('{{ route('admin.blog.category.delete', $category->id) }}','{{$category->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>