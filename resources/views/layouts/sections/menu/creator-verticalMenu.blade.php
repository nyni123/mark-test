<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <div class="app-brand demo bg-white">
        <a href="{{ url('/creator/dashboard') }}" class="app-brand-link testing6">
            <img src="{{ asset('assets/img/logo/logo1.webp') }}" width="200px" alt="">
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="mdi menu-toggle-icon d-xl-block align-middle mdi-20px"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    
        <ul class="menu-inner py-1 ps ps--active-y bg-white py-4">

            <li class="menu-item {{ Request::routeIs('creator.dashboard') ? 'active' : '' }}">
                <a href="{{ route('creator.dashboard') }}" class="menu-link waves-effect">
                    <i class="menu-icon tf-icons mdi mdi-home-outline"></i>
                    <div>Dashboard</div>
                </a>
            </li>

            <li class="menu-item {{ Request::routeIs('creator.chat') ? 'active' : '' }}">
                <a href="{{ route('creator.chat') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-chat"></i>
                    <div>Chat Room</div>
                </a>
            </li>

            @if(Auth::guard('campaigns_users')->user()->id == session()->get('main_creator')->id)
            <li class="menu-item {{ Request::routeIs('creator.users.index') ? 'active' : '' }}">
                <a href="{{ route('creator.users.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-account-multiple"></i>
                    <div>Users</div>
                </a>
            </li>
            @endif

        </ul>
</aside>
