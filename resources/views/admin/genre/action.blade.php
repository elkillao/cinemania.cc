<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.genre.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.genre.edit', ['id'=>$genre->id])}}', '{{__('genre_Update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.genre.delete')
	<li><a onclick="delete_row('{{ route('admin.genre.delete', $genre->id) }}','{{$genre->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>