<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.blog.edit')

	<li><a href="{{route('admin.blog.edit', ['id'=>$blog->id])}}" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.blog.delete')

	<li><a onclick="delete_row('{{ route('admin.blog.delete', $blog->id) }}','{{$blog->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>