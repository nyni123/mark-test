<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/webp" sizes="32x32" href="{{ asset('assets/img/logo/cropped-CreatorPilotIconTransparent-32x32.webp') }}" />

    @extends('layouts/commonMaster')

    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>

    @include('layouts.sections.scripts.general-notifications')
    
</head>
<body>
@php
/* Display elements */
$contentNavbar = true;
$containerNav = ($containerNav ?? 'container-l');
$isNavbar = ($isNavbar ?? true);
$isMenu = ($isMenu ?? true);
$isFlex = ($isFlex ?? false);
$isFooter = ($isFooter ?? true);

/* HTML Classes */
$navbarDetached = 'navbar-detached';

/* Content classes */
$container = ($container ?? 'container-xxl');

@endphp

@section('layoutContent')
<div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">
  <div class="layout-container">

    @if ($isMenu)
      
      @if(Auth::guard('web')->check())
      @include('layouts/sections/menu/verticalMenu')
      @endif

      @if(Auth::guard('campaigns_users')->check())
      @include('layouts/sections/menu/creator-verticalMenu')
      @endif
    @endif


    <!-- Layout page -->
    <div class="layout-page">
      <!-- BEGIN: Navbar-->
      @if ($isNavbar)
      @include('layouts/sections/navbar/navbar')
      @endif
      <!-- END: Navbar-->


      <!-- Content wrapper -->
      <div class="content-wrapper">

        <!-- Content -->
        @if ($isFlex)
        <div class="{{$container}} d-flex align-items-stretch flex-grow-1 p-0 w-100">
          @else
          <div class="{{$container}} flex-grow-1 container-p-y campaign-style" style="margin-top: 70px;">
            @endif

            @yield('content')

          </div>
          <!-- / Content -->

          <!-- Footer -->
          @if ($isFooter)
          @include('layouts/sections/footer/footer')
          @endif
          <!-- / Footer -->
          <div class="content-backdrop fade"></div>
        </div>
        <!--/ Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    @if ($isMenu)
    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
    @endif
    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>
  </div>
  <!-- / Layout wrapper -->
  @endsection

    <!-- Scripts -->
    @yield('vendor-script')
    @stack('page-script')
</body>
</html>
