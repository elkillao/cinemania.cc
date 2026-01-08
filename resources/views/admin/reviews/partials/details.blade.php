<div>
    <p><strong>{{ __('user') }} :</strong>
        <span>{{ $review->user->first_name . ' ' . $review->user->last_name ?? '-' }}</span>
    </p>

    <p><strong>{{ __('review_of') }} :</strong>
        <span>{{ class_basename($review->reviewable_type) ?? '—' }}</span>
    </p>

    <p><strong>{{ __(strtolower(class_basename($review->reviewable_type)) . '_title') }} :</strong>
        <span>{{ $review->reviewable->title ?? '—' }}</span>
    </p>

    <p><strong>{{ __('rating') }} :</strong>
        <span>{{ $review->rating }}</span> / 10
    </p>

    <p><strong>{{ __('review') }} :</strong>
        <span>{{ $review->review }}</span>
    </p>

    <p><strong>{{ __('reply') }} :</strong>
        <span>{{ $review->reply ?? '-' }}</span>
    </p>
</div>