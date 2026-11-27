<div class="sidebar-menu">
    <span class="sidebar-menu__close d-xl-none d-block">
        <i class="las la-times"></i>
    </span>
    <div class="sidebar-menu__profile">
        <div class="sidebar-menu__profile__thumb">
            <img class="fit-image" src="{{ getImage(getFilepath('userProfile'), auth()->user()->image, avatar: true) }}"
                alt="@lang('img')">
        </div>
        <div class="sidebar-menu__profile__info">
            <p class="sidebar-menu__profile__info-text">@lang('Hello')</p>
            <h6 class="sidebar-menu__profile__info-name">{{ __(auth()->user()->fullname) }}</h6>
        </div>
    </div>

    <!-- ========= Sidebar Menu Start ================ -->
    <ul class="sidebar-menu-list">
        <li class="sidebar-menu-list__item {{ menuActive('user.home') }}">
            <a href="{{ route('user.home') }}" class="sidebar-menu-list__link">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-layout-dashboard-icon lucide-layout-dashboard">
                    <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                    <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                    <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                    <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                </svg>
                <span class="text">@lang('Dashboard')</span>
            </a>
        </li>

        <li
            class="sidebar-menu-list__item {{ menuActive(['user.order.index', 'user.order.pending', 'user.order.unpaid', 'user.order.processing', 'user.order.completed', 'user.order.cancelled', 'user.order.details']) }}">
            <a href="{{ route('user.order.index') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-shopping-cart-icon lucide-shopping-cart">
                    <circle cx="8" cy="21" r="1"></circle>
                    <circle cx="19" cy="21" r="1"></circle>
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12">
                    </path>
                </svg>
                <span class="text">@lang('Orders')</span>
            </a>
        </li>

        <li class="sidebar-menu-list__item {{ menuActive('user.order.track') }}">
            <a href="{{ route('user.order.track') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-map-pin">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
                <span class="text">@lang('Track Order')</span>
            </a>
        </li>

        <li class="sidebar-menu-list__item {{ menuActive('user.product.review') }}">
            <a href="{{ route('user.product.review') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16"
                    fill="none">
                    <g clip-path="url(#clip0_16236_6956)">
                        <path
                            d="M8.00667 15.78C7.61333 15.78 7.20667 15.64 6.89333 15.3533L4.49333 13.3333H3.66667C1.64667 13.3333 0 11.6867 0 9.66667V3.66667C0 1.64667 1.64667 0 3.66667 0H12.3333C14.3533 0 16 1.64667 16 3.66667V9.66667C16 11.6867 14.3533 13.3333 12.3333 13.3333H11.5533L9.08 15.38C8.78 15.6467 8.4 15.78 8.00667 15.78ZM7.79333 13.8467C7.79333 13.8467 7.78 13.86 7.77333 13.86L7.79333 13.8467ZM8.18667 13.8333H8.2C8.2 13.8333 8.19333 13.8333 8.18667 13.8333ZM3.66667 2C2.74667 2 2 2.74667 2 3.66667V9.66667C2 10.5867 2.74667 11.3333 3.66667 11.3333H4.86C5.09333 11.3333 5.32667 11.4133 5.50667 11.5667L8.00667 13.6733L10.56 11.56C10.74 11.4133 10.9667 11.3333 11.2 11.3333H12.34C13.26 11.3333 14.0067 10.5867 14.0067 9.66667V3.66667C14.0067 2.74667 13.26 2 12.34 2H3.66667ZM6.01333 10.2333C5.88667 10.2333 5.75333 10.1933 5.64667 10.1133C5.44 9.96 5.35333 9.68667 5.43333 9.44L6.00667 7.6L4.55333 6.42C4.36 6.25333 4.28667 5.98667 4.37333 5.74667C4.46 5.50667 4.69333 5.34667 4.94667 5.34667H6.78L7.42667 3.60667C7.51333 3.36667 7.74667 3.20667 8 3.20667C8.25333 3.20667 8.48667 3.36667 8.57333 3.60667L9.22 5.34667H11.0533C11.3067 5.34667 11.54 5.50667 11.6267 5.74667C11.7133 5.98667 11.64 6.26 11.4467 6.42667L10 7.60667L10.6 9.42667C10.68 9.67334 10.6 9.94667 10.3933 10.1C10.1867 10.26 9.90667 10.2667 9.68667 10.1267L8.00667 9.03333L6.35333 10.14C6.25333 10.2067 6.13333 10.24 6.01333 10.24V10.2333Z"
                            fill="CurrentColor"></path>
                    </g>
                    <defs>
                        <clipPath id="clip0_16236_6956">
                            <rect width="16" height="16" fill="Current  "></rect>
                        </clipPath>
                    </defs>
                </svg>
                <span class="text">@lang('Reviews')</span>
            </a>
        </li>

        <li class="sidebar-menu-list__item {{ menuActive('user.payment.history') }}">
            <a href="{{ route('user.payment.history') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-credit-card-icon lucide-credit-card">
                    <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                    <line x1="2" x2="22" y1="10" y2="10"></line>
                </svg>
                <span class="text">@lang('Payment Log')</span>
            </a>
        </li>
        <li class="sidebar-menu-list__item {{ menuActive('ticket.*') }}">
            <a href="{{ route('ticket.index') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-ticket-icon lucide-ticket">
                    <path
                        d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z">
                    </path>
                    <path d="M13 5v2"></path>
                    <path d="M13 17v2"></path>
                    <path d="M13 11v2"></path>
                </svg>
                <span class="text">@lang('Support Ticket')</span>
            </a>
        </li>

        <li class="sidebar-menu-list__item {{ menuActive('user.profile.setting') }}">
            <a href="{{ route('user.profile.setting') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-user-pen-icon lucide-user-pen">
                    <path d="M11.5 15H7a4 4 0 0 0-4 4v2"></path>
                    <path
                        d="M21.378 16.626a1 1 0 0 0-3.004-3.004l-4.01 4.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z">
                    </path>
                    <circle cx="10" cy="7" r="4"></circle>
                </svg>
                <span class="text">@lang('Profile Setting')</span>
            </a>
        </li>

        <li class="sidebar-menu-list__item {{ menuActive('user.change.password') }}">
            <a href="{{ route('user.change.password') }}" class="sidebar-menu-list__link ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-lock-icon lucide-lock">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2">
                    </rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span class="text">@lang('Change Password')</span>
            </a>
        </li>

        <li class="sidebar-menu-list__item ">
            <a href="{{ route('user.logout') }}" class="sidebar-menu-list__link ">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M15 17.625C14.9264 19.4769 13.3831 21.0494 11.3156 20.9988C10.8346 20.987 10.2401 20.8194 9.05112 20.484C6.18961 19.6768 3.70555 18.3203 3.10956 15.2815C3 14.723 3 14.0944 3 12.8373V11.1627C3 9.90561 3 9.27705 3.10956 8.71846C3.70555 5.67965 6.18961 4.32316 9.05112 3.51603C10.2401 3.18064 10.8346 3.01295 11.3156 3.00119C13.3831 2.95061 14.9264 4.52307 15 6.37501"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    <path
                        d="M21 12H10M21 12C21 11.2998 19.0057 9.99153 18.5 9.5M21 12C21 12.7002 19.0057 14.0085 18.5 14.5"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    </path>
                </svg>
                <span class="text">@lang('Logout')</span>
            </a>
        </li>
    </ul>
    <!-- ========= Sidebar Menu End ================ -->
</div>
