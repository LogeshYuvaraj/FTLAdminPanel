<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Booking</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/css/style.css">

  <style>
    label.required::after {
      content: " *";
      color: red;
      font-weight: bold;
    }
  </style>

</head>

<body>

  <div class="container-scroller">

    @include('partials.navbar')

    <div class="container-fluid page-body-wrapper">

      @include('partials.sidebar')

      <div class="main-panel">
        <div class="content-wrapper">

          <div class="card">
            <div class="card-body">

              <h4>Add Orders</h4>

              <form id="bookingForm" method="POST">

                @csrf

                <!-- hidden API fields -->

                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                <input type="hidden" name="latitude">
                <input type="hidden" name="longitude">
                <input type="hidden" name="state">
                <input type="hidden" name="country" value="India">

                <!-- ================= PICKUP ================= -->
                <div class="col-md-6 form-group">
                  <label class="required">Order Type</label>
                  <select name="typeOfOrder" class="form-control form-control-sm" required>
                    <option value="">Select Order Type</option>
                    <option value="LOCAL">Local</option>
                    <option value="OUTSTATION">Outstation</option>
                  </select>
                </div>
                <h5 class="mt-4">Pickup Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup City</label>
                    <select id="pickup_city" name="pickup_city" class="form-control form-control-sm" required>

                      <option value="">Select Pickup City</option>

                      @foreach($locations as $loc)

                      <option value="{{ $loc['city_name'] }}" data-city="{{ $loc['city_name'] }}"
                        data-state="{{ $loc['state_name'] }}">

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
                    <label>Address Line 2</label>
                    <input type="text" name="pickup_home" class="form-control form-control-sm">
                  </div>


                  <div class="col-md-6 form-group">
                    <label class="required">Sender Name</label>
                    <input type="text" name="sender_name" class="form-control form-control-sm" required>
                  </div>


                  <div class="col-md-6 form-group">
                    <label class="required">Sender Mobile</label>
                    <input type="text" name="sender_phone" class="form-control form-control-sm" required>
                  </div>


                  <div class="col-md-6 form-group">
                    <label>Sender Email</label>
                    <input type="email" name="sender_email" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="szip_code" class="form-control form-control-sm" required>
                  </div>

                </div>

                <!-- ================= DROP ================= -->

                <h5 class="mt-4">Drop Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Drop City</label>

                    <select id="drop_city" name="drop_city" class="form-control form-control-sm" required>

                      <option value="">Select Drop City</option>

                      @foreach($locations as $loc)

                      <option value="{{ $loc['city_name'] }}"
                        data-city="{{ $loc['city_name'] }}"
                        data-state="{{ $loc['state_name'] }}">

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
                    <label>Address Line 2</label>
                    <input type="text" name="drop_home" class="form-control form-control-sm">
                  </div>


                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Name</label>
                    <input type="text" name="receiver_name" class="form-control form-control-sm" required>
                  </div>


                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Mobile</label>
                    <input type="text" name="receiver_phone" class="form-control form-control-sm" required>
                  </div>


                  <div class="col-md-6 form-group">
                    <label>Receiver Email</label>
                    <input type="email" name="receiver_email" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="rzip_code" class="form-control form-control-sm" required>
                  </div>

                </div>


                <!-- ================= MATERIAL ================= -->

                <h5 class="mt-4">Material Details</h5>

                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="required">Material Type</label>
                    <select name="material_type" class="form-control form-control-sm" required>
                      <option value="">Select Material Type</option>
                      <option value="electronics">Electronics</option>
                      <option value="furniture">Furniture</option>
                      <option value="textiles">Textiles</option>
                      <option value="perishables">Perishables</option>
                      <option value="machinery">Machinery</option>
                      <option value="other">Other</option>
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Material Weight (Ton)</label>
                    <select name="material_qty" class="form-control form-control-sm" required>
                      <option value="">Select Weight</option>
                      <option value="0.5">0.5 Ton</option>
                      <option value="1.0">1.0 Ton</option>
                      <option value="1.5">1.5 Ton</option>
                      <option value="2.0">2.0 Ton</option>
                      <option value="2.5">2.5 Ton</option>
                      <option value="3.0">3.0 Ton</option>
                    </select>
                  </div>
                </div>


                <!-- ================= TRANSPORT ================= -->

                <h5 class="mt-4">Transport Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">

                    <label class="required">Vendor</label>

                    <select id="vendor" name="vendor_id" class="form-control form-control-sm" required>

                      <option value="">Select Vendor</option>

                      @foreach($vendors as $v)

                      <option value="{{ $v['vendor_id'] }}">
                        {{ $v['vendor_name'] }}
                      </option>

                      @endforeach

                    </select>

                  </div>


                  <div class="col-md-6 form-group">

                    <label class="required">Vehicle</label>

                    <select id="vehicle" name="vehicle_id" class="form-control form-control-sm" required>

                      <option value="">Select Vehicle</option>

                    </select>

                  </div>


                  <div class="col-md-6 form-group">

                    <label class="required">Price</label>

                    <input type="text" name="price" class="form-control form-control-sm" required>

                  </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">Submit</button>

              </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- JS -->

  <script>
    document.addEventListener("DOMContentLoaded", function() {

      // loadVendors();
      document.getElementById("vendor").addEventListener("change", function() {

        const vendorId = this.value;
        const vehicleDropdown = document.getElementById("vehicle");

        vehicleDropdown.innerHTML = '<option value="">Select Vehicle</option>';

        if (!vendorId) return;

        const filteredVehicles = vehicles.filter(v => v.vendor_id == vendorId);

        if (filteredVehicles.length === 0) {
          vehicleDropdown.innerHTML += '<option>No Vehicles Found</option>';
          return;
        }

        filteredVehicles.forEach(v => {
          vehicleDropdown.innerHTML += `
      <option value="${v.vehicle_id}" data-type="${v.vehicle_type}">
        ${v.vehicle_number} (${v.vehicle_type})
      </option>
    `;
        });

        // ✅ IMPORTANT: wait for DOM update then trigger
        setTimeout(() => {
          fetchPrice();
        }, 100);
      });

      document.getElementById("bookingForm").addEventListener("submit", submitBooking);

    });

    /* ---------- SUBMIT BOOKING ---------- */

    async function submitBooking(e) {

      e.preventDefault();

      const formData = new FormData(e.target);

      const response = await fetch('{{ route("ostore") }}', {
        method: "POST",
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        },
        body: formData
      });

      const result = await response.json();

      if (response.ok) {

        alert("Booking Created Successfully");

        e.target.reset();

      } else {

        alert(result.message || "Error occurred");

      }

    }
  </script>
  <script>
    async function fetchPrice() {

      const origin = document.getElementById("pickup_city").value;
      const destination = document.getElementById("drop_city").value;
      const vendor = document.getElementById("vendor").value;

      const vehicleSelect = document.getElementById("vehicle");
      const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
      const vehicleType = selectedOption ? selectedOption.dataset.type : null;

      if (!origin || !destination || !vendor || !vehicleType) {
        console.warn("Missing fields");
        return;
      }

      // ✅ DEFINE PAYLOAD HERE
      const payload = {
        origin: origin,
        destination: destination,
        vendor_id: vendor,
        vehicle_type: vehicleType
      };

      console.log("Payload:", payload);

      try {
        const response = await fetch("/get-price", { // 
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify(payload) // ✅ now payload exists
        });

        const data = await response.json();
        console.log("Response:", data);

        let price = data?.data?.price ?? data?.price ?? null;

        document.querySelector("input[name='price']").value = price || '';

      } catch (error) {
        console.error("Price fetch error:", error);
      }
    }
    document.getElementById("pickup_city").addEventListener("change", fetchPrice);
    document.getElementById("drop_city").addEventListener("change", fetchPrice);
    // document.getElementById("vendor").addEventListener("change", fetchPrice);
    document.getElementById("vehicle").addEventListener("change", fetchPrice);
  </script>



  <script>
    let vehicles = @json($vehicles);
  </script>

</body>

</html>