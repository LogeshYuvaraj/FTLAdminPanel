<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Pricing list</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../assets/vendors/feather/feather.css">
  <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../../assets/css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>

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
        <div class="content-wrapper">

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">

                <div class="card-body">

                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Pricing List</h4>

                    <a href="{{ url('/bcreate') }}" class="btn btn-primary btn-sm">
                      <i class="fa fa-plus"></i> Add Pricing
                    </a>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-bordered">

                      <thead>
                        <tr>
                          <th>S.No</th>
                          <th>Origin</th>
                          <th>Destination</th>
                          <th>Vendor</th>
                          <th>Vehicle</th>
                          <th>Price</th>
                        </tr>
                      </thead>

                      <tbody>

                        @forelse ($pricings as $index => $price)

                        <tr>
                          <td>{{ $index + 1 }}</td>

                          <td>
                            {{ $price['origin_city'] ?? $price['origin_id'] }}
                          </td>

                          <td>
                            {{ $price['destination_city'] ?? $price['destination_id'] }}
                          </td>

                          <td>
                            {{ $price['vendor_name'] ?? $price['vendor_id'] }}
                          </td>

                          <td>
                            {{ $price['vehicle_number'] ?? $price['vehicle_id'] }}
                          </td>

                          <td>
                            ₹ {{ $price['price'] ?? 0 }}
                          </td>

                        </tr>

                        @empty
                        <tr>
                          <td colspan="6" class="text-center text-muted">
                            No Pricing Data Found
                          </td>
                        </tr>
                        @endforelse

                      </tbody>

                    </table>
                  </div>

                </div>

              </div>
            </div>
          </div>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023. Premium All rights reserved.</span>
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