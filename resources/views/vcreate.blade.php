<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Skydash Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../assets/vendors/feather/feather.css">
  <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="../../assets/vendors/select2/select2.min.css">
  <link rel="stylesheet" href="../../assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../../assets/css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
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

            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Vehicle</h4>
                  <p class="card-description"> </p>
                  <form id="vehicleForm" class="forms-sample" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                      <label>Vendor</label>

                      <select name="vendor_id" class="form-control form-control-sm" required>
                        <option value="">Select Vendor</option>

                        @foreach($vendors as $vendor)
                        <option value="{{ $vendor['vendor_id'] }}">
                          {{ $vendor['vendor_name'] }}
                        </option>
                        @endforeach

                      </select>
                    </div>


                    <div class="form-group">
                      <label>Vehicle Number</label>
                      <input type="text" class="form-control form-control-sm" name="vehicle_number" required>
                    </div>

                    <div class="form-group">
                      <label>Vehicle Type</label>
                      <input type="text" class="form-control form-control-sm" name="vehicle_type" required>
                    </div>

                    <div class="form-group">
                      <label>Tracking Link</label>
                      <input type="text" class="form-control form-control-sm" name="tracking_link">
                    </div>

                    <div class="form-group">
                      <label>RC Document</label>
                      <input type="file" class="form-control form-control-sm" name="rc_document">
                    </div>

                    <div class="form-group">
                      <label>Insurance Document</label>
                      <input type="file" class="form-control form-control-sm" name="insurance_document">
                    </div>

                    <div class="form-group">
                      <label>Fitness Document</label>
                      <input type="file" class="form-control form-control-sm" name="fitness_document">
                    </div>

                    <button type="submit" class="btn btn-primary me-2">Submit</button>
                    <button type="reset" class="btn btn-light">Cancel</button>

                  </form>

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
  <script src="../../assets/vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <script src="../../assets/vendors/select2/select2.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../assets/js/off-canvas.js"></script>
  <script src="../../assets/js/template.js"></script>
  <script src="../../assets/js/settings.js"></script>
  <script src="../../assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="../../assets/js/file-upload.js"></script>
  <script src="../../assets/js/typeahead.js"></script>
  <script src="../../assets/js/select2.js"></script>
  <!-- End custom js for this page-->
</body>
<script>
  document.getElementById('vehicleForm').addEventListener('submit', async function(e) {

    e.preventDefault();

    const formData = new FormData(this);

    try {

      const response = await fetch('{{ route("vehicle.vstore") }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content')
        },
        body: formData
      });

      const result = await response.json();

      if (!response.ok) {
        alert('Error: ' + (result.message || 'Something went wrong'));
        return;
      }

      alert('Vehicle added successfully ✅');
      this.reset();

    } catch (error) {
      console.error(error);
      alert('Server / Network error');
    }

  });
</script>

</html>