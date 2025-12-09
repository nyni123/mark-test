@php
$containerNav = $containerNav ?? 'container-fluid';
$navbarDetached = ($navbarDetached ?? '');

@endphp

<!-- Navbar -->
@if(isset($navbarDetached) && $navbarDetached == 'navbar-detached')
<nav class="layout-navbar {{$containerNav}} navbar navbar-expand-xl {{$navbarDetached}} align-items-center bg-white" id="layout-navbar" style="position: fixed; height: 80px;">
  @endif
  @if(isset($navbarDetached) && $navbarDetached == '')
  <nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">

    <div class="{{$containerNav}}">
      @endif

      <!--  Brand demo (display only for navbar-full and hide on below xl) -->
      @if(isset($navbarFull))
      <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4 bg-white">
        <a href="{{url('/')}}" class="app-brand-link gap-2">
          <span class="app-brand-logo demo bg-white">
            @include('_partials.macros',["height"=>20])
          </span>
          <span class="app-brand-text demo menu-text fw-semibold ms-1">{{config('variables.templateName')}}</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
          <i class="mdi menu-toggle-icon d-xl-block align-middle mdi-20px"></i>
        </a>
      </div>
      @endif

      <!-- ! Not required for layout-without-menu -->
      @if(!isset($navbarHideToggle))
      <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0{{ isset($menuHorizontal) ? ' d-xl-none ' : '' }} {{ isset($contentNavbar) ?' d-xl-none ' : '' }}">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
          <i class="mdi mdi-menu mdi-24px"></i>
        </a>
      </div>
      @endif

      <!-- <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse"> -->
      <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse" style="position: absolute; right: 18rem; padding-right: 1rem;">

        <!-- Search -->
        {{-- <div class="navbar-nav align-items-center">
          <div class="nav-item d-flex align-items-center">
            <i class="mdi mdi-magnify mdi-24px lh-0"></i>
            <input type="text" class="form-control border-0 shadow-none bg-body" placeholder="Search..." aria-label="Search...">
          </div>
        </div> --}}
        <!-- /Search -->
        <ul class="navbar-nav flex-row align-items-center ms-auto">

          <!-- Place this tag where you want the button to render. -->
          <!-- <li class="nav-item lh-1 me-3">
            <a class="github-button" href="https://github.com/themeselection/materio-bootstrap-html-laravel-admin-template-free" data-icon="octicon-star" data-size="large" data-show-count="true" aria-label="Star themeselection/materio-bootstrap-html-laravel-admin-template-free on GitHub">Star</a>
          </li> -->
          @if(Auth::guard('web')->check())
            <li class="nav-item lh-1 me-3">
              <a href="{{ route('chat.index') }}" class="btn btn-white">
                <i class="mdi mdi-bell-outline"></i>
                <span id="totalUnreadBadge" class="badge bg-danger rounded-pill" style="display: none;">0</span>
              </a>
            </li>
          @endif

          @if(Auth::guard('campaigns_users')->check())
              <li class="nav-item lh-1 me-3">
              <a href="{{ route('creator.chat') }}" class="btn">
                <i class="mdi mdi-bell-outline"></i>
                <span id="totalUnreadBadgeForCreator" class="badge bg-danger rounded-pill" style="display: none;">0</span>
              </a>
            </li>
          @endif

          

          <!-- User -->
          <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
              <div class="avatar avatar-online">
                @if (auth()->user()->profile == !null)
                        <img src="{{url('/storage',auth()->user()->profile)}}" alt class="w-px-40 h-auto rounded-circle">
                        @else
                        <img src="{{ asset('assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle">
                        @endif
              </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end mt-3 py-2">
              <li>
                <a class="dropdown-item pb-2 mb-1" href="javascript:void(0);">
                  <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-2 pe-1">
                      <div class="avatar avatar-online">
                        @if (auth()->user()->profile == !null)
                        <img src="{{url('/storage',auth()->user()->profile)}}" alt class="w-px-40 h-auto rounded-circle">
                        @else
                            <img src="{{ asset('assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle">
                        @endif
                      </div>
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="mb-0">{{auth()->user()->name}}</h6>
                      <small class="text-muted">Admin</small>
                    </div>
                  </div>
                </a>
              </li>
              <li>
                <div class="dropdown-divider my-1"></div>
              </li>
              @if(Auth::guard('web')->check())
                <li>
                  <a class="dropdown-item" href="{{route('pages-account-settings-account')}}">
                    <i class="mdi mdi-account-outline me-1 mdi-20px"></i>
                    <span class="align-middle">My Profile</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="javascript:void(0);">
                    <i class='mdi mdi-cog-outline me-1 mdi-20px'></i>
                    <span class="align-middle">Settings</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="javascript:void(0);" 
                    onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                    <i class='mdi mdi-power me-1 mdi-20px'></i>
                    <span class="align-middle">Logout</span>
                  </a>
                  <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                </li>
              @elseif(Auth::guard('campaigns_users')->check())
                <li>
                  <a class="dropdown-item" href="javascript:void(0);" 
                    onclick="event.preventDefault(); document.getElementById('creator-logout-form').submit();">
                    <i class='mdi mdi-power me-1 mdi-20px'></i>
                    <span class="align-middle">Logout</span>
                  </a>
                  <form id="creator-logout-form" action="{{ route('creator.logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                </li>
              @endif
            </ul>
          </li>
          <!--/ User -->
        </ul>
      </div>

      @if(!isset($navbarDetached))
    </div>
    @endif
  </nav>
  <!-- / Navbar -->
