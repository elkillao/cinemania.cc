<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.subscriber.edit')
	<li><a href="{{route('admin.subscriber.edit', ['id'=>$subscriber->id])}}" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.subscriber.delete')
	<li><a onclick="delete_row('{{ route('admin.subscriber.delete', $subscriber->id) }}','{{$subscriber->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>