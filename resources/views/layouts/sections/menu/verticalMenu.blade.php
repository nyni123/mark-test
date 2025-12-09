<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <!-- ! Hide app brand if navbar-full -->
    <div class="app-brand demo bg-white">
        <a href="{{ url('/') }}" class="app-brand-link">
            <img src="{{ asset('assets/img/logo/logo1.webp') }}" width="200px" alt="">
            {{-- <span class="app-brand-logo demo me-1">
      @include('_partials.macros',["height"=>20])
    </span> --}}
            {{-- <span class="app-brand-text demo menu-text fw-semibold ms-2">{{config('variables.templateName')}}</span>
          --}}
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="mdi menu-toggle-icon d-xl-block align-middle mdi-20px"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>
    @if (url()->current() == url('/template'))

        <ul class="menu-inner py-1">
            @foreach ($menuData[0]->menu as $menu)
                {{-- adding active and open class if child is active --}}

                {{-- menu headers --}}
                @if (isset($menu->menuHeader))
                    <li class="menu-header fw-medium mt-4">
                        <span class="menu-header-text">{{ __($menu->menuHeader) }}</span>
                    </li>
                @else
                    {{-- active menu method --}}
                    @php
                        $activeClass = null;
                        $currentRouteName = Route::currentRouteName();

                        if ($currentRouteName === $menu->slug) {
                            $activeClass = 'active';
                        } elseif (isset($menu->submenu)) {
                            if (gettype($menu->slug) === 'array') {
                                foreach ($menu->slug as $slug) {
                                    if (
                                        str_contains($currentRouteName, $slug) and
                                        strpos($currentRouteName, $slug) === 0
                                    ) {
                                        $activeClass = 'active open';
                                    }
                                }
                            } else {
                                if (
                                    str_contains($currentRouteName, $menu->slug) and
                                    strpos($currentRouteName, $menu->slug) === 0
                                ) {
                                    $activeClass = 'active open';
                                }
                            }
                        }
                    @endphp

                    {{-- main menu --}}
                    <li class="menu-item {{ $activeClass }}">
                        <a href="{{ isset($menu->url) ? url($menu->url) : 'javascript:void(0);' }}"
                            class="{{ isset($menu->submenu) ? 'menu-link menu-toggle' : 'menu-link' }}"
                            @if (isset($menu->target) and !empty($menu->target)) target="_blank" @endif>
                            @isset($menu->icon)
                                <i class="{{ $menu->icon }}"></i>
                            @endisset
                            <div>{{ isset($menu->name) ? __($menu->name) : '' }}</div>
                            @isset($menu->badge)
                                <div class="badge bg-{{ $menu->badge[0] }} rounded-pill ms-auto">{{ $menu->badge[1] }}</div>
                            @endisset
                        </a>

                        {{-- submenu --}}
                        @isset($menu->submenu)
                            @include('layouts.sections.menu.submenu', ['menu' => $menu->submenu])
                        @endisset
                    </li>
                @endif
            @endforeach
        </ul>
    @else
        <ul class="menu-inner py-4 ps ps--active-y bg-white">

            <li class="menu-item {{ Request::routeIs('dashboard') ? 'active open' : '' }}">
                <a href="{{ route('dashboard') }}" class="menu-link waves-effect">
                    <i class="menu-icon tf-icons mdi mdi-home-outline"></i>
                    <div>Dashboards</div>
                </a>
            </li>

            @if(session()->has('main_user') && session()->get('main_user') && session()->get('main_user')->id == Auth::user()->id)
            <li class="menu-item {{ Request::routeIs('users.index', 'users.add', 'users.edit') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-account-multiple"></i>
                    <div>Users</div>
                </a>
            </li>
            @endif
            <li
                class="menu-item {{ Request::routeIs('campaigns.index', 'campaigns.add', 'campaigns.edit') ? 'active' : '' }}">
                <a href="{{ route('campaigns.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-message-outline"></i>
                    <div>Campaigns</div>

                </a>
            </li>

            <li class="menu-item {{ Request::routeIs('saved_creators.index') ? 'active' : '' }}">
                <a href="{{ route('saved_creators.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-bookmark"></i>
                    <div>Saved Creators </div>

                </a>


            </li>

            <li class="menu-item {{ Request::routeIs('chat.index') ? 'active' : '' }}">
                <a href="{{ route('chat.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons mdi mdi-chat"></i>
                    <div>Chat Room</div>
                </a>
            </li>




            <!-- <li class="menu-item ">
          <a href="https://themeselection.com/demo/materio-bootstrap-html-admin-template/documentation/laravel-introduction.html"
              class="menu-link">
              <i class="menu-icon tf-icons mdi mdi-file-document-multiple-outline"></i>
              <div>Documentation</div>
          </a>
      </li> -->

        </ul>
    @endif



</aside>
