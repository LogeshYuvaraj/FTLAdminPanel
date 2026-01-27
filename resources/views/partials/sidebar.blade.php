<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">

        <li class="nav-item">
            <a class="nav-link" href="{{ url('/') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic">
                <i class="icon-layout menu-icon"></i>
                <span class="menu-title">Item Lists</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="#">Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="#customerlistoption">Customers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Drivers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">OutStation</a></li>

                </ul>
            </div>

        </li>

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

        {{-- MORE MENUS... replicate as needed --}}
    </ul>
</nav>