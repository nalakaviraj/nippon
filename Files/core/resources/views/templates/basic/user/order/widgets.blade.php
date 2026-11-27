<div class="row gy-4 mb-4">
    <div class="col-xxl-4 col-sm-6 col-xsm-6">
        <a href="{{ route('user.order.index') }}" class="dashboard-widget total-order">
            <span class="dashboard-widget__shape">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    color="currentColor">
                    <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                    <path d="M6 6H6.5M22 6H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    <path opacity="0.4" d="M9.5 6H16.5M13 9.5V2.5" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round"></path>
                    <circle cx="6" cy="20" r="2" stroke="currentColor" stroke-width="2">
                    </circle>
                    <circle cx="17" cy="20" r="2" stroke="currentColor" stroke-width="2">
                    </circle>
                    <path opacity="0.4" d="M8 20L15 20" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                    <path
                        d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                </svg>
            </span>
            <div class="dashboard-widget__top">
                <span class="dashboard-widget__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" color="currentColor">
                        <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        </path>
                        <path d="M6 6H6.5M22 6H19.5" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        </path>
                        <path opacity="0.4" d="M9.5 6H16.5M13 9.5V2.5" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round"></path>
                        <circle cx="6" cy="20" r="2" stroke="currentColor" stroke-width="2">
                        </circle>
                        <circle cx="17" cy="20" r="2" stroke="currentColor" stroke-width="2">
                        </circle>
                        <path opacity="0.4" d="M8 20L15 20" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round"></path>
                        <path
                            d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        </path>
                    </svg>
                </span>
                <span class="dashboard-widget__title">@lang('Total Orders')</span>
            </div>
            <div class="dashboard-widget__body">
                <h3 class="dashboard-widget__number">{{ $widgets['order_total'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-xxl-4 col-sm-6 col-xsm-6">
        <a href="{{ route('user.order.pending') }}" class="dashboard-widget pending-order">
            <span class="dashboard-widget__shape">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    color="currentColor">
                    <path d="M12 3V6" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                    <path opacity="0.4" d="M12 18V21" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                    <path opacity="0.4" d="M21 12L18 12" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                    <path d="M6 12L3 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    <path opacity="0.4" d="M18.3635 5.63672L16.2422 7.75804" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round">
                    </path>
                    <path d="M7.75804 16.2422L5.63672 18.3635" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round"></path>
                    <path opacity="0.4" d="M18.3635 18.3635L16.2422 16.2422" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round">
                    </path>
                    <path d="M7.75804 7.75804L5.63672 5.63672" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round"></path>
                </svg>
            </span>
            <div class="dashboard-widget__top">
                <span class="dashboard-widget__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" color="currentColor">
                        <path d="M12 3V6" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path opacity="0.4" d="M12 18V21" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round"></path>
                        <path opacity="0.4" d="M21 12L18 12" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round"></path>
                        <path d="M6 12L3 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                        <path opacity="0.4" d="M18.3635 5.63672L16.2422 7.75804" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                        </path>
                        <path d="M7.75804 16.2422L5.63672 18.3635" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round"></path>
                        <path opacity="0.4" d="M18.3635 18.3635L16.2422 16.2422" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round">
                        </path>
                        <path d="M7.75804 7.75804L5.63672 5.63672" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round"></path>
                    </svg>
                </span>
                <span class="dashboard-widget__title">@lang('Pending Orders')</span>
            </div>
            <div class="dashboard-widget__body">
                <h3 class="dashboard-widget__number">{{ $widgets['order_pending'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-xxl-4 col-sm-6 col-xsm-6">
        <a href="{{ route('user.order.processing') }}" class="dashboard-widget process-order">
            <span class="dashboard-widget__shape">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" color="currentColor">
                    <path
                        d="M15.1667 0.999756L15.7646 2.11753C16.1689 2.87322 16.371 3.25107 16.2374 3.41289C16.1037 3.57471 15.6635 3.44402 14.7831 3.18264C13.9029 2.92131 12.9684 2.78071 12 2.78071C6.75329 2.78071 2.5 6.90822 2.5 11.9998C2.5 13.6789 2.96262 15.2533 3.77093 16.6093"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    </path>
                    <path opacity="0.4"
                        d="M8.83246 22.9999L8.23448 21.8821C7.8302 21.1264 7.62806 20.7486 7.76173 20.5868C7.89539 20.4249 8.33561 20.5556 9.21601 20.817C10.0962 21.0783 11.0307 21.219 11.9991 21.219C17.2458 21.219 21.4991 17.0914 21.4991 11.9999C21.4991 10.3207 21.0365 8.74638 20.2282 7.39038"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    </path>
                </svg>
            </span>
            <div class="dashboard-widget__top">
                <span class="dashboard-widget__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" color="currentColor">
                        <path
                            d="M15.1667 0.999756L15.7646 2.11753C16.1689 2.87322 16.371 3.25107 16.2374 3.41289C16.1037 3.57471 15.6635 3.44402 14.7831 3.18264C13.9029 2.92131 12.9684 2.78071 12 2.78071C6.75329 2.78071 2.5 6.90822 2.5 11.9998C2.5 13.6789 2.96262 15.2533 3.77093 16.6093"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                        <path opacity="0.4"
                            d="M8.83246 22.9999L8.23448 21.8821C7.8302 21.1264 7.62806 20.7486 7.76173 20.5868C7.89539 20.4249 8.33561 20.5556 9.21601 20.817C10.0962 21.0783 11.0307 21.219 11.9991 21.219C17.2458 21.219 21.4991 17.0914 21.4991 11.9999C21.4991 10.3207 21.0365 8.74638 20.2282 7.39038"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                </span>
                <span class="dashboard-widget__title">@lang('Processing Orders')</span>
            </div>
            <div class="dashboard-widget__body">
                <h3 class="dashboard-widget__number">{{ $widgets['order_processing'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-xxl-4 col-sm-6 col-xsm-6">
        <a href="{{ route('user.order.completed') }}" class="dashboard-widget complete-order">
            <span class="dashboard-widget__shape">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" color="currentColor">
                    <path
                        d="M11.5 22H10.0796C7.74664 22 6.58014 22 5.76809 21.2752C4.95603 20.5505 4.75097 19.3264 4.34085 16.8781L3.17786 9.93557C2.98869 8.8063 2.89411 8.24167 3.18537 7.87083C3.47662 7.5 4.01468 7.5 5.09079 7.5H18.9092C19.9853 7.5 20.5234 7.5 20.8146 7.87083C21.1059 8.24167 21.0113 8.8063 20.8221 9.93557L20.1413 14"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    </path>
                    <path opacity="0.4"
                        d="M14 20.3333C14 20.3333 14.875 20.3333 15.75 22C15.75 22 18.5294 17.8333 21 17"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    </path>
                    <path opacity="0.4" d="M7 7.5V7C7 4.23858 9.23858 2 12 2C14.7614 2 17 4.23858 17 7V7.5"
                        stroke="currentColor" stroke-width="2"></path>
                    <path d="M4.5 17.5H11.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                </svg>
            </span>
            <div class="dashboard-widget__top">
                <span class="dashboard-widget__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" color="currentColor">
                        <path
                            d="M11.5 22H10.0796C7.74664 22 6.58014 22 5.76809 21.2752C4.95603 20.5505 4.75097 19.3264 4.34085 16.8781L3.17786 9.93557C2.98869 8.8063 2.89411 8.24167 3.18537 7.87083C3.47662 7.5 4.01468 7.5 5.09079 7.5H18.9092C19.9853 7.5 20.5234 7.5 20.8146 7.87083C21.1059 8.24167 21.0113 8.8063 20.8221 9.93557L20.1413 14"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        </path>
                        <path opacity="0.4"
                            d="M14 20.3333C14 20.3333 14.875 20.3333 15.75 22C15.75 22 18.5294 17.8333 21 17"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                        <path opacity="0.4" d="M7 7.5V7C7 4.23858 9.23858 2 12 2C14.7614 2 17 4.23858 17 7V7.5"
                            stroke="currentColor" stroke-width="2"></path>
                        <path d="M4.5 17.5H11.5" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        </path>
                    </svg>
                </span>
                <span class="dashboard-widget__title">@lang('Completed Orders')</span>
            </div>
            <div class="dashboard-widget__body">
                <h3 class="dashboard-widget__number">{{ $widgets['order_delivered'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-xxl-4 col-sm-6 col-xsm-6">
        <a href="{{ route('user.order.cancelled') }}" class="dashboard-widget canceled-order">
            <span class="dashboard-widget__shape">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" color="currentColor">
                    <path
                        d="M13 22H10C6.70017 22 5.05025 22 4.02513 20.9749C3 19.9497 3 18.2998 3 15V11C3 9.11438 3 8.17157 3.58579 7.58579C4.17157 7 5.11438 7 7 7H15C16.8856 7 17.8284 7 18.4142 7.58579C19 8.17157 19 9.11438 19 11V14"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    </path>
                    <path opacity="0.4" d="M15 9.5C15 5.63401 13.2091 2 11 2C8.79086 2 7 5.63401 7 9.5"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    </path>
                    <path opacity="0.4" d="M16 17L21 22M16 22L21 17" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                    </path>
                </svg>
            </span>
            <div class="dashboard-widget__top">
                <span class="dashboard-widget__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" color="currentColor">
                        <path
                            d="M13 22H10C6.70017 22 5.05025 22 4.02513 20.9749C3 19.9497 3 18.2998 3 15V11C3 9.11438 3 8.17157 3.58579 7.58579C4.17157 7 5.11438 7 7 7H15C16.8856 7 17.8284 7 18.4142 7.58579C19 8.17157 19 9.11438 19 11V14"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                        <path opacity="0.4" d="M15 9.5C15 5.63401 13.2091 2 11 2C8.79086 2 7 5.63401 7 9.5"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                        <path opacity="0.4" d="M16 17L21 22M16 22L21 17" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </svg>
                </span>
                <span class="dashboard-widget__title">@lang('Canceled Orders')</span>
            </div>
            <div class="dashboard-widget__body">
                <h3 class="dashboard-widget__number">{{ $widgets['order_cancelled'] }}</h3>
            </div>
        </a>
    </div>
    <div class="col-xxl-4 col-sm-6 col-xsm-6">
        <a href="{{ route('user.order.unpaid') }}" class="dashboard-widget unpaid-order">
            <span class="dashboard-widget__shape">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 25 24"
                    fill="none" color="currentColor">
                    <path opacity="0.4" d="M5.25 5L19.25 19" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                    </path>
                    <path
                        d="M22.25 12C22.25 6.47715 17.7728 2 12.25 2C6.72715 2 2.25 6.47715 2.25 12C2.25 17.5228 6.72715 22 12.25 22C17.7728 22 22.25 17.5228 22.25 12Z"
                        stroke="currentColor" stroke-width="2"></path>
                </svg>
            </span>
            <div class="dashboard-widget__top">
                <span class="dashboard-widget__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 25 24"
                        fill="none" color="currentColor">
                        <path opacity="0.4" d="M5.25 5L19.25 19" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                        </path>
                        <path
                            d="M22.25 12C22.25 6.47715 17.7728 2 12.25 2C6.72715 2 2.25 6.47715 2.25 12C2.25 17.5228 6.72715 22 12.25 22C17.7728 22 22.25 17.5228 22.25 12Z"
                            stroke="currentColor" stroke-width="2"></path>
                    </svg>
                </span>
                <span class="dashboard-widget__title">@lang('Unpaid Orders')</span>
            </div>
            <div class="dashboard-widget__body">
                <h3 class="dashboard-widget__number">{{ $widgets['order_unpaid'] }}</h3>
            </div>
        </a>
    </div>
</div>
