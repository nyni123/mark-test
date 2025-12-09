<!DOCTYPE html>

<html class="light-style layout-menu-fixed" data-theme="theme-default" data-assets-path="{{ asset('/assets') . '/' }}" data-base-url="{{url('/')}}" data-framework="laravel" data-template="vertical-menu-laravel-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>@yield('title') | Creator Dashboard</title>
    <meta name="description" content="" />
    <meta name="keywords" content="">

    <!-- Canonical SEO -->
    <link rel="canonical" href="">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Include Styles -->
    @include('layouts/sections/styles')

    <!-- Include Scripts for customizer, helper, vendor -->
    @include('layouts/sections/scriptsIncludes')
    @include('layouts/sections/scripts/chat-notifications')

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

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
<body>
    <!-- Layout Content -->
    <div class="layout-wrapper layout-content-navbar {{ $isMenu ? '' : 'layout-without-menu' }}">
        <div class="layout-container">
            
        @include('layouts/sections/menu/creator-verticalMenu')
            
            <!-- Layout page -->
            <div class="layout-page">
                <!-- BEGIN: Navbar-->
                @include('layouts/sections/navbar/navbar')
                <!-- END: Navbar-->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y" style="margin-top: 70px;">
                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('layouts/sections/footer/footer')
                    <!-- / Footer -->
                    <div class="content-backdrop fade"></div>
                </div>
                <!--/ Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>
        
        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
        
        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Include Scripts -->
    @include('layouts/sections/scripts')

</body>
</html>