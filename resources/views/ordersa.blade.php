<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Add Vendor</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- plugins:css -->
  <link rel="stylesheet" href="../../assets/vendors/feather/feather.css">
  <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">

  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>
<style>
  label.required::after {
    content: " *";
    color: red;
    font-weight: bold;
  }
</style>

<body>
  <div class="container-scroller">

    @include('partials.navbar')

    <div class="container-fluid page-body-wrapper">
      @include('partials.sidebar')

      <div class="main-panel">
        <div class="content-wrapper">

          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">

                  <h4 class="card-title">Add Booking</h4>

                  <form id="bookingForm" class="forms-sample">
                    @csrf

                    <div class="row">

                      <!-- Origin -->
                      <h5 class="mt-3">Pickup Details</h5>

                      <div class="row">
                        <div class="col-md-6 form-group">
                          <label class="required">Pickup location</label>
                          <select name="pickup_city" class="form-control form-control-sm" required>
                            <option value="">Select Pickup</option>

                            @foreach($locations as $loc)
                            <option value="{{ $loc['id'] }}">
                              {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                            </option>
                            @endforeach

                          </select>
                        </div>
                        <div class="col-md-6 form-group">
                          <label class="required">Pickup City</label>
                          <select name="pickup_city" class="form-control form-control-sm" required>
                            <option value="">Select Pickup</option>

                            @foreach($locations as $loc)
                            <option value="{{ $loc['id'] }}">
                              {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                            </option>
                            @endforeach

                          </select>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Pickup Address</label>
                          <input type="text" name="pickup_address" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6 form-group">
                          <label>Pickup Home / Company</label>
                          <input type="text" name="pickup_home" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Sender Name</label>
                          <input type="text" name="pickup_sender_name" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Mobile Number</label>
                          <input type="text" name="pickup_mobile" class="form-control form-control-sm" required>
                        </div>

                      </div>

                      <!-- Destination -->

                      <h5 class="mt-4">Drop Details</h5>

                      <div class="row">
                        <div class="col-md-6 form-group">
                          <label class="required">Drop Location</label>
                          <select name="drop_city" class="form-control form-control-sm" required>
                            <option value="">Select Drop Location</option>

                            @foreach($locations as $loc)
                            <option value="{{ $loc['id'] }}">
                              {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                            </option>
                            @endforeach

                          </select>
                        </div>
                        <div class="col-md-6 form-group">
                          <label class="required">Drop City</label>
                          <select name="drop_city" class="form-control form-control-sm" required>
                            <option value="">Select Drop Location</option>

                            @foreach($locations as $loc)
                            <option value="{{ $loc['id'] }}">
                              {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                            </option>
                            @endforeach

                          </select>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Drop Address</label>
                          <input type="text" name="drop_address" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6 form-group">
                          <label>Drop Home / Company</label>
                          <input type="text" name="drop_home" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Receiver Name</label>
                          <input type="text" name="drop_sender_name" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Receiver Mobile</label>
                          <input type="text" name="drop_mobile" class="form-control form-control-sm" required>
                        </div>

                      </div>
                      <h5 class="mt-4">Material Details</h5>

                      <div class="row">

                        <div class="col-md-6 form-group">
                          <label class="required">Material Type</label>
                          <input type="text" name="material_type" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Material Weight / Qty</label>
                          <input type="text" name="material_to" class="form-control form-control-sm" required>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Pincode</label>
                          <input type="text" name="pincode" class="form-control form-control-sm" required>
                        </div>

                      </div>
                      <!-- Vendor -->
                      <h5 class="mt-4">Transport Details</h5>

                      <div class="row">

                        <div class="col-md-6 form-group">
                          <label class="required">Vendor</label>
                          <select class="form-control form-control-sm" name="vendor_id" id="vendor" required>
                            <option value="">Select Vendor</option>
                          </select>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Vehicle</label>
                          <select class="form-control form-control-sm" name="vehicle_id" id="vehicle" required>
                            <option value="">Select Vehicle</option>
                          </select>
                        </div>

                        <div class="col-md-6 form-group">
                          <label class="required">Price</label>
                          <input type="text" class="form-control form-control-sm" name="price" required>
                        </div>

                      </div>

                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Submit</button>
                    <button type="reset" class="btn btn-light mt-3">Cancel</button>

                  </form>

                </div>
              </div>
            </div>
          </div>

        </div>

        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted">Copyright © 2023 BootstrapDash</span>
          </div>
        </footer>

      </div>
    </div>
  </div>

  <!-- scripts -->
  <script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="../../assets/js/off-canvas.js"></script>
  <script src="../../assets/js/template.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {

      loadLocations();
      loadVendors();

      document.getElementById('vendor').addEventListener('change', function() {
        loadVehiclesByVendor(this.value);
      });

      document.getElementById('bookingForm').addEventListener('submit', submitBooking);

    });


    /* ---------- LOAD ORIGIN & DESTINATION ---------- */

    async function loadLocations() {

      try {

        const response = await fetch('http://172.232.122.198:5000/api/states/dropdown');
        const result = await response.json();

        const origin = document.getElementById('origin');
        const destination = document.getElementById('destination');

        origin.innerHTML = '<option value="">Select Origin</option>';
        destination.innerHTML = '<option value="">Select Destination</option>';

        result.data.forEach(item => {

          origin.innerHTML += `
        <option value="${item.id}">
          ${item.city_name}
        </option>
      `;

          destination.innerHTML += `
        <option value="${item.id}">
          ${item.city_name}
        </option>
      `;

        });

      } catch (error) {
        console.error("Location API Error:", error);
      }

    }


    /* ---------- LOAD VENDORS (FIXED) ---------- */


    async function loadVendors() {

      const res = await fetch('http://172.232.122.198:5000/api/getvendors');
      const result = await res.json();

      const vendor = document.getElementById('vendor');
      vendor.innerHTML = '<option value="">Select Vendor</option>';

      result.data.forEach(v => {
        vendor.innerHTML += `
      <option value="${v.vendor_id}">
        ${v.vendor_name}
      </option>`;
      });
    }



    /* ---------- LOAD VEHICLES BY VENDOR (FIXED) ---------- */


    async function loadVehiclesByVendor(vendorCode) {

      const vehicle = document.getElementById('vehicle');
      vehicle.innerHTML = '<option value="">Select Vehicle</option>';

      if (!vendorCode) return;

      const res = await fetch('http://172.232.122.198:5000/api/getvehicles');
      const result = await res.json();

      const filtered = result.data.filter(v => v.vendor_id === vendorCode);

      filtered.forEach(v => {
        vehicle.innerHTML += `
      <option value="${v.vehicle_id}">
        ${v.vehicle_number}
      </option>`;
      });
    }



    /* ---------- SUBMIT BOOKING ---------- */

    async function submitBooking(e) {

      e.preventDefault();

      const formData = new FormData(e.target);

      try {

        const response = await fetch('{{ route("bstore") }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
          },
          body: formData
        });

        const result = await response.json();

        if (!response.ok) {
          alert(result.message || 'Something went wrong');
          return;
        }

        alert('Booking created successfully');
        e.target.reset();

      } catch (err) {
        console.error(err);
        alert('Server error');
      }

    }
  </script>




</body>

</html>