<ul class="d-flex gap-30 justify-content-end align-items-center">
	@can('admin.faq.edit')
	<li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.faq.edit', ['id'=>$faq->id])}}', '{{__('faq_Update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
	@endcan
	@can('admin.faq.delete')
	<li><a onclick="delete_row('{{ route('admin.faq.delete', $faq->id) }}','{{$faq->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
	@endcan
</ul>