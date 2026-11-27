<div class="card mt-3">
    <div class="card-header pb-0">
        <ul class="nav nav-tabs border-0" id="couponRestrictionTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="general-tab" data-bs-toggle="tab" href="#general" role="tab">@lang('General')</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="uses_restriction-tab" data-bs-toggle="tab" href="#uses_restriction" role="tab">@lang('Uses Restrictions')</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="uses-limit-tab" data-bs-toggle="tab" href="#uses-limit" role="tab">@lang('Uses Limit')</a>
            </li>
        </ul>
    </div>
    <div class="card-body tab-content" id="couponRestrictionTabsContent">
        @include('admin.marketing.coupon.tabs.general')
        @include('admin.marketing.coupon.tabs.uses_restriction')
        @include('admin.marketing.coupon.tabs.uses_limit')
    </div>
</div>
