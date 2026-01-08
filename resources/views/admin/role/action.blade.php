<ul class="d-flex gap-30 justify-content-center ">
    @can('roles.edit')
    <li><a href="{{ route('roles.edit', $role->id) }}" title="{{__('edit')}}"><i class="las la-edit"></i></a></li>
    @endcan
    @can('roles.destroy')
    <li><a onclick="delete_row('{{ route('roles.destroy', $role->id) }}')"
            href="javascript:void(0)" title="{{__('delete')}}"><i class="las la-trash-alt"></i></a></li>
    @endcan
</ul>