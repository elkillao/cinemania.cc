<ul class="d-flex gap-30 justify-content-end align-items-center">
    @can('admin.episode.download.edit')
    <li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{route('admin.episode.download.edit', ['id'=>$download->id])}}', '{{__('download_link_update')}}')" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
    @endcan
    @can('admin.episode.download.delete')
    <li><a onclick="delete_row('{{ route('admin.episode.download.delete', $download->id) }}','{{$download->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
    @endcan
    <div class="dropdown">
        <a class="dropdown-toggle" href="javascript:void(0)" role="button"
           data-bs-toggle="dropdown" aria-expanded="false">
            <i class="las la-ellipsis-v"></i>
        </a>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item text-muted" href="javascript:void(0)" title="{{ __('manage_episode') }}"> <i class="las la-desktop ps-2"></i> {{__('watch_now')}}</a>
            </li>

            <li>
                <a class="dropdown-item text-muted" href="javascript:void(0)" title="{{ __('manage_download') }}"> <i class="las la-cloud-upload-alt ps-2"></i> {{__('add_subtitle')}}</a>
            </li>

        </ul>
    </div>
</ul>