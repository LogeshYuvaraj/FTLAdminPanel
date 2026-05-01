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

                  <h4 class="card-title">Add Pricing</h4>

                  <form id="bookingForm" class="forms-sample">
                    @csrf

                    <div class="row">

                      <!-- Origin -->
                      <div class="col-md-6 form-group">
                        <label>Origin</label>

                        <select name="origin_id" id="origin" class="form-control form-control-sm" required>
                          <option value="">Select Origin</option>

                          @foreach($locations as $loc)
                          <option value="{{ $loc['id'] }}">
                            {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                          </option>
                          @endforeach

                        </select>

                      </div>

                      <!-- Destination -->

                      <div class="col-md-6 form-group">
                        <label>Destination</label>

                        <select name="destination_id" id="destination" class="form-control form-control-sm" required>
                          <option value="">Select Destination</option>

                          @foreach($locations as $loc)
                          <option value="{{ $loc['id'] }}">
                            {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                          </option>
                          @endforeach

                        </select>

                      </div>
                      <!-- Vendor -->
                      <div class="col-md-6 form-group">
                        <label class="required">Vendor</label>

                        <select name="vendor_id" id="vendor" class="form-control form-control-sm">

                          <option value="">Select Vendor</option>

                          @foreach($vendors as $v)

                          <option value="{{ $v['vendor_id'] }}">
                            {{ $v['vendor_name'] }}
                          </option>

                          @endforeach

                        </select>
                      </div>

                      <!-- Vehicle -->
                      <div class="col-md-6 form-group">
                        <label class="required">Vehicle</label>

                        <select name="vehicle_id" id="vehicle" class="form-control form-control-sm" required>

                          <option value="">Select Vehicle</option>

                        </select>

                      </div>

                      <!-- Price -->
                      <div class="col-md-6 form-group">
                        <label class="required">Price</label>
                        <input type="text" class="form-control form-control-sm" name="price" placeholder="Enter price" required>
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
    document.getElementById('bookingForm').addEventListener('submit', async function(e) {

      e.preventDefault();

      let formData = new FormData(this);

      try {
        let response = await fetch("{{ route('bstore') }}", {
          method: "POST",
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
          },
          body: formData
        });

        let result = await response.json();

        if (!response.ok) {
          alert(result.message || 'Something went wrong');
          return;
        }

        alert("✅ Pricing created successfully");
        this.reset();

        // reset vehicle dropdown
        document.getElementById("vehicle").innerHTML = '<option value="">Select Vehicle</option>';

      } catch (error) {
        console.error(error);
        alert("Server error");
      }

    });


    document.getElementById('vendor').addEventListener('change', function() {

      const vendorId = this.value;
      const vehicle = document.getElementById('vehicle');

      vehicle.innerHTML = '<option value="">Select Vehicle</option>';

      if (!vendorId) return;

      const filtered = vehicles.filter(v => v.vendor_id == vendorId);

      if (filtered.length === 0) {
        vehicle.innerHTML += '<option>No Vehicles Found</option>';
        return;
      }

      filtered.forEach(v => {
        vehicle.innerHTML += `
    <option value="${v.vehicle_id}">
      ${v.vehicle_number} (${v.vehicle_type})
    </option>`;
      });

    });

    /* ---------- SUBMIT BOOKING ---------- */
  </script>

  <script>
    let vehicles = @json($vehicles);
  </script>


</body>

</html>