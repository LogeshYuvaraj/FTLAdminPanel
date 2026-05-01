{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app') {{-- Assuming you have a main layout --}}

@section('content')
    <div class="content-wrapper">
        {{-- Welcome Section --}}
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-12 mb-4 mb-xl-0">
                        <h3 class="font-weight-bold">Welcome {{ auth()->user()->name }}</h3>
                        <h6 class="font-weight-normal mb-0">
                            All systems are running smoothly! You have
                            <span class="text-primary">3 unread alerts!</span>
                        </h6>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="justify-content-end d-flex">
                            <div class="dropdown flex-md-grow-1 flex-xl-grow-0">
                                <button class="btn btn-sm btn-light bg-white dropdown-toggle" type="button"
                                    id="dropdownMenuDate2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="mdi mdi-calendar"></i> Today ({{ now()->format('d M Y') }})
                                </button>
                             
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
                        <div class="card card-tale">
                            <div class="card-body">
                                <p class="mb-4">Orders</p>
                                <p class="fs-30 mb-2">4006</p>
                                <p>10.00% (30 days)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4 stretch-card transparent">
                        <div class="card card-dark-blue">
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
                        <div class="card card-light-blue">
                            <div class="card-body">
                                <p class="mb-4">Drivers</p>
                                <p class="fs-30 mb-2">34040</p>
                                <p>2.00% (30 days)</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 stretch-card transparent">
                        <div class="card card-light-danger">
                            <div class="card-body">
                              <a href="#customerlistoption" style="color:#fff;"><p class="mb-4">Customers </p></a>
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
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <p class="card-title mb-0">Top Customer Lists</p>
                        <div class="table-responsive">
                        <table id="productTable" class="table table-striped table-borderless">
 <thead>
<tr>
    <th>Customer</th>
    <th>Mobile number</th>
    <th>Receiver</th>
    <th>Receiver Mobile Number</th>
    <th>Pick Up Address</th>
    <th>Drop Address</th>
    <th>Order Type</th>
    <th>Vehicle</th>
    <th>Total Price</th>
</tr>
<tr class="filters">
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
    <th></th>
</tr>
</thead>

<tbody>
@forelse ($orders as $order)
    <tr>
        <td>{{ ($order['first_name'] ?? '-') . ' ' . ($order['last_name'] ?? '') }}</td>
        <td>{{ $order['mobile_number'] ?? '-' }}</td>
        <td>{{ $order['dropreceivername'] ?? '-' }}</td>
        <td> {{ $order['dropreceiverphone'] }} </td>
        <td> {{ $order['pickupFullAddress'] }} </td>
        <td>{{ $order['dropoffFullAddress'] ?? '-' }}</td>
        <td>
            <span>
                {{ $order['typeOfOrder'] ?? '-' }}
            </span>
        </td>
        <td>-</td> {{-- Vehicle --}}
        <td>₹{{ number_format($order['totalPrice'] ?? 0, 2) }}</td>
    </tr>
@empty
    <tr>
        <td colspan="9" class="text-center text-muted">
            No orders found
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


@endsection
