<ul class="d-flex gap-30 justify-content-end">
    @can('admin.language.translations.page')
    <li>
        <a href="{{ route('admin.language.translations.page', ['id' => $language->id]) }}" title="{{ __('translations') }}">
            <i class="las la-language"></i>
        </a>
    </li>
    @endcan
    @can('admin.system.language.edit')
    <li>
        <a href="javascript:void(0)" class="edit_modal" onclick="ajaxModal('modal-md', '{{route('admin.system.language.edit', ['id' => $language->id])}}', '{{__('language_update')}}')">
            <i class="las la-edit"></i>
        </a>
    </li>
    @endcan
    @if ($language->locale != get_config('default_language'))
    @can('admin.system.language.destroy')
    <li>
        <a href="javascript:void(0)" onclick="delete_row('{{ route('admin.system.language.destroy', $language->id) }}','{{ $language->id }}', 'true')" data-toggle="tooltip" title="{{ __('delete') }}">
            <i class="las la-trash-alt"></i>
        </a>
    </li>
    @endcan
    @endif
</ul>