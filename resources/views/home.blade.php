<!DOCTYPE html>
<html lang="en">
  <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">

      <title>Dashboard</title>

      {{-- CSS Assets --}}
      <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/vendors/datatables.net-bs5/dataTables.bootstrap5.css') }}">
      <link rel="stylesheet" type="text/css" href="{{ asset('assets/js/select.dataTables.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
      <link rel="shortcut icon" href="{{ asset('assets/images/logo.jpeg') }}">
      
      @stack('styles')
  </head>

  <body>
      <div class="container-scroller">


          {{-- Navbar --}}
          @include('partials.navbar')

          <div class="container-fluid page-body-wrapper">

              {{-- Sidebar --}}
              @include('partials.sidebar')

              {{-- Main Content --}}
              <div class="main-panel">
                  <div class="content-wrapper">
                      @yield('content')
                      @include('partials.orderlist')
                  </div>

                  {{-- Footer --}}
                         @include('partials.footer')

              </div>
          </div>
      </div>

      {{-- JS Assets --}}
      <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

      <!--script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
      <script src="{{ asset('assets/vendors/chart.js') }}"></script-->
      <!--script src="{{ asset('assets/vendors/datatables.net/jquery.dataTables.js') }}"></script>
      <script src="{{ asset('assets/vendors/datatables.net-bs5/dataTables.bootstrap5.js') }}"></script-->
      <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
      <script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
      <script src="{{ asset('assets/js/template.js') }}"></script>
      <!--script src="{{ asset('assets/js/dashboard.js') }}"></script-->
      <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

      <!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<!-- jQuery (required) -->

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {

    let table = $('#productTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: false,
        pageLength: 20,
        orderCellsTop: true,
        fixedHeader: true
    });

    // Apply column filters
    $('#productTable thead tr.filters th').each(function (i) {
        $(this).html(
            '<input type="text" class="form-control form-control-sm" placeholder="Search" />'
        );

        $('input', this).on('keyup change clear', function () {
            if (table.column(i).search() !== this.value) {
                table
                    .column(i)
                    .search(this.value)
                    .draw();
            }
        });
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('sales-chart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                label: 'Sales',
                data: [1200, 1900, 1500, 2200, 1800, 2500, 3000],
                backgroundColor: 'rgba(75, 73, 172, 0.2)',
                borderColor: 'rgba(75, 73, 172, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value;
                        }
                    }
                }
            }
        }
    });

});
</script>
<style>
#sales-chart {
    height: 300px !important;
}
</style>

      @stack('scripts')
  </body>
</html>
