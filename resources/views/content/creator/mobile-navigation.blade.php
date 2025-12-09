<div class="mobile-bottom-nav">
        <a href="{{ route('creator.dashboard') }}" class="mobile-bottom-nav-item {{ request()->routeIs('creator.dashboard') ? 'active' : '' }}">
            <i class="mdi mdi-view-dashboard-outline"></i>
            <span>{{ __('Dashboard') }}</span>
        </a>
        <a href="{{ route('creator.deliverables') }}" class="mobile-bottom-nav-item {{ request()->routeIs('creator.deliverables*') ? 'active' : '' }}">
            <i class="mdi mdi-package-variant-closed"></i>
            <span>{{ __('Deliverables') }}</span>
        </a>
        <a href="{{ route('creator.chat') }}" class="mobile-bottom-nav-item {{ request()->routeIs('creator.chat*') ? 'active' : '' }}">
            <i class="mdi mdi-message-outline"></i>
            <span>{{ __('Messages') }}</span>
            
        </a>
        <a href="" class="mobile-bottom-nav-item">
            <i class="mdi mdi-account-outline"></i>
            <span>{{ __('Profile') }}</span>
        </a>
    </div>

    <style>
    .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1000;
        background: white;
        display: flex;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        padding: 12px 0 8px;
        border-top: 1px solid rgba(0,0,0,0.05);
    }
    
    .mobile-bottom-nav-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 4px 0;
        color: #697a8d;
        font-size: 0.7rem;
        text-decoration: none;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .mobile-bottom-nav-item.active {
        color: #696cff;
    }
    
    .mobile-bottom-nav-item i {
        font-size: 1.3rem;
        margin-bottom: 4px;
    }
    </style>