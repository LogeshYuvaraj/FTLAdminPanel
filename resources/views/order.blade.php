<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Order list</title>
  <!-- plugins:css -->
  <!-- <link rel="stylesheet" href="../../assets/vendors/feather/feather.css"> -->
  <!-- <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css"> -->
  <!-- <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css"> -->
  <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- <link rel="stylesheet" href="../../assets/css/style.css"> -->
  <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
  <style>
    .content-wrapper {
      padding: 27px !important;
    }

    .main-panel {
      margin-top: 0 !important;
      padding-left: 10px !important;
    }

    .container-fluid {
      padding-left: 5px !important;
      padding-right: 5px !important;
    }

    .navbar {
      margin-bottom: 0 !important;
    }
  </style>
  <style>
    thead th {
      background-color: #4B49AC !important;
      color: white !important;
    }

    /* TABLE BORDER STYLE */
    .custom-table {
      border-collapse: collapse !important;
    }

    .custom-table th,
    .custom-table td {
      border: 1px solid #000 !important;
    }

    .custom-table thead th {
      text-align: center !important;
    }

    /* FILTER INPUT */
    .custom-table thead input {
      width: 100%;
      padding: 4px;
      font-size: 12px;
    }

    /* Reduce spacing */
    .table td,
    .table th {
      padding: 8px 10px !important;
      vertical-align: middle;
    }

    /* Show entries inline */
    .dataTables_length {
      display: flex !important;
      align-items: center !important;
      gap: 8px !important;
    }

    .dataTables_length label {
      display: flex !important;
      align-items: center !important;
      gap: 8px !important;
      margin-bottom: 0 !important;
      white-space: nowrap !important;
    }

    .dataTables_length select {
      width: auto !important;
      display: inline-block !important;
    }

    /* Hide DataTables default search box */
    .dataTables_filter {
      display: none !important;
    }

    /* Space between show entries and table */
    .dataTables_length {
      margin-bottom: 10px !important;
    }

    /* Hide sorting icons but keep sorting functional */
    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_desc:after,
    table.dataTable thead .sorting_desc:before {
      display: none !important;
    }

    #orderTable thead tr:nth-child(2) th {
      background-color: #ffffff !important;
      padding: 6px 8px !important;
    }

    #orderTable th:first-child,
    #orderTable td:first-child {
      width: 60px !important;
      min-width: 60px !important;
      max-width: 60px !important;
      text-align: center !important;
    }

    /* Search filter white background */
    .column-filter {
      background-color: #ffffff !important;
      color: #000000 !important;
      border: 1px solid #ccc !important;
      padding: 4px 6px !important;
      width: 100%;
    }
  </style>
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
                    <h4 class="card-title mb-0">Orders List</h4>

                    <a href="{{ url('/ocreate') }}" class="btn btn-primary btn-sm">
                      <i class="fa fa-plus"></i> Add order
                    </a>
                  </div>

                  <!-- <h4 class="card-title mb-0">Orders List</h4> -->
                  <div class="table-wrapper">
                    <div class="table-responsive">
                      <table class="table table-bordered custom-table" id="orderTable">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Pickup City</th>
                            <th>Drop City</th>
                            <th>Sender</th>
                            <th>Receiver</th>
                            <th>Distance</th>
                            <th>Price</th>
                            <th>Action</th>
                            <!-- <th>Check</th> -->
                          </tr>

                          <!-- FILTER ROW -->
                          <tr>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <th><input type="text" placeholder="Search" class="column-filter"></th>
                            <!-- <th></th> -->
                            <th></th>
                          </tr>
                        </thead>

                        <tbody>
                          @forelse ($orders as $index => $order)
                          <tr>
                            <td>{{ $index + 1 }}</td>

                            <!-- <td>{{ $order['orderId'] }}</td> -->

                            <td>{{ $order['pickup_city'] }}</td>

                            <td>{{ $order['dropoff_city'] }}</td>

                            <td>
                              {{ $order['pickupsendername'] }} <br>
                              <small>{{ $order['pickupsenderphone'] }}</small>
                            </td>

                            <td>
                              {{ $order['dropreceivername'] }} <br>
                              <small>{{ $order['dropreceiverphone'] }}</small>
                            </td>

                            <td>{{ $order['distanceKm'] }} KM</td>

                            <td>₹ {{ $order['totalPrice'] }}</td>

                            <!-- <td>
                            @if($order['orderStatus'] == 0)
                            <label class="badge badge-warning">Pending</label>
                            @elseif($order['orderStatus'] == 1)
                            <label class="badge badge-info">Assigned</label>
                            @elseif($order['orderStatus'] == 2)
                            <label class="badge badge-primary">In Transit</label>
                            @elseif($order['orderStatus'] == 3)
                            <label class="badge badge-success">Delivered</label>
                            @else
                            <label class="badge badge-secondary">Unknown</label>
                            @endif
                          </td> -->
                            <td>
                              <div class="d-flex gap-2 justify-content-center">

                                <!-- EDIT -->
                                <a href="{{ route('orders.oedit', ['id' => $order['orderId']]) }}"
                                  class="btn btn-sm btn-primary d-flex align-items-center justify-content-center"
                                  style="border-radius: 50%; width: 32px; height: 32px;">
                                  <i class="fa fa-edit m-0"></i>
                                </a>

                                <!-- VIEW -->
                                <a href="{{ route('orders.view', $order['id']) }}"
                                  class="btn btn-sm btn-info d-flex align-items-center justify-content-center"
                                  style="border-radius: 50%; width: 32px; height: 32px;">
                                  <i class="fa fa-eye m-0"></i>
                                </a>

                              </div>
                            </td>

                          </tr>

                          @empty
                          <tr>
                            <td colspan="9" class="text-center text-muted">
                              No Orders found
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
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
      var table = $('#orderTable').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        autoWidth: false,
        columnDefs: [{
            width: '50px',
            targets: 0
          },
          {
            width: '100px',
            targets: 1
          },
          {
            width: '100px',
            targets: 2
          },
          {
            width: '120px',
            targets: 3
          },
          {
            width: '120px',
            targets: 4
          },
          {
            width: '80px',
            targets: 5
          },
          {
            width: '80px',
            targets: 6
          },
          {
            width: '100px',
            targets: 7 // Action column
          }
        ]
      });

      // Column filter
      $('#orderTable thead tr:eq(1) th').each(function(i) {
        $('input', this).on('keyup change', function() {
          if (table.column(i).search() !== this.value) {
            table.column(i).search(this.value).draw();
          }
        });
      });
    });
  </script>
  <script src="../../assets/js/template.js"></script>
  <script src="../../assets/js/settings.js"></script>
  <script src="../../assets/js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <!-- End custom js for this page-->
</body>

</html>