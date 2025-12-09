@php
$containerNav = $containerNav ?? 'container-fluid';
$navbarDetached = ($navbarDetached ?? '');

@endphp

<style>
  .notification-indicator {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
    background-color: red;
    top: 11px;
    position: absolute;
    top: 5px;
    right: -3px;
    display: none;
  }
</style>
<!-- Navbar -->
@if(isset($navbarDetached) && $navbarDetached == 'navbar-detached')
<nav class="layout-navbar {{$containerNav}} navbar navbar-expand-xl {{$navbarDetached}} align-items-center bg-white" id="layout-navbar" style="position: fixed; height: 80px; border-bottom-left-radius: 0px; border-bottom-right-radius: 0px;">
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
          @if(Auth::guard('web')->check() || Auth::guard('campaigns_users')->check())
            <li class="nav-item lh-1 me-3 dropdown">
              <a class="nav-link dropdown-toggle hide-arrow position-relative" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                <i class="mdi mdi-bell-outline fs-4"></i>
                
                @if(Auth::guard('web')->check())
                  <span id="adminNotificationIndicator" class="notification-indicator"> </span>
                @elseif(Auth::guard('campaigns_users')->check())
                  <span id="creatorNotificationIndicator" class="notification-indicator"> </span>
                @endif
              </a>

              <ul class="dropdown-menu dropdown-menu-end py-0 shadow-lg top-navbar-dropdown" style="width: 350px;">
                <li class="dropdown-menu-header border-bottom">
                  <div class="dropdown-header d-flex align-items-center py-3 px-3">
                    <h6 class="mb-0 me-auto">Notifications</h6>
                    <div class="d-flex align-items-center">
                      @if(Auth::guard('web')->check())
                        <span class="badge rounded-pill bg-primary me-2"><span id="totalUnreadBadge">0</span> New</span>
                        <a href="javascript:void(0)" class="btn btn-text-secondary rounded-pill btn-icon mark-all-read waves-effect waves-light">
                          <i class="mdi mdi-email-check"></i>
                        </a>
                      @elseif(Auth::guard('campaigns_users')->check())
                        <span class="badge rounded-pill bg-primary me-2"><span id="totalUnreadBadgeForCreator">0</span> New</span>
                        <a href="javascript:void(0)" class="btn btn-text-secondary rounded-pill btn-icon mark-all-read waves-effect waves-light">
                          <i class="mdi mdi-email-check"></i>
                        </a>
                      @endif
                    </div>
                  </div>
                </li>
                <li class="dropdown-notifications-list" style="max-height: 350px; overflow-y: auto;">
                  @if(Auth::guard('web')->check())
                    <ul class="list-group list-group-flush" id="adminNotificationsList">
                      <!-- Notifications will be dynamically inserted here -->
                    </ul>
                  @elseif(Auth::guard('campaigns_users')->check())
                    <ul class="list-group list-group-flush" id="notificationsList">
                      <!-- Notifications will be dynamically inserted here -->
                    </ul>
                  @endif
                </li>
                <li class="border-top">
                  <div class="d-grid p-3">
                    @if(Auth::guard('web')->check())
                      <a id="admin-view-all-notifications" class="btn btn-primary btn-sm waves-effect waves-light" href="{{ route('notifications.index') }}">
                        View All Notifications
                      </a>
                    @elseif(Auth::guard('campaigns_users')->check())
                      <a id="creator-view-all-notifications" class="btn btn-primary btn-sm waves-effect waves-light" href="{{ route('notifications.index') }}">
                        View All Notifications
                      </a>
                    @endif
                  </div>
                </li>
              </ul>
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
            <ul class="dropdown-menu dropdown-menu-end top-navbar-dropdown">
              <li>
                <a class="dropdown-item" href="javascript:void(0);">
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
                      @if(Auth::guard('web')->check())
                        <h6 class="mb-0">{{session()->get('main_user') ? session()->get('main_user')->name : Auth::guard('web')->user()->name}}</h6>
                        <small class="text-muted">Admin</small>
                      @elseif(Auth::guard('campaigns_users')->check())
                        <h6 class="mb-0">{{session()->get('main_creator') ? session()->get('main_creator')->name : Auth::guard('campaigns_users')->user()->name}}</h6>
                        <small class="text-muted">Creator</small>
                      @endif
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
                  <a class="dropdown-item" href="{{route('settings.index')}}">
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
