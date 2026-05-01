@php
$role = session('api_user.role_name');
@endphp
<style>
    /* Sidebar fixed */
    .sidebar {
        position: fixed;
        top: 70px;
        left: 0;
        height: calc(100vh - 70px);
        width: 250px;
        overflow-y: auto;
        transition: all 0.3s ease;
    }

    /* Main panel default */
    .main-panel {
        margin-left: 250px;
        transition: all 0.3s ease;
    }

    /* 🔥 When sidebar is collapsed */
    body.sidebar-icon-only .sidebar {
        width: 70px;
    }

    body.sidebar-icon-only .main-panel {
        margin-left: 70px;
    }
</style>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        {{-- Dashboard – all --}}
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/home') }}">
                <i class="ti-home menu-icon"></i>
                <span class="menu-title">Home</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/dashboard') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>


        {{-- Item Lists – all --}}
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic">
                <i class="icon-layout menu-icon"></i>
                <span class="menu-title">Item Lists</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="#">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Customers</a></li>
                    <!-- <li class="nav-item"><a class="nav-link" href="#">Drivers</a></li> -->
                    <li class="nav-item"><a class="nav-link" href="#">OutStation</a></li>
                </ul>
            </div>
        </li>


        {{-- Vendor & Vehicle – Admin, Sub Admin, Vendor --}}
        @if(in_array($role, ['Admin','Sub Admin','Vendor']))

        <li class="nav-item">
            <a class="nav-link" href="{{ url('/vendor') }}">
                <i class="icon-briefcase menu-icon"></i>
                <span class="menu-title">Vendor</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ url('/vehicle') }}">
                <i class="ti-truck menu-icon"></i>
                <span class="menu-title">Vehicle</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/pricing-list') }}">
                <i class="ti-calendar menu-icon"></i>
                <span class="menu-title">Pricing</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/orders') }}">
                <i class="ti-calendar menu-icon"></i>
                <span class="menu-title">Orders</span>
            </a>
        </li>

        @endif


        {{-- User – Admin only --}}
        @if($role === 'Admin')
        <li class="nav-item">
            <a class="nav-link" href="{{ url('/user') }}">
                <i class="ti-user menu-icon"></i>
                <span class="menu-title">User</span>
            </a>
        </li>
        @endif

    </ul>
</nav>