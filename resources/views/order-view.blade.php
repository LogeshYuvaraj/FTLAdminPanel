<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Order Details</title>

  <link rel="stylesheet" href="../../assets/vendors/feather/feather.css">
  <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="../../assets/css/style.css">
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>

<body>
  <div class="container-scroller">

    {{-- Navbar --}}
    @include('partials.navbar')

    <div class="container-fluid page-body-wrapper">

      {{-- Sidebar --}}
      @include('partials.sidebar')

      <div class="main-panel">
        <div class="content-wrapper">

          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">

                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Order Details</h4>

                    <a href="{{ route('olist') }}" class="btn btn-secondary btn-sm">
                      Back
                    </a>
                  </div>

                  @if($order)
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <tbody>
                        <tr>
                          <th>Order ID</th>
                          <td>{{ $order['orderId'] }}</td>
                        </tr>
                        <tr>
                          <th>Pickup City</th>
                          <td>{{ $order['pickup_city'] }}</td>
                        </tr>
                        <tr>
                          <th>Drop City</th>
                          <td>{{ $order['dropoff_city'] }}</td>
                        </tr>
                        <tr>
                          <th>Sender Name</th>
                          <td>{{ $order['pickupsendername'] }}</td>
                        </tr>
                        <tr>
                          <th>Sender Phone</th>
                          <td>{{ $order['pickupsenderphone'] }}</td>
                        </tr>
                        <tr>
                          <th>Receiver Name</th>
                          <td>{{ $order['dropreceivername'] }}</td>
                        </tr>
                        <tr>
                          <th>Receiver Phone</th>
                          <td>{{ $order['dropreceiverphone'] }}</td>
                        </tr>
                        <tr>
                          <th>Distance</th>
                          <td>{{ $order['distanceKm'] }} KM</td>
                        </tr>
                        <tr>
                          <th>Total Price</th>
                          <td>₹ {{ $order['totalPrice'] }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="mt-4">
                    <button id="rzp-button" class="btn btn-success">
                      <i class="fa fa-credit-card"></i> Pay Now
                    </button>
                  </div>
                  @else
                  <div class="alert alert-danger">
                    Order not found.
                  </div>
                  @endif

                </div>
              </div>
            </div>
          </div>

        </div>

        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
              Copyright © 2023. Premium All rights reserved.
            </span>
          </div>
        </footer>

      </div>
    </div>
  </div>

  <script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
  <script src="../../assets/js/off-canvas.js"></script>
  <script src="../../assets/js/template.js"></script>

  {{-- Razorpay Checkout --}}
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

  @if($order)
  <!-- <script>
    document.getElementById('rzp-button').onclick = function(e) {
      e.preventDefault();

      fetch("{{ route('payment.create') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({
            amount: "{{ $order['totalPrice'] }}",
            order_id: "{{ $order['orderId'] }}"
          })
        })
        .then(response => response.json())
        .then(order => {

          var options = {
            key: "{{ env('RAZORPAY_KEY') }}",
            amount: order.amount,
            currency: order.currency,
            name: "Fraytx Logistics",
            description: "Order Payment",
            order_id: order.id,

            handler: function(response) {
              window.location.href =
                "/payment-success?payment_id=" + response.razorpay_payment_id +
                "&order_id={{ $order['orderId'] }}";
            },

            theme: {
              color: "#28a745"
            }
          };

          var rzp = new Razorpay(options);
          rzp.open();
        });
    }
  </script> -->
  <!-- <script src="https://checkout.razorpay.com/v1/checkout.js"></script> -->

  @if($order)
  <script>
    document.getElementById('rzp-button').onclick = function(e) {
      e.preventDefault();

      fetch("{{ route('payment.create') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({
            amount: "{{ $order['totalPrice'] }}",
            order_id: "{{ $order['orderId'] }}"
          })
        })
        .then(response => response.json())
        .then(order => {

          var options = {
            key: "{{ env('RAZORPAY_KEY') }}",
            amount: order.amount,
            currency: order.currency,
            name: "Fraytx Logistics",
            description: "Order Payment",
            order_id: order.id,

            handler: function(response) {
              console.log("Razorpay Response:", response);

              fetch("{{ route('payment.verify') }}", {
                  method: "POST",
                  headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                  },
                  body: JSON.stringify({
                    orderId: "{{ $order['orderId'] }}",
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_signature: response.razorpay_signature
                  })
                })
                .then(res => res.json())
                .then(result => {
                  console.log("Verify Result:", result);

                  if (result.status === "success") {
                    alert(result.message);
                    window.location.href = "{{ route('olist') }}";
                  } else {
                    alert(result.message);
                  }
                })
                .catch(error => {
                  console.error("Verification Error:", error);
                  alert("Verification failed");
                });
            },

            theme: {
              color: "#28a745"
            }
          };

          var rzp = new Razorpay(options);
          rzp.open();
        });
    }
  </script>
  @endif
  @endif

</body>

</html>