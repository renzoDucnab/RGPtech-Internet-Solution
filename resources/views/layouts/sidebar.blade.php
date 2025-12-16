<!-- Sidebar wrapper start -->

<nav class="sidebar-wrapper">

    <!-- Sidebar brand starts -->
    <div class="sidebar-brand">
        <a href="{{ url('/home') }}" class="logo">
            <img src="{{ asset('rgptech.png' ) }}" alt="Rgptech"  />
        </a>
    </div>
    <!-- Sidebar brand starts -->

    <!-- Sidebar menu starts -->
    <div class="sidebar-menu">
        <div class="sidebarMenuScroll">
            <ul>
                <li class="sidebar-dropdown {{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}">
                        <i class="bi bi-receipt"></i>
                        <span class="menu-text">Billing</span>
                    </a>
                </li>
                <li class="sidebar-dropdown {{ request()->routeIs('payment.history') ? 'active' : '' }}">
                    <a href="{{ route('payment.history') }}">
                        <i class="bi bi-credit-card-2-front"></i>
                        <span class="menu-text">Payment History</span>
                    </a>
                </li>
                <li class="sidebar-dropdown {{ request()->routeIs('my.account') ? 'active' : '' }}">
                    <a href="{{ route('my.account') }}">
                        <i class="bi bi-person-rolodex"></i>
                        <span class="menu-text">My Account</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>
    <!-- Sidebar menu ends -->

</nav>

<!-- Sidebar wrapper end -->
