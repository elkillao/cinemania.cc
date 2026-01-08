<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.live.tv.edit') <li><a href="{{route('admin.live.tv.edit', ['id' => $live_tv->id])}}" title="{{ __('edit') }}"><i
				class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.live.tv.delete')<li><a onclick="delete_row('{{ route('admin.live.tv.delete', $live_tv->id) }}','{{$live_tv->id}}', 'true')"
			href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>