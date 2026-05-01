<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Pricing list</title>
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
  <link rel="stylesheet" href="../../assets/css/style.css">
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

    .table td,
    .table th {
      padding: 8px 10px !important;
      /* reduce space */
      vertical-align: middle;
    }

    /* COMMON TABLE STYLE */
    .custom-table {
      border-collapse: collapse !important;
    }

    .custom-table th,
    .custom-table td {
      border: 1px solid #000 !important;
    }

    .custom-table thead th {
      text-align: center !important;
      background-color: #4B49AC !important;
      color: white !important;
    }

    /* filter input */
    .custom-table thead input {
      width: 100%;
      padding: 4px;
      font-size: 12px;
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

    #pricingTable thead tr:nth-child(2) th {
      background-color: #ffffff !important;
      padding: 6px 8px !important;
    }

    #pricingTable th:first-child,
    #pricingTable td:first-child {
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
                    <h4 class="card-title mb-0">Pricing List</h4>

                    <a href="{{ url('/bcreate') }}" class="btn btn-primary btn-sm">
                      <i class="fa fa-plus"></i> Add Pricing
                    </a>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-bordered custom-table" id="pricingTable">
                      <thead>
                        <tr>
                          <th>S.No</th>
                          <th>Origin</th>
                          <th>Destination</th>
                          <th>Vendor</th>
                          <th>Vehicle</th>
                          <th>Price</th>
                          <th>Action</th>
                        </tr>

                        <tr>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th></th>
                        </tr>
                      </thead>

                      <tbody>

                        @forelse ($pricings as $index => $price)
                        <tr>

                          <td>{{ $index + 1 }}</td>
                          <td>{{ $price['origin'] ?? '-' }}</td>
                          <td>{{ $price['destination'] ?? '-' }}</td>
                          <td>{{ $price['vendor_name'] ?? '-' }}</td>

                          <td>
                            <!-- <strong>{{ $price['vehicle_name'] ?? '-' }}</strong><br> -->
                            <small class="text-muted">{{ $price['vehicle_type'] ?? '' }}</small>
                          </td>

                          <td>₹ {{ number_format((float)($price['price'] ?? 0), 2) }}</td>

                          <!-- ✅ ACTION BUTTONS -->
                          <td>
                            <div class="d-flex gap-2 justify-content-center">

                              <!-- EDIT -->
                              <a href="{{ route('pricing.edit', $price['id']) }}"
                                class="btn btn-sm btn-warning d-flex align-items-center justify-content-center"
                                style="border-radius: 50%; width: 32px; height: 32px;">
                                <i class="fa fa-edit m-0"></i>
                              </a>

                              <!-- DELETE -->
                              <button
                                class="btn btn-sm btn-danger d-flex align-items-center justify-content-center deletePricing"
                                style="border-radius: 50%; width: 32px; height: 32px; padding: 0;"
                                data-vendor="{{ $price['vendor_id'] }}"
                                data-vehicle="{{ $price['vehicle_type'] }}"
                                data-origin="{{ $price['origin'] }}"
                                data-destination="{{ $price['destination'] }}">

                                <i class="fa fa-trash m-0"></i>
                              </button>

                            </div>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="7" class="text-center">No Data Found</td>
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
            <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"></i></span>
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
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
      var table = $('#pricingTable').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        autoWidth: false,
        columnDefs: [{
            width: '50px',
            targets: 0
          },
          {
            width: '120px',
            targets: 1
          },
          {
            width: '120px',
            targets: 2
          },
          {
            width: '120px',
            targets: 3
          },
          {
            width: '100px',
            targets: 4
          },
          {
            width: '80px',
            targets: 5
          },
          {
            width: '100px',
            targets: 6
          }
        ]
      });

      $('#pricingTable thead tr:eq(1) th').each(function(i) {
        $('input', this).on('keyup change', function() {
          if (table.column(i).search() !== this.value) {
            table.column(i).search(this.value).draw();
          }
        });
      });
    });
  </script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../assets/js/off-canvas.js"></script>
  <script src="../../assets/js/template.js"></script>
  <script src="../../assets/js/settings.js"></script>
  <script src="../../assets/js/todolist.js"></script>
  <script>
    document.querySelectorAll('.deletePricing').forEach(button => {
      button.addEventListener('click', async function() {

        if (!confirm("Are you sure you want to delete this pricing?")) {
          return;
        }

        const payload = {
          vendor_id: this.dataset.vendor,
          vehicle_type: this.dataset.vehicle,
          origin: this.dataset.origin,
          destination: this.dataset.destination
        };

        try {
          let response = await fetch("{{ route('pricing.delete') }}", {
            method: "DELETE",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
              "Accept": "application/json"
            },
            body: JSON.stringify(payload)
          });

          let result = await response.json();

          if (!response.ok) {
            alert(result.message || "Delete failed");
            console.error(result);
            return;
          }

          alert("✅ Pricing deleted successfully");
          location.reload();

        } catch (error) {
          console.error(error);
          alert("Server error");
        }
      });
    });
  </script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <!-- End custom js for this page-->
</body>

</html>