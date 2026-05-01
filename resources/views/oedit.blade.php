<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Order</title>

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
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

              <h4>Edit Order</h4>

              <form id="bookingForm" method="POST">
                @csrf
                @method('PUT')


                <!-- ORDER TYPE -->
                <div class="col-md-6 form-group">
                  <label class="required">Order Type</label>
                  <select name="typeOfOrder" class="form-control form-control-sm" required>
                    <option value="">Select Order Type</option>
                    <option value="LOCAL" {{ ($order['typeOfOrder'] ?? '')=='LOCAL'?'selected':'' }}>Local</option>
                    <option value="OUTSTATION" {{ ($order['typeOfOrder'] ?? '')=='OUTSTATION'?'selected':'' }}>Outstation</option>
                  </select>
                </div>

                <!-- PICKUP -->
                <h5 class="mt-4">Pickup Details</h5>
                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup City</label>
                    <select id="pickup_city" name="pickup_city" class="form-control form-control-sm" required>

                      <option value="">Select Pickup City</option>

                      @foreach($locations as $loc)
                      <option value="{{ $loc['city_name'] }}"
                        {{ ($order['pickup_city'] ?? '') == $loc['city_name'] ? 'selected' : '' }}>
                        {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                      </option>
                      @endforeach

                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup Address</label>
                    <input type="text" name="pickup_address"
                      value="{{ $order['pickup_address1'] ?? '' }}"
                      class="form-control form-control-sm" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="pickup_home"
                      value="{{ $order['pickup_home'] ?? '' }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Sender Name</label>
                    <input type="text" name="sender_name"
                      value="{{ $order['pickupsendername'] ?? '' }}"
                      class="form-control form-control-sm" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Sender Mobile</label>
                    <input type="text" name="sender_phone"
                      value="{{ $order['pickupsenderphone'] ?? '' }}"
                      class="form-control form-control-sm" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Sender Email</label>
                    <input type="email" name="sender_email"
                      value="{{ $order['pickupsenderemail'] ?? '' }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="szip_code"
                      value="{{ $order['pickup_zip'] ?? '' }}" class="form-control form-control-sm" required>
                  </div>

                </div>

                <!-- DROP -->
                <h5 class="mt-4">Drop Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Drop City</label>
                    <select id="drop_city" name="drop_city" class="form-control form-control-sm" required>

                      <option value="">Select Drop City</option>

                      @foreach($locations as $loc)
                      <option value="{{ $loc['city_name'] }}"
                        {{ ($order['dropoff_city'] ?? '') == $loc['city_name'] ? 'selected' : '' }}>
                        {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                      </option>
                      @endforeach

                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Drop Address</label>
                    <input type="text" name="drop_address"
                      value="{{ $order['dropoff_address1'] ?? '' }}"
                      class="form-control form-control-sm" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="drop_home"
                      value="{{ $order['drop_home'] ?? '' }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Name</label>
                    <input type="text" name="receiver_name"
                      value="{{ $order['dropreceivername'] ?? '' }}"
                      class="form-control form-control-sm" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Mobile</label>
                    <input type="text" name="receiver_phone"
                      value="{{ $order['dropreceiverphone'] ?? '' }}"
                      class="form-control form-control-sm" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Receiver Email</label>
                    <input type="email" name="receiver_email"
                      value="{{ $order['dropreceiveremail'] ?? '' }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="rzip_code"
                      value="{{ $order['dropoff_zip'] ?? '' }}"
                      class=" form-control form-control-sm" required>
                  </div>

                </div>

                <!-- MATERIAL -->
                <h5 class="mt-4">Material Details</h5>

                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="required">Material Type</label>
                    <select name="material_type" class="form-control form-control-sm" required>
                      <option value="">Select Material Type</option>

                      <option value="electronics" {{ ($order['materialSelected'] ?? '')=='electronics'?'selected':'' }}>Electronics</option>
                      <option value="furniture" {{ ($order['materialSelected'] ?? '')=='furniture'?'selected':'' }}>Furniture</option>
                      <option value="textiles" {{ ($order['materialSelected'] ?? '')=='textiles'?'selected':'' }}>Textiles</option>
                      <option value="perishables" {{ ($order['materialSelected'] ?? '')=='perishables'?'selected':'' }}>Perishables</option>
                      <option value="machinery" {{ ($order['materialSelected'] ?? '')=='machinery'?'selected':'' }}>Machinery</option>
                      <option value="other" {{ ($order['materialSelected'] ?? '')=='other'?'selected':'' }}>Other</option>
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Material Weight</label>
                    <select name="material_qty" class="form-control form-control-sm" required>
                      <option value="">Select Weight</option>

                      <option value="0.5" {{ ($order['materialTon'] ?? '')=='0.5'?'selected':'' }}>0.5 Ton</option>
                      <option value="1.0" {{ ($order['materialTon'] ?? '')=='1.0'?'selected':'' }}>1.0 Ton</option>
                      <option value="1.5" {{ ($order['materialTon'] ?? '')=='1.5'?'selected':'' }}>1.5 Ton</option>
                      <option value="2.0" {{ ($order['materialTon'] ?? '')=='2.0'?'selected':'' }}>2.0 Ton</option>
                      <option value="2.5" {{ ($order['materialTon'] ?? '')=='2.5'?'selected':'' }}>2.5 Ton</option>
                      <option value="3.0" {{ ($order['materialTon'] ?? '')=='3.0'?'selected':'' }}>3.0 Ton</option>

                    </select>
                  </div>
                </div>

                <!-- TRANSPORT -->
                <h5 class="mt-4">Transport Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Vendor</label>
                    <select id="vendor" name="vendor_id" class="form-control form-control-sm">
                      <option value="">Select Vendor</option>
                      @foreach($vendors as $v)
                      <option value="{{ $v['vendor_id'] }}"
                        {{ ($order['vendor_id'] ?? '') == $v['vendor_id'] ? 'selected' : '' }}>
                        {{ $v['vendor_name'] }}
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Vehicle</label>
                    <select id="vehicle" name="vehicle_id" class="form-control form-control-sm">
                      <option value="">Select Vehicle</option>

                      @foreach($vehicles as $v)
                      @if($v['vendor_id'] == ($order['vendor_id'] ?? ''))
                      <option value="{{ $v['vehicle_id'] }}"
                        data-type="{{ $v['vehicle_type'] }}"
                        {{ ($order['vehicle_id'] ?? '') == $v['vehicle_id'] ? 'selected' : '' }}>
                        {{ $v['vehicle_number'] }} ({{ $v['vehicle_type'] }})
                      </option>
                      @endif
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Price</label>
                    <input type="text" name="price"
                      value="{{ $order['totalPrice'] ?? '' }}"
                      class="form-control form-control-sm">
                  </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">Update</button>
              </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- <script>
    let vehicles = @json($vehicles);
    let selectedVehicleId = "{{ $order['vehicle_id'] ?? '' }}";

    // FILTER VEHICLES
    document.getElementById("vendor").addEventListener("change", function() {

      const vendorId = this.value;
      const vehicleDropdown = document.getElementById("vehicle");

      vehicleDropdown.innerHTML = '<option value="">Select Vehicle</option>';

      const filtered = vehicles.filter(v => v.vendor_id == vendorId);

      filtered.forEach(v => {
        let selected = v.vehicle_id == selectedVehicleId ? 'selected' : '';

        vehicleDropdown.innerHTML += `
        <option value="${v.vehicle_id}" data-type="${v.vehicle_type}" ${selected}>
            ${v.vehicle_number} (${v.vehicle_type})
        </option>`;
      });

      setTimeout(fetchPrice, 100);
    });

    // TRIGGER ON LOAD
    document.getElementById("vendor").dispatchEvent(new Event("change"));


    // ✅ FIXED PRICE FETCH
    async function fetchPrice() {

      const origin = document.getElementById("pickup_city").value;
      const destination = document.getElementById("drop_city").value;
      const vendor = document.getElementById("vendor").value;

      const vehicleSelect = document.getElementById("vehicle");
      const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
      const vehicleType = selectedOption ? selectedOption.dataset.type : null;

      if (!origin || !destination || !vendor || !vehicleType) return;

      try {
        const response = await fetch("/get-price", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
            origin,
            destination,
            vendor_id: vendor,
            vehicle_type: vehicleType
          })
        });

        const data = await response.json();
        let price = data?.data?.price ?? data?.price ?? '';

        // ✅ FIX HERE
        document.querySelector("input[name='price']").value = price;

      } catch (e) {
        console.error(e);
      }
    }

    window.addEventListener("DOMContentLoaded", () => {
      fetchPrice();
    });
    // EVENTS
    document.getElementById("pickup_city").addEventListener("change", fetchPrice);
    document.getElementById("drop_city").addEventListener("change", fetchPrice);
    document.getElementById("vehicle").addEventListener("change", fetchPrice);


    // UPDATE SUBMIT
    document.getElementById("bookingForm").addEventListener("submit", async function(e) {
      e.preventDefault();

      let formData = new FormData(this);

      let response = await fetch('{{ route("orders.oupdate", $order["orderId"] ?? "") }}', {
        method: "POST",
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        },
        body: formData
      });

      let result = await response.json();

      if (response.ok) {
        alert("Updated Successfully");
        window.location.href = "/orders";
      } else {
        alert(result.message || "Update failed");
      }
    });
  </script> -->
  <script>
    let vehicles = @json($vehicles);
    let selectedVendorId = "{{ $order['vendor_id'] ?? '' }}";
    let selectedVehicleId = "{{ $order['vehicle_id'] ?? '' }}";

    const vendorDropdown = document.getElementById("vendor");
    const vehicleDropdown = document.getElementById("vehicle");

    // ✅ Load vehicles based on vendor
    function loadVehicles(vendorId) {

      const vehicleDropdown = document.getElementById("vehicle");

      vehicleDropdown.innerHTML = '<option value="">Select Vehicle</option>';

      const filtered = vehicles.filter(v => v.vendor_id == vendorId);

      filtered.forEach(v => {
        let selected = v.vehicle_id == selectedVehicleId ? 'selected' : '';

        vehicleDropdown.innerHTML += `
      <option value="${v.vehicle_id}" data-type="${v.vehicle_type}" ${selected}>
        ${v.vehicle_number} (${v.vehicle_type})
      </option>`;
      });

      // ✅ ENSURE selection applied
      if (selectedVehicleId) {
        vehicleDropdown.value = selectedVehicleId;
      }

      // ✅ NOW CALL PRICE
      fetchPrice();
    }

    // ✅ DOM READY
    window.addEventListener("DOMContentLoaded", () => {

      const vendorDropdown = document.getElementById("vendor");

      if (selectedVendorId) {
        vendorDropdown.value = selectedVendorId;
        loadVehicles(selectedVendorId);
      }

    });

    // ✅ Vendor change
    vendorDropdown.addEventListener("change", function() {
      loadVehicles(this.value);
    });


    // ================= PRICE =================

    async function fetchPrice() {

      const origin = document.getElementById("pickup_city").value;
      const destination = document.getElementById("drop_city").value;
      const vendor = document.getElementById("vendor").value;

      const vehicleSelect = document.getElementById("vehicle");
      const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
      const vehicleType = selectedOption ? selectedOption.dataset.type : null;

      if (!origin || !destination || !vendor || !vehicleType) {
        console.log("Missing fields:", {
          origin,
          destination,
          vendor,
          vehicleType
        });
        return;
      }

      try {
        const response = await fetch("/get-price", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
            origin,
            destination,
            vendor_id: vendor,
            vehicle_type: vehicleType
          })
        });

        const data = await response.json();

        let price = data?.data?.price ?? data?.price ?? null;

        // ✅ ONLY UPDATE IF PRICE EXISTS
        if (price !== null && price !== "") {
          document.querySelector("input[name='price']").value = price;
        }

      } catch (e) {
        console.error("Price fetch error:", e);
      }
    }


    // EVENTS
    document.getElementById("pickup_city").addEventListener("change", fetchPrice);
    document.getElementById("drop_city").addEventListener("change", fetchPrice);
    vehicleDropdown.addEventListener("change", fetchPrice);


    // ================= UPDATE =================

    document.getElementById("bookingForm").addEventListener("submit", async function(e) {

      e.preventDefault();

      let formData = new FormData(this);

      let response = await fetch('{{ route("orders.oupdate", $order["orderId"] ?? "") }}', {
        method: "POST",
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'X-HTTP-Method-Override': 'PUT',
          'Accept': 'application/json'
        },
        body: formData
      });

      let result = await response.json();

      if (response.ok) {
        alert("Updated Successfully");
        window.location.href = "/orders";
      } else {
        alert(result.message || "Update failed");
      }

    });
  </script>
</body>

</html>