<ul class="d-flex gap-30 justify-content-end align-items-center">
    @can('admin.season.edit')
    <li><a href="javascript:void(0)"
            onclick="ajaxModal('modal-md', '{{route('admin.season.edit', ['id' => $season->id])}}', '{{__('season_Update')}}')"
            title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
    @endcan
    @can('admin.season.delete')
    <li><a onclick="delete_row('{{ route('admin.season.delete', $season->id) }}','{{$season->id}}', 'true')"
            href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
    @endcan
    <div class="dropdown">
        <a class="dropdown-toggle" href="javascript:void(0)" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="las la-ellipsis-v"></i>
        </a>
        <ul class="dropdown-menu">
            @can('admin.episodes')
            <li>
                <a class="dropdown-item text-muted" href="{{route('admin.episodes', ['season_id' => $season->id])}}"
                    title="{{ __('manage_episode') }}"> <i class="las la-desktop ps-2"></i>
                    {{__('manage_episodes')}}</a>
            </li>
            @endcan



        </ul>
    </div>
</ul>