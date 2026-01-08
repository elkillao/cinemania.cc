<ul class="d-flex gap-30 justify-content-end align-items-center">
    @can('admin.download_link.edit')
    <li><a href="javascript:void(0)" title="{{ __('edit') }}"
            onclick="ajaxModal('modal-md', '{{ route('admin.download_link.edit', ['type' => $type, 'id' => $downloadLink->id]) }}', '{{__('edit_download_link')}}')"><i
                class="las la-edit" title="{{ __('edit') }}"></i></a></li>
    @endcan
    @can('admin.download_link.delete')
    <li><a onclick="delete_row('{{ route('admin.download_link.delete', $downloadLink->id) }}','{{ $downloadLink->id }}', 'true')"
            href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
    @endcan
</ul>