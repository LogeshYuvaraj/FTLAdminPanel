<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Users list</title>
  <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <!-- <link rel="stylesheet" href="../../assets/css/style.css"> -->
  <!-- endinject -->
  <link rel="shortcut icon" href="../../assets/images/favicon.png" />
  <style>
    thead th {
      background-color: #4B49AC !important;
      color: white !important;
    }

    #userTable {
      border-collapse: collapse !important;
    }

    #userTable th,
    #userTable td {
      border: 1px solid #000 !important;
    }

    #userTable thead th {
      text-align: center !important;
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

    #userTable thead tr:nth-child(2) th {
      background-color: #ffffff !important;
      padding: 6px 8px !important;
    }

    /* S.No column small width */
    #userTable th:first-child,
    #userTable td:first-child {
      width: 50px !important;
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
                    <h4 class="card-title mb-0">Users List</h4>

                    <a href="{{ url('/user/ucreate') }}" class="btn btn-primary btn-sm">
                      <i class="fa fa-plus"></i> Add User
                    </a>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-bordered" id="userTable">
                      <thead>
                        <tr>
                          <th>S.No</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Role</th>
                          <th>Status</th>
                          <th>Action</th>
                        </tr>

                        <!-- FILTER ROW -->
                        <tr>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th><input type="text" placeholder="Search" class="column-filter"></th>
                          <th></th>
                        </tr>
                      </thead>

                      <tbody>
                        @forelse ($users as $index => $user)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $user['name'] }}</td>
                          <td>{{ $user['email'] }}</td>
                          <td>{{ $user['role_name'] }}</td>
                          <td>
                            @if($user['status'] === 1)
                            <label class="badge badge-success">Active</label>
                            @else
                            <label class="badge badge-danger">Inactive</label>
                            @endif
                          </td>
                          <td>
                            <div class="d-flex justify-content-center">

                              <a href="{{ route('user.uedit', $user['id']) }}"
                                class="btn btn-sm btn-info d-flex align-items-center justify-content-center"
                                style="border-radius: 50%; width: 32px; height: 32px;">
                                <i class="fa fa-edit m-0"></i>
                              </a>

                            </div>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="6" class="text-center text-muted">
                            No users found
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
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../assets/js/off-canvas.js"></script>
  <script src="../../assets/js/template.js"></script>
  <script src="../../assets/js/settings.js"></script>
  <script src="../../assets/js/todolist.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

  <script>
    $(document).ready(function() {
      var table = $('#userTable').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        autoWidth: false,
        columnDefs: [{
            width: '50px',
            targets: 0
          },
          {
            width: '150px',
            targets: 1
          },
          {
            width: '200px',
            targets: 2
          },
          {
            width: '100px',
            targets: 3
          },
          {
            width: '100px',
            targets: 4
          },
          {
            width: '50px',
            targets: 5
          }
        ]
      });

      $('#userTable thead tr:eq(1) th').each(function(i) {
        $('input', this).on('keyup change', function() {
          if (table.column(i).search() !== this.value) {
            table.column(i).search(this.value).draw();
          }
        });
      });
    });
  </script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <!-- End custom js for this page-->
</body>

</html>