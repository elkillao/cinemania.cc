<ul class="d-flex gap-30 justify-content-end align-items-center">
        @can('admin.review.reply.view')
        <li><a href="javascript:void(0)"
                        onclick="ajaxModal('modal-md', '{{route('admin.review.reply.view', ['id' => $review->id])}}', '{{__('review_reply')}}')"
                        title="{{ __('reply') }}"><i class="las la-reply" title="{{__('reply')}}"></i></a></li>
        @endcan
        @can('admin.review.details')
        <li>
                <a href="javascript:void(0)"
                        onclick="ajaxModal('modal-md', '{{route('admin.review.details', ['id' => $review->id])}}', '{{__('review_details')}}')"
                        title="{{ __('details') }}">
                        <i class="las la-info" title="{{__('details')}}"></i>
                </a>
        </li>
        @endcan
        @can('admin.review.delete')
        <li><a onclick="delete_row('{{ route('admin.review.delete', $review->id) }}','{{$review->id}}', 'true')"
                        href="javascript:void(0)" title="{{ __('delete') }}"><i class="las la-trash-alt"></i></a></li>
        @endcan
</ul>