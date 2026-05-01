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
                @method('PUT')

                <input type="hidden" name="pickup_location_id" value="{{ $order['pickupLocationId'] }}">
                <input type="hidden" name="drop_location_id" value="{{ $order['dropoffLocationId'] }}">
                <input type="hidden" name="typeOfOrder" value="{{ $order['typeOfOrder'] }}">

                <!-- ================= PICKUP ================= -->
                <div class="col-md-6 form-group">
                  <label class="required">Order Type</label>
                  <select name="typeOfOrder" class="form-control form-control-sm" required>
                    <option value="LOCAL" {{ $order['typeOfOrder'] == 'LOCAL' ? 'selected' : '' }}>Local</option>
                    <option value="OUTSTATION" {{ $order['typeOfOrder'] == 'OUTSTATION' ? 'selected' : '' }}>Outstation</option>
                  </select>
                </div>

                <h5 class="mt-4">Pickup Details</h5>
                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup City</label>
                    <select name="pickup_city" class="form-control form-control-sm" required>
                      @foreach($locations as $loc)
                      <option value="{{ $loc['city_name'] }}"
                        {{ $loc['city_name'] == $order['pickup_city'] ? 'selected' : '' }}>
                        {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pickup Address</label>
                    <input type="text" name="pickup_address"
                      class="form-control form-control-sm"
                      value="{{ $order['pickup_address1'] }}" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="pickup_home"
                      class="form-control form-control-sm"
                      value="{{ $order['pickup_home'] }}">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Sender Name</label>
                    <input type="text" name="sender_name"
                      class="form-control form-control-sm"
                      value="{{ $order['pickupsendername'] }}" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Sender Mobile</label>
                    <input type="text" name="sender_phone"
                      class="form-control form-control-sm"
                      value="{{ $order['pickupsenderphone'] }}" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Sender Email</label>
                    <input type="email" name="sender_email"
                      class="form-control form-control-sm"
                      value="{{ $order['pickupsenderemail'] }}">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="szip_code"
                      class="form-control form-control-sm"
                      value="{{ $order['pickup_zip'] }}" required>
                  </div>
                </div>

                <!-- ================= DROP ================= -->
                <h5 class="mt-4">Drop Details</h5>
                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Drop City</label>
                    <select name="drop_city" class="form-control form-control-sm" required>
                      @foreach($locations as $loc)
                      <option value="{{ $loc['city_name'] }}"
                        {{ $loc['city_name'] == $order['dropoff_city'] ? 'selected' : '' }}>
                        {{ $loc['city_name'] }} ({{ $loc['state_name'] }})
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Drop Address</label>
                    <input type="text" name="drop_address"
                      class="form-control form-control-sm"
                      value="{{ $order['dropoff_address1'] }}" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Address Line 2</label>
                    <input type="text" name="drop_home"
                      class="form-control form-control-sm"
                      value="{{ $order['drop_home'] }}">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Name</label>
                    <input type="text" name="receiver_name"
                      class="form-control form-control-sm"
                      value="{{ $order['dropreceivername'] }}" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Receiver Mobile</label>
                    <input type="text" name="receiver_phone"
                      class="form-control form-control-sm"
                      value="{{ $order['dropreceiverphone'] }}" required>
                  </div>

                  <div class="col-md-6 form-group">
                    <label>Receiver Email</label>
                    <input type="email" name="receiver_email"
                      class="form-control form-control-sm"
                      value="{{ $order['dropreceiveremail'] }}">
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Pincode</label>
                    <input type="text" name="rzip_code"
                      class="form-control form-control-sm"
                      value="{{ $order['drop_zip_code'] }}" required>
                  </div>
                </div>

                <!-- ================= MATERIAL ================= -->
                <h5 class="mt-4">Material Details</h5>
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="required">Material Type</label>
                    <select name="material_type" class="form-control form-control-sm" required>
                      <option value="electronics" {{ $order['materialSelected'] == 'electronics' ? 'selected' : '' }}>Electronics</option>
                      <option value="furniture" {{ $order['materialSelected'] == 'furniture' ? 'selected' : '' }}>Furniture</option>
                      <option value="textiles" {{ $order['materialSelected'] == 'textiles' ? 'selected' : '' }}>Textiles</option>
                      <option value="perishables" {{ $order['materialSelected'] == 'perishables' ? 'selected' : '' }}>Perishables</option>
                      <option value="machinery" {{ $order['materialSelected'] == 'machinery' ? 'selected' : '' }}>Machinery</option>
                      <option value="other" {{ $order['materialSelected'] == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Material Weight (Ton)</label>
                    <input type="text" name="material_qty"
                      class="form-control form-control-sm"
                      value="{{ $order['materialTon'] }}" required>
                  </div>
                </div>

                <!-- ================= TRANSPORT ================= -->
                <h5 class="mt-4">Transport Details</h5>
                <div class="row">

                  <div class="col-md-6 form-group">
                    <label class="required">Vehicle</label>
                    <select name="vehicle_id" class="form-control form-control-sm" required>
                      @foreach($vehicles as $v)
                      <option value="{{ $v['vehicle_id'] }}"
                        {{ $v['vehicle_id'] == $order['vehicleId'] ? 'selected' : '' }}>
                        {{ $v['vehicle_number'] }} ({{ $v['vehicle_type'] }})
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="required">Price</label>
                    <input type="text" name="price"
                      class="form-control form-control-sm"
                      value="{{ $order['totalPrice'] }}" required>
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

  <script>
    document.getElementById("updateForm").addEventListener("submit", async function(e) {
      e.preventDefault();

      const formData = new FormData(this);
      formData.append('_method', 'PUT');

      const response = await fetch('{{ route("orders.oupdate", ["id" => $order["id"]]) }}', {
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