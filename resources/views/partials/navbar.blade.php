<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <a class="navbar-brand brand-logo me-5" href="{{ url('/home') }}">
            <img src="{{ asset('assets/images/logo_bbg_trans.png') }}" class="me-2" alt="logo">
        </a>
        <a class="navbar-brand brand-logo-mini" href="{{ url('/home') }}">
            <img src="{{ asset('assets/images/logo-mini.svg') }}" alt="logo">
        </a>
    </div>

    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="icon-menu"></span>
        </button>

        <!-- <ul class="navbar-nav mr-lg-2">
            <li class="nav-item nav-search d-none d-lg-block">
                <div class="input-group">
                    <span class="input-group-text"><i class="icon-search"></i></span>
                    <input type="text" class="form-control" placeholder="Search now">
                </div>
            </li>
        </ul> -->

        <ul class="navbar-nav navbar-nav-right">

            {{-- Notifications --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="icon-bell"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown">
                    <p class="dropdown-header">Notifications</p>
                    <a class="dropdown-item">Application Error</a>
                    <a class="dropdown-item">Settings</a>
                    <a class="dropdown-item">New user registration</a>
                </div>
            </li>

            {{-- Profile --}}
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" id="profileDropdown">

                    <img src="{{ asset('assets/images/faces/face28.jpg') }}" alt="profile">
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown">
                    <form method="POST" action="{{ route('logout') }}" class="dropdown-item p-0 m-0">
                        @csrf
                        <button type="submit" class="btn btn-link dropdown-item">
                            <i class="ti-power-off text-primary"></i> Logout
                        </button>
                    </form>


                </div>
            </li>

        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none">
            <span class="icon-menu"></span>
        </button>
    </div>
</nav>