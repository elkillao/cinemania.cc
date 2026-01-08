<ul class="d-flex gap-30 justify-content-end align-items-center">
        @can('admin.movie_industry.edit')
        <li><a href="javascript:void(0)" onclick="ajaxModal('modal-md', '{{ route('admin.movie_industry.edit', ['id' => $industry->id]) }}', '{{__('category_update')}}')"
                        title="{{ __('edit') }}"><i class="las la-edit" title="{{__('edit')}}"></i></a></li>
        @endcan
        @can('admin.movie_industry.delete')
        <li><a onclick="delete_row('{{ route('admin.movie_industry.delete', $industry->id) }}','{{$industry->id}}', 'true')"
                        href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
        @endcan
</ul>