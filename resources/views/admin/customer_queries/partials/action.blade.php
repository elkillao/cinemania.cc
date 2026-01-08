<ul class="d-flex gap-30 justify-content-end align-items-center">
    <li>
        @can('admin.customer_queries.show') <a href="{{ route('admin.customer_queries.show', $customerQuery->id) }}" title="{{ __('View') }}">
            <i class="las la-eye"></i>
        </a>
        @endcan
    </li>
</ul>