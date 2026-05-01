<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Home</title>
    <!-- plugins:css -->
    <!-- <link rel="stylesheet" href="../../assets/vendors/feather/feather.css"> -->
    <!-- <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css"> -->
    <!-- <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css"> -->
    <!-- <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css"> -->
    <!-- <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css"> -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">

    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- <link rel="stylesheet" href="../../assets/css/style.css"> -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <!-- endinject -->
    <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>
<style>
    .hero {
        position: relative;
        width: 100%;
        height: 650px;
        overflow: hidden;
        color: white;
    }

    .hero-bg img {
        position: absolute;
        width: 98%;
        height: 100%;
        object-fit: cover;
    }

    .overlay {
        position: absolute;
        width: 98%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        padding: 80px 40px;
    }

    .hero-main {
        display: flex;
        justify-content: space-between;
        margin-top: 60px;
    }

    .hero-column {
        width: 45%;
    }

    .hero-label {
        background: #ff6a00;
        display: inline-block;
        padding: 6px 12px;
        margin-bottom: 15px;
        font-size: 14px;
    }

    .hero-logo {
        width: 150px;
        margin-bottom: 10px;
    }

    .hero-description {
        max-width: 600px;
        margin: auto;
    }

    .hero h1 {
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .hero p {
        font-size: 16px;
    }

    .hero-quote-btn {
        margin-top: 20px;
    }
</style>

<body>
    <div class="container-scroller">
        <!-- partial:../../partials/_navbar.html -->
        {{-- Navbar --}}
        @include('partials.navbar')
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:../../partials/_sidebar.html -->
            {{-- Sidebar --}}
            @include('partials.sidebar')
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper p-0">

                    <header id="home" class="hero">
                        <div class="hero-bg">
                            <img src="https://images.unsplash.com/photo-1541423408854-5df732b6f6d1?q=80&w=2070&auto=format&fit=crop" alt="Background">
                            <div class="overlay"></div>
                        </div>

                        <div class="hero-content">

                            <div class="hero-intro text-center">
                                <img src="{{ asset('assets/images/logo_bbg_trans.png') }}" alt="Fraytx Logo" class="hero-logo">
                                <p class="hero-description">
                                    is a professionally managed logistics partner delivering tailored, cost-effective freight solutions across international and domestic markets.
                                </p>
                            </div>

                            <div class="hero-main">

                                <!-- Domestic -->
                                <div class="hero-column hero-column-domestic">
                                    <div class="hero-label">Domestic Truck</div>

                                    <h1>
                                        <span>Reliable Truck Booking</span><br>
                                        Made Simple
                                    </h1>

                                    <p>
                                        Join the businesses moving goods across India with Fraytx. Fast, secure, and transparent.
                                    </p>

                                    <!-- <button class="btn btn-primary hero-quote-btn">
                                        Get a Quick Estimate
                                    </button> -->
                                </div>


                                <!-- International -->
                                <div class="hero-column hero-column-international">

                                    <div class="hero-label">
                                        International Ocean / Air Freight
                                    </div>

                                    <h1>
                                        <span>Global Freight Forwarding</span>
                                    </h1>

                                    <p>
                                        FRAYTX offers global air freight & ocean freight solutions supported by strategic partnerships.
                                    </p>

                                    <!-- <button class="btn btn-primary hero-quote-btn">
                                        Get Contacted for Quote
                                    </button> -->

                                </div>

                            </div>

                        </div>
                    </header>

                </div>
                <!-- content-wrapper ends -->
                <!-- partial:../../partials/_footer.html -->
                <footer class="footer">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023. All rights reserved.</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"></span>
                    </div>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="../../assets/js/off-canvas.js"></script>
    <script src="../../assets/js/template.js"></script>
    <script src="../../assets/js/settings.js"></script>
    <script src="../../assets/js/todolist.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <!-- End custom js for this page-->
</body>

</html>