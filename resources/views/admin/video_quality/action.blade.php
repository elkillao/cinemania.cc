<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.video.quality.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.video.quality.edit', ['id'=>$quality->id])}}', '{{__('video_quality_update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.video.quality.delete')
	<li><a onclick="delete_row('{{ route('admin.video.quality.delete', $quality->id) }}','{{$quality->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>