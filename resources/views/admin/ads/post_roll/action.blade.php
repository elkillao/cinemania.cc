<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.ads.post_roll.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-xl', '{{route('admin.ads.post_roll.edit', ['id'=>$ads->id])}}', '{{__('update_mid_roll_ads')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.ads.delete')
	<li><a onclick="delete_row('{{ route('admin.ads.delete', $ads->id) }}','{{$ads->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>