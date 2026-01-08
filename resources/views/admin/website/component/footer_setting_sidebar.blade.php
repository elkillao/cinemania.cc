<ul class="nav pb-12 mb-20" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.primary-content') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.primary-content') ? 'active' : '' }}">
            <span>{{ __('primary_content') }}</span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.legal_pages_link_setting') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.legal_pages_link_setting') ? 'active' : '' }}">
            <span>{{ __('legal_pages') }}</span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.help_center_link_setting') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.help_center_link_setting') ? 'active' : '' }}">
            <span>{{ __('help_center') }}</span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.payment-banner-settings') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.payment-banner-settings') ? 'active' : '' }}">
            <span>{{ __('payment_method_banners') }}</span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.copyright') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.copyright') ? 'active' : '' }}">
            <span>{{ __('copyright') }}</span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.social-link') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.social-link') ? 'active' : '' }}">
            <span>{{ __('social_link') }}</span>
        </a>
    </li>

    <li class="nav-item" role="presentation">
        <a href="{{ route('footer.app_links') }}"
            class="nav-link ps-0 {{ request()->routeIs('footer.app_links') ? 'active' : '' }}">
            <span>{{ __('app_links') }}</span>
        </a>
    </li>


</ul>