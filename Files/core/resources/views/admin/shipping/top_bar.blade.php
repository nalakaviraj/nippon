<ul class="nav nav-tabs mb-4 topTap breadcrumb-nav" role="tablist">
    <button class="breadcrumb-nav-close"><i class="las la-times"></i></button>
    <li class="nav-item {{ menuActive(['admin.shipping.zone.index']) }}" role="presentation">
        <a href="{{ route('admin.shipping.zone.index') }}" class="nav-link text-dark" type="button">
            <i class="las la-credit-card"></i> @lang('Shipping Zone')
        </a>
    </li>
    <li class="nav-item {{ menuActive(['admin.shipping.method.index']) }}" role="presentation">
        <a href="{{ route('admin.shipping.method.index') }}" class="nav-link text-dark" type="button">
            <i class="las la-credit-card"></i> @lang('Shipping Method')
        </a>
    </li>
    <li class="nav-item {{ menuActive(['admin.shipping.rate.index']) }}" role="presentation">
        <a href="{{ route('admin.shipping.rate.index') }}" class="nav-link text-dark" type="button">
            <i class="las la-credit-card"></i> @lang('Shipping Rate')
        </a>
    </li>
</ul>
