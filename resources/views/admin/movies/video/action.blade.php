<ul class="d-flex gap-30 justify-content-end align-items-center">
    @can('admin.movie.file.edit') <li><a href="javascript:void(0)" title="{{ __('edit') }}" onclick="ajaxModal('modal-md', '{{ route('admin.movie.file.edit', ['id' => $file->id]) }}', '{{__('video_file_update')}}')"><i class="las la-edit"
                title="{{ __('edit') }}"></i></a></li>
    @endcan

    @can('admin.movie.file.delete') <li><a onclick="delete_row('{{ route('admin.movie.file.delete', $file->id) }}','{{ $file->id }}', 'true')"
            href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
    @endcan
</ul>