{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app') {{-- Assuming you have a main layout --}}

@section('content')
<div class="content-wrapper">
    {{-- Welcome Section --}}
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-12 mb-4 mb-xl-0">
                    <!-- <h3 class="font-weight-bold">
                        Welcome {{ session('api_user.name') }}
                    </h3> -->
                    <h6 class="font-weight-normal mb-0">
                        All systems are running smoothly! You have
                        <!-- <span class="text-primary">3 unread alerts!</span> -->
                    </h6>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="justify-content-end d-flex">
                        <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                            <!-- <button class="btn btn-sm btn-light bg-white dropdown-toggle" type="button"
                                id="dropdownMenuDate2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                <i class="mdi mdi-calendar"></i> Today ({{ now()->format('d M Y') }})
                            </button> -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Cards & Charts Section --}}
    <div class="row">
        <div class="col-md-12 grid-margin transparent">
            <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                    <div class="card card-tale dashboard-card" data-type="orders">
                        <div class="card-body">
                            <p class="mb-4">Orders</p>
                            <p class="fs-30 mb-2">4006</p>
                            <p>10.00% (30 days)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                    <div class="card card-dark-blue dashboard-card" data-type="outstation">
                        <div class="card-body">
                            <p class="mb-4">Outstation</p>
                            <p class="fs-30 mb-2">61344</p>
                            <p>22.00% (30 days)</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                    <div class="card card-light-blue dashboard-card" data-type="drivers">
                        <div class="card-body">
                            <p class="mb-4">Drivers</p>
                            <p class="fs-30 mb-2">34040</p>
                            <p>2.00% (30 days)</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                    <div class="card dashboard-card card-light-danger" data-type="customers">
                        <div class="card-body">
                            <p class="mb-4">Customers </p></a>
                            <p class="fs-30 mb-2">47033</p>
                            <p>0.22% (30 days)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sales Report --}}
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <p class="card-title">Sales Report</p>
                        <a href="#" class="text-info">View all</a>
                    </div>
                    <p class="font-weight-500">
                        The total number of sessions within the date range. It is the period time a user is actively engaged with your website, page or app, etc
                    </p>
                    <div id="sales-chart-legend" class="chartjs-legend mt-4 mb-2"></div>
                    <canvas id="sales-chart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Order Lists --}}
    <div class="row" id="customerlistoption">
        {{-- Orders List --}}
        <div class="row mt-4">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">Orders List</h4>
                        </div>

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
                                        <!-- <th>Action</th> -->
                                    </tr>
                                    <tr>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <th><input type="text" placeholder="Search" class="column-filter"></th>
                                        <!-- <th></th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($orders as $index => $order)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $order['pickup_city'] ?? '-' }}</td>
                                        <td>{{ $order['dropoff_city'] ?? '-' }}</td>
                                        <td>
                                            {{ $order['pickupsendername'] ?? '-' }}<br>
                                            <small>{{ $order['pickupsenderphone'] ?? '' }}</small>
                                        </td>
                                        <td>
                                            {{ $order['dropreceivername'] ?? '-' }}<br>
                                            <small>{{ $order['dropreceiverphone'] ?? '' }}</small>
                                        </td>
                                        <td>{{ $order['distanceKm'] ?? '-' }} KM</td>
                                        <td>₹ {{ $order['totalPrice'] ?? '0' }}</td>
                                        <!-- <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="{{ route('orders.oedit', ['id' => $order['orderId']]) }}"
                                                    class="btn btn-sm btn-primary d-flex align-items-center justify-content-center"
                                                    style="border-radius:50%;width:32px;height:32px;">
                                                    <i class="fa fa-edit m-0"></i>
                                                </a>
                                                <a href="{{ route('orders.view', $order['id']) }}"
                                                    class="btn btn-sm btn-info d-flex align-items-center justify-content-center"
                                                    style="border-radius:50%;width:32px;height:32px;">
                                                    <i class="fa fa-eye m-0"></i>
                                                </a>
                                            </div>
                                        </td> -->
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No Orders found</td>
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
@push('styles')
<style>
    #orderTable thead th {
        background-color: #4B49AC !important;
        color: white !important;
        text-align: center !important;
    }

    #orderTable thead tr:nth-child(2) th {
        background-color: #ffffff !important;
        padding: 6px 8px !important;
    }

    .custom-table {
        border-collapse: collapse !important;
    }

    .custom-table th,
    .custom-table td {
        border: 1px solid #000 !important;
    }

    .column-filter {
        background-color: #fff !important;
        color: #000 !important;
        border: 1px solid #ccc !important;
        padding: 4px 6px !important;
        width: 100%;
        font-size: 12px;
    }

    .dataTables_filter {
        display: none !important;
    }

    .dataTables_length {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin-bottom: 10px !important;
    }

    table.dataTable thead .sorting:after,
    table.dataTable thead .sorting:before,
    table.dataTable thead .sorting_asc:after,
    table.dataTable thead .sorting_asc:before,
    table.dataTable thead .sorting_desc:after,
    table.dataTable thead .sorting_desc:before {
        display: none !important;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#orderTable').DataTable({
            orderCellsTop: true,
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

            ]
        });

        $('#orderTable thead tr:eq(1) th').each(function(i) {
            $('input', this).on('keyup change', function() {
                if (table.column(i).search() !== this.value) {
                    table.column(i).search(this.value).draw();
                }
            });
        });
    });
</script>
@endpush

@endsection