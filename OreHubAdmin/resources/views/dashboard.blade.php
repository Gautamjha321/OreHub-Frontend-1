<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />

    @include('include.header')

    <title>Dashboard | Ore Hub Admin</title>
</head>
@php
    $user_data = Auth::user();
@endphp

<body>

    <main id="main-wrapper" class="main-wrapper">
        <!-- Header nav bar -->
        @include('include.headernav')
        <!-- Sidebar -->
        @include('include.sidenav')
        <!-- page content -->
        <div id="app-content">
            <div class="app-content-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <div class="d-flex justify-content-between mb-5 align-items-center">
                                {{-- <h3 class="mb-0 ">Ecommerce</h3>
                                <a href="#!" class="btn btn-primary">Add Product</a> --}}
                            </div>
                        </div>
                    </div>
                    <div class="card  mb-5">
                        <div class="row row-cols-xl-4 row-cols-1 row-cols-md-2 g-0">
                            <div class="col ">
                                <div class="card-body">
                                    <span class="fw-semi-bold">Campaign Sent</span>
                                    <div class="mt-4">
                                        <div class="row align-items-center ">
                                            <div class="col">
                                                <h3 class="mb-0 fw-bold">3,156</h3>
                                                <span class="text-success fs-6">
                                                    <span data-feather="arrow-up" class="icon-xs"></span><span
                                                        class="ms-1">4.23%</span>
                                                </span>
                                            </div>
                                            <div class="col px-0">
                                                <div id="chartCampaign"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div class="col border-start-md">
                                <div class="card-body border-top border-top-md-0 ">
                                    <span class="fw-semi-bold">New Leads</span>
                                    <div class="mt-4">


                                        <div class="row align-items-center g-0">
                                            <div class="col">
                                                <h3 class="mb-0 fw-bold">2,473</h3>
                                                <span class="text-danger fs-6">
                                                    <span data-feather="arrow-down" class="icon-xs"></span><span
                                                        class="ms-1">6.78%</span>
                                                </span>
                                            </div>
                                            <div class="col px-0">
                                                <div id="chartLead"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div class="col border-start-xl px-xl-0">
                                <div class="card-body border-top border-top-xl-0 ">
                                    <span class="fw-semi-bold">Deals</span>
                                    <div class="mt-4">


                                        <div class="row align-items-center g-0">
                                            <div class="col">
                                                <h3 class="mb-0 fw-bold">543</h3>
                                                <span class="text-success fs-6">
                                                    <span data-feather="arrow-up" class="icon-xs"></span><span
                                                        class="ms-1">4.23%</span>
                                                </span>
                                            </div>
                                            <div class="col px-0">
                                                <div id="chartDeals"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                            <div class="col border-start-md">
                                <div class="card-body border-top border-top-xl-0 ">
                                    <span class="fw-semi-bold">Booked Revenue</span>
                                    <div class="mt-4">


                                        <div class="row align-items-center g-0">
                                            <div class="col">
                                                <h3 class="mb-0 fw-bold">$315k</h3>
                                                <span class="text-success fs-6">
                                                    <span data-feather="arrow-up" class="icon-xs"></span><span
                                                        class="ms-1">14.23%</span>
                                                </span>
                                            </div>
                                            <div class="col px-0">
                                                <div id="chartBooked"></div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row row-cols-1  row-cols-xl-4 row-cols-md-2 ">
                        <div class="col mb-5">
                            <div class="card h-100 card-lift">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted fw-semi-bold ">Orders</span>
                                        <span><i data-feather="shopping-cart" class="text-info"></i></span>

                                    </div>
                                    <div class="mt-4 mb-3 d-flex align-items-center lh-1">
                                        <h3 class="fw-bold  mb-0">5,312</h3>
                                        <span class="mt-1 ms-2 text-danger "><i data-feather="arrow-down"
                                                class="icon-xs"></i>2.29%</span>
                                    </div>
                                    <a href="#!" class="btn-link fw-semi-bold">View Orders</a>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-5">
                            <div class="card h-100 card-lift">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted fw-semi-bold ">Revenue</span>
                                        <span><i data-feather="dollar-sign" class="text-info"></i></span>

                                    </div>
                                    <div class="mt-4 mb-3 d-flex align-items-center lh-1">
                                        <h3 class="fw-bold  mb-0">$8,312</h3>
                                        <span class="mt-1 ms-2 text-success "><i data-feather="arrow-up"
                                                class="icon-xs"></i>2.29%</span>
                                    </div>
                                    <a href="#!" class="btn-link fw-semi-bold">View Earnings</a>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-5">
                            <div class="card h-100 card-lift">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted fw-semi-bold ">Customer</span>
                                        <span><i data-feather="user" class="text-info"></i></span>

                                    </div>
                                    <div class="mt-4 mb-3 d-flex align-items-center lh-1">
                                        <h3 class="fw-bold  mb-0">$15,312</h3>
                                        <span class="mt-1 ms-2 text-success "><i data-feather="arrow-up"
                                                class="icon-xs"></i>5.16%</span>
                                    </div>
                                    <a href="#!" class="btn-link fw-semi-bold">All Customer</a>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-5">
                            <div class="card h-100 card-lift">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted fw-semi-bold ">Balance</span>
                                        <span><i data-feather="credit-card" class="text-info"></i></span>

                                    </div>
                                    <div class="mt-4 mb-3 d-flex align-items-center lh-1">
                                        <h3 class="fw-bold  mb-0">$35.64k</h3>

                                    </div>
                                    <a href="#!" class="btn-link fw-semi-bold">Withdraw Money</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 mb-5">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h4 class="mb-0">Recent Orders</h4>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table class="table text-nowrap mb-0 table-centered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Name</th>
                                                    <th>Total Order<br> Quantity (Ton)</th>
                                                    <th>Total Order <br>Amount (₹)</th>
                                                    <th>Order Status</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($orders as $olst)
                                                    @php
                                                        $data = DB::table('users')
                                                            ->where('id', $olst->user_id)
                                                            ->first();
                                                    @endphp
                                                    <tr>
                                                        <td><a href="{{ url('/') }}/order-details/{{ $olst->orderid }}"
                                                                style="color: #624bff">{{ $olst->orderid }}</a></td>
                                                        <td>
                                                            <a href="#!" class="text-inherit">
                                                                <img src="{{ url('/') }}/images/logos/{{ !empty($data->profile_photo) && file_exists(public_path('images/logos/' . $data->profile_photo)) ? $data->profile_photo : 'defaultuser.png' }}"
                                                                    alt="Image"
                                                                    class="avatar-xs avatar rounded-circle me-1">
                                                                <span>{{ $olst->orderby }}</span>
                                                            </a>
                                                        </td>
                                                        <td>{{ $olst->productquantity }}</td>
                                                        <td>₹{{ $olst->totalamount }}</td>
                                                        <td>
                                                            @php
                                                                $statusColors = [
                                                                    'Shipped' => 'info',
                                                                    'Approved' => 'success',
                                                                    'Ordered' => 'primary',
                                                                    'Cancelled' => 'danger',
                                                                ];
                                                                $status = $olst->status;
                                                                $color = $statusColors[$status] ?? 'secondary';
                                                            @endphp
                                                            <span
                                                                class="badge badge-{{ $color }}-soft text-{{ $color }}"
                                                                id="status-{{ $olst->orderid }}">
                                                                {{ $status }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            {{ \Carbon\Carbon::parse($data->created_at)->format('m/d/Y') }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 mb-5">
                            <div class="card h-100">
                                <div class="card-header d-flex justify-content-between align-items-center">

                                    <h4 class="mb-0">Top Vendors</h4>
                                    <div>

                                        {{-- <select class="form-select form-select-sm">
                                            <option selected>Report</option>
                                            <option value="1">Report Download</option>
                                            <option value="2">Export</option>
                                            <option value="3">Import</option>
                                        </select> --}}

                                    </div>

                                </div>
                                {{-- @php
                                    dd($vendor_list);
                                @endphp --}}
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table class="table text-nowrap mb-0 table-centered">
                                            <tbody>
                                                @foreach ($vendor_list as $list)
                                                    <tr>
                                                        <td>
                                                            <div class=" d-flex">
                                                                <a href="#!">
                                                                    <img src="{{ url('/') }}/images/logos/{{ !empty($list->profile_photo) && file_exists(public_path('images/logos/' . $list->profile_photo)) ? $list->profile_photo : 'defaultuser.png' }}"
                                                                        alt="Image"
                                                                        class="rounded-circle avatar-xs">
                                                                </a>

                                                                <div class="ms-3 lh-1">
                                                                    <h5 class="mb-0"><a href="#!"
                                                                            class="text-inherit">{{ $list->firstname }}
                                                                            {{ $list->lastname }}</a>
                                                                    </h5>
                                                                    <small>{{ $list->email }}</small>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>{{ $list->company_name ?? 'NA' }}</td>
                                                        <td>
                                                            <div class="lh-1">
                                                                <h5 class="mb-0">{{ $list->total_purcase_quntinty }}
                                                                    (Tons)
                                                                </h5>
                                                            </div>
                                                        </td>
                                                        <td class="  text-dark">{{ $list->name }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card-footer d-md-flex justify-content-between align-items-center">
                                    <span>Showing {{ $vendor_list->firstItem() }} to {{ $vendor_list->lastItem() }} of
                                        {{ $vendor_list->total() }} entries</span>
                                    <nav class="mt-2 mt-md-0 paginate">
                                        {{ $vendor_list->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('include.footer');

</body>

</html>
