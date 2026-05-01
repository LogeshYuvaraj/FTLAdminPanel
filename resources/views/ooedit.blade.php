<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Booking</title>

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

              <h4>Edit Order</h4>

              <form id="updateForm">
                @csrf

                <!-- IMPORTANT -->
                <input type="hidden" name="order_id" value="{{ $order['orderId'] }}">

                <!-- ================= ORDER TYPE ================= -->
                <div class="col-md-6 form-group">
                  <label class="required">Order Type</label>
                  <select name="typeOfOrder" class="form-control form-control-sm">
                    <option value="LOCAL" {{ $order['typeOfOrder']=='LOCAL'?'selected':'' }}>Local</option>
                    <option value="OUTSTATION" {{ $order['typeOfOrder']=='OUTSTATION'?'selected':'' }}>Outstation</option>
                  </select>
                </div>

                <!-- ================= PICKUP ================= -->
                <h5 class="mt-4">Pickup Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup City</label>
                    <select name="pickup_city" class="form-control form-control-sm">
                      @foreach($locations as $loc)
                      <option value="{{ $loc['city_name'] }}"
                        {{ $loc['city_name']==$order['pickup_city']?'selected':'' }}>
                        {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup Address</label>
                    <input type="text" name="pickup_address"
                      value="{{ $order['pickup_address1'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="pickup_home"
                      value="{{ $order['pickup_home'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Sender Name</label>
                    <input type="text" name="sender_name"
                      value="{{ $order['pickupsendername'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Sender Mobile</label>
                    <input type="text" name="sender_phone"
                      value="{{ $order['pickupsenderphone'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Sender Email</label>
                    <input type="email" name="sender_email"
                      value="{{ $order['pickupsenderemail'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="szip_code"
                      value="{{ $order['pickup_zip'] }}"
                      class="form-control form-control-sm">
                  </div>

                </div>

                <!-- ================= DROP ================= -->
                <h5 class="mt-4">Drop Details</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Drop City</label>
                    <select name="drop_city" class="form-control form-control-sm">
                      @foreach($locations as $loc)
                      <option value="{{ $loc['city_name'] }}"
                        {{ $loc['city_name']==$order['dropoff_city']?'selected':'' }}>
                        {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Drop Address</label>
                    <input type="text" name="drop_address"
                      value="{{ $order['dropoff_address1'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="drop_home"
                      value="{{ $order['drop_home'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Name</label>
                    <input type="text" name="receiver_name"
                      value="{{ $order['dropreceivername'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Mobile</label>
                    <input type="text" name="receiver_phone"
                      value="{{ $order['dropreceiverphone'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Receiver Email</label>
                    <input type="email" name="receiver_email"
                      value="{{ $order['dropreceiveremail'] }}"
                      class="form-control form-control-sm">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="rzip_code"
                      value="{{ $order['drop_zip_code'] }}"
                      class="form-control form-control-sm">
                  </div>

                </div>

                <!-- ================= MATERIAL ================= -->
                <h5 class="mt-4">Material</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Material Type</label>
                    <select name="material_type" class="form-control form-control-sm">
                      <option value="electronics" {{ $order['materialSelected']=='electronics'?'selected':'' }}>Electronics</option>
                      <option value="furniture" {{ $order['materialSelected']=='furniture'?'selected':'' }}>Furniture</option>
                      <option value="textiles" {{ $order['materialSelected']=='textiles'?'selected':'' }}>Textiles</option>
                      <option value="perishables" {{ $order['materialSelected']=='perishables'?'selected':'' }}>Perishables</option>
                      <option value="machinery" {{ $order['materialSelected']=='machinery'?'selected':'' }}>Machinery</option>
                      <option value="other" {{ $order['materialSelected']=='other'?'selected':'' }}>Other</option>
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Material Ton</label>
                    <input type="number" name="material_qty"
                      value="{{ $order['materialTon'] }}"
                      class="form-control form-control-sm">
                  </div>

                </div>

                <!-- ================= TRANSPORT ================= -->
                <h5 class="mt-4">Transport</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Vendor</label>
                    <select id="vendor" class="form-control form-control-sm">

                      @foreach($vendors as $v)
                      <option value="{{ $v['vendor_id'] }}"
                        {{ $v['vendor_id']==($order['vendor_id'] ?? '')?'selected':'' }}>
                        {{ $v['vendor_name'] }}
                      </option>
                      @endforeach

                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Vehicle</label>
                    <select id="vehicle" name="vehicle_id" class="form-control form-control-sm"></select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Price</label>
                    <input type="number" name="price"
                      value="{{ $order['totalPrice'] }}"
                      class="form-control form-control-sm">
                  </div>

                </div>

                <!-- ================= STATUS ================= -->
                <h5 class="mt-4">Status</h5>

                <div class="row">

                  <div class="col-md-6 form-group">
                    <label>Order Status</label>
                    <select name="order_status" class="form-control">
                      <option value="0" {{ $order['orderStatus']==0?'selected':'' }}>Pending</option>
                      <option value="1" {{ $order['orderStatus']==1?'selected':'' }}>In Progress</option>
                      <option value="2" {{ $order['orderStatus']==2?'selected':'' }}>Completed</option>
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Payment Status</label>
                    <select name="payment_status" class="form-control">
                      <option value="0" {{ $order['paymentStatus']==0?'selected':'' }}>Unpaid</option>
                      <option value="1" {{ $order['paymentStatus']==1?'selected':'' }}>Paid</option>
                    </select>
                  </div>

                </div>

                <button type="submit" class="btn btn-success mt-3">Update Order</button>

              </form>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script>
    let vehicles = @json($vehicles);
    let selectedVehicle = "{{ $order['vehicleId'] }}";
    let selectedVendor = "{{ $order['vendor_id'] ?? '' }}";

    const vendorDropdown = document.getElementById("vendor");
    const vehicleDropdown = document.getElementById("vehicle");

    function loadVehicles(vendorId) {
      vehicleDropdown.innerHTML = '<option value="">Select Vehicle</option>';

      const filtered = vehicles.filter(v => v.vendor_id == vendorId);

      filtered.forEach(v => {
        const selected = v.vehicle_id == selectedVehicle ? 'selected' : '';
        vehicleDropdown.innerHTML += `
<option value="${v.vehicle_id}" ${selected}>
${v.vehicle_number} (${v.vehicle_type})
</option>`;
      });
    }

    if (selectedVendor) loadVehicles(selectedVendor);

    vendorDropdown.addEventListener("change", function() {
      loadVehicles(this.value);
    });
  </script>

  <script>
    document.getElementById("updateForm").addEventListener("submit", async function(e) {

      e.preventDefault();

      const formData = new FormData(this);

      const response = await fetch('{{ route("oupdate") }}', {
        method: "POST",
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json'
        },
        body: formData
      });

      const result = await response.json();

      if (response.ok) {
        alert("Order Updated Successfully");
        window.location.href = "/orders";
      } else {
        alert(result.message || "Update failed");
      }

    });
  </script>

</body>

</html>