@if ($package->discount > 0)
    <small class="text-decoration-line-through"> {{get_currency($package->discount)}} </small>
@endif
<span> {{get_currency($package->discount > 0 ? $package->price - $package->discount : $package->price)}} </span>
