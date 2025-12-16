<!-- Page header starts -->
<div class="page-header">

    <div class="toggle-sidebar" id="toggle-sidebar"><i class="bi bi-list"></i></div>

    <!-- Breadcrumb start -->
    <ol class="breadcrumb">
        @if($page === 'Billing')
        <li class="breadcrumb-item">
            <i class="bi bi-receipt"></i>
            <a href="{{ route('home') }}">{{ $page }}</a>
        </li>
        @elseif($page === 'Billing Statement')
        <li class="breadcrumb-item">
            <i class="bi bi-receipt"></i>
            <a href="{{ route('home') }}">Billing</a>
        </li>
        <li class="breadcrumb-item breadcrumb-active" aria-current="page">{{ $page }}</li>
        @elseif($page === 'Payment History')
        <li class="breadcrumb-item">
            <i class="bi bi-receipt"></i>
            <a href="{{ route('home') }}">Billing</a>
        </li>
        <li class="breadcrumb-item breadcrumb-active" aria-current="page">{{ $page }}</li>
        @elseif($page === 'My Account')
        <li class="breadcrumb-item">
            <i class="bi bi-receipt"></i>
            <a href="{{ route('home') }}">Billing</a>
        </li>
        <li class="breadcrumb-item breadcrumb-active" aria-current="page">{{ $page }}</li>
        @endif
    </ol>
    <!-- Breadcrumb end -->

    <!-- Header actions ccontainer start -->
    <div class="header-actions-container">


        <!-- Header actions start -->
        <ul class="header-actions">
            <li class="dropdown">
                <a href="#" id="userSettings" class="user-settings" data-toggle="dropdown" aria-haspopup="true">
                    <span class="user-name d-none d-md-block">@auth {{ Auth::user()->username }} @endauth</span>
                    <span class="avatar">
                        @auth
                        @if(Auth::user()->profile == null)
                        <img src="{{ asset('noprofile.png') }}" alt="No Profile Image">
                        @else
                        <img src="{{ asset(Auth::user()->profile) }}" alt="User Profile Image">
                        @endif
                        @endauth
                        <span class="status online"></span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userSettings">
                    <div class="header-profile-actions">
                        <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"> {{ __('Logout')
                            }} </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </li>
        </ul>
        <!-- Header actions end -->

    </div>
    <!-- Header actions ccontainer end -->

</div>

<!-- Page header ends -->
