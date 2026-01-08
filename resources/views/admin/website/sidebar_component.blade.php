<div class="col-xxl-3 col-lg-4 col-md-4">
	<h3 class="section-title" {{ __('theme_option') }}></h3>
	<div class="bg-white redious-border py-3 py-sm-30 mb-30">
		<div class="email-tamplate-sidenav">
			<ul class="default-sidenav">
				@can('admin.theme.options')
				<li>
					<a href="{{ route('admin.theme.options') }}"
						class="{{ request()->routeIs('admin.theme.options') ? 'active' : '' }}">
						<span class="icon"><i class="lab la-themeisle"></i></span>
						<span>{{ __('theme_options') }}</span>
					</a>
				</li>
				@endcan

				@can('footer.content')
				<li>
					<a href="{{ route('footer.content') }}"
						class="@if(request()->routeIs('footer.primary-content') || request()->routeIs('footer.social-link') || request()->routeIs('footer.primary-content') || request()->routeIs('footer.newsletter-settings') || request()->routeIs('footer.useful-links') || request()->routeIs('footer.resource-links') || request()->routeIs('footer.quick-links') || request()->routeIs('footer.apps-links') || request()->routeIs('footer.payment-banner-settings') || request()->routeIs('footer.help_center_link_setting') || request()->routeIs('footer.legal_pages_link_setting') || request()->routeIs('footer.app_links') || request()->routeIs('footer.copyright')) active @endif">
						<span class="icon"><i class="las la-memory"></i></span>
						<span>{{ __('footer_content') }}</span>
					</a>
				</li>
				@endcan
				@can('website.seo')
				<li>
					<a href="{{ route('website.seo') }}"
						class="{{ request()->routeIs('website.seo') ? 'active' : '' }}">
						<span class="icon"><i class="las la-bullhorn"></i></span>
						<span>{{ __('website_seo') }}</span>
					</a>
				</li>
				@endcan
			</ul>
		</div>
	</div>
</div>