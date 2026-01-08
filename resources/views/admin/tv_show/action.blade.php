<ul class="d-flex gap-30 justify-content-end align-items-center">
    @can('admin.tv.show.edit')
    <li><a href="{{ route('admin.tv.show.edit', ['id'=>$show->id]) }}" title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
    @endcan
    @can('admin.tv.show.delete')
    <li><a onclick="delete_row('{{ route('admin.tv.show.delete', $show->id) }}','{{$show->id}}', 'true')" href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
    @endcan
    <div class="dropdown">
        <a class="dropdown-toggle" href="javascript:void(0)" role="button"
           data-bs-toggle="dropdown" aria-expanded="false">
            <i class="las la-ellipsis-v"></i>
        </a>
        <ul class="dropdown-menu">
            
            @can('series.details')
            <li>
                <a class="dropdown-item text-muted" href="{{route('series.details', ['slug'=>$show->slug])}}" target="_blank" title="{{ __('view') }}">{{__('view')}}</a>
            </li>
            @endcan

           

        </ul>
    </div>
</ul>