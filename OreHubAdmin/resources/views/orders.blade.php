<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />

    @include('include.header')

    <title>Orders | Ore Hub Admin</title>

    <style>
        th {
            font-size: 12px;
        }
    </style>
</head>

<body>
    <main id="main-wrapper" class="main-wrapper">
        <!-- Header nav bar -->
        @include('include.headernav')
        <!-- Sidebar -->
        @include('include.sidenav')
        <!-- Page Content -->
        <div id="app-content">
            <!-- Container fluid -->
            <div class="app-content-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <!-- Page header -->
                            <div class="mb-5">
                                <h3 class="mb-0 ">Orders</h3>
                            </div>
                        </div>
                    </div>
                    <div>
                        <!-- row -->
                        <div class="row">
                            <div class="col-12">
                                <!-- card -->
                                <div class="card mb-4">
                                    <div class="card-header  ">
                                        <div class="row">
                                            <div class=" col-lg-3 col-md-6">
                                                <input type="search" class="form-control "
                                                    placeholder="Search Files...">

                                            </div>
                                            {{-- <div class="col-lg-4 col-md-6 d-flex align-items-center mt-3 mt-md-0">
                                                <label class="form-label me-2 mb-0">Status</label>
                                                <select class="form-select" aria-label="Default select example">
                                                    <option selected>Shipped</option>
                                                    <option value="1">In Progress</option>
                                                    <option value="2">Delivered</option>
                                                </select>
                                            </div> --}}
                                            {{-- <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                                                <a href="#!" class="btn btn-light ">Export</a>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table text-nowrap mb-0 table-centered table-hover">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="pe-0">
                                                            <div class="form-check">
                                                                {{-- <input class="form-check-input" type="checkbox"
                                                                    value="" id="checkAll">
                                                                <label class="form-check-label" for="checkAll"></label> --}}
                                                            </div>
                                                        </th>
                                                        <th class="ps-1">Order ID</th>
                                                        <th>Name</th>
                                                        {{-- <th>Product Name</th> --}}
                                                        <th>Total Order<br> Quantity (Ton)</th>
                                                        <th>Total Order <br>Amount (₹)</th>
                                                        <th>Transaction Id</th>
                                                        <th>Order Status</th>
                                                        <th>Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($orders as $data)
                                                        <tr>
                                                            <td class="pe-0">
                                                                <div class="form-check">
                                                                    {{ $loop->iteration }}{{ ')' }}
                                                                    {{-- <input class="form-check-input" type="checkbox"
                                                                        value=""
                                                                        id="contactCheckbox{{ $data->orderid }}">
                                                                    <label class="form-check-label"
                                                                        for="contactCheckbox{{ $data->orderid }}"></label> --}}
                                                                </div>
                                                            </td>
                                                            <td class="ps-1">
                                                                <a href="{{ url('/') }}/order-details/{{ $data->orderid }}"
                                                                    style="color: #624bff">{{ $data->orderid }}</a>
                                                            </td>
                                                            <td>{{ $data->orderby }}</td>
                                                            {{-- <td>{{ $data->productname }}</td> --}}
                                                            <td>{{ $data->productquantity }}</td>
                                                            <td>₹{{ $data->totalamount }}</td>
                                                            <td>{{ $data->transactionid }}</td>
                                                            <td>
                                                                @php
                                                                    $statusColors = [
                                                                        'Shipped' => 'info',
                                                                        'Approved' => 'success',
                                                                        'Ordered' => 'primary',
                                                                        'Cancelled' => 'danger',
                                                                    ];
                                                                    $status = $data->status;
                                                                    $color = $statusColors[$status] ?? 'secondary';
                                                                @endphp
                                                                <span
                                                                    class="badge badge-{{ $color }}-soft text-{{ $color }}"
                                                                    id="status-{{ $data->orderid }}">
                                                                    {{ $status }}
                                                                </span>
                                                            </td>
                                                            <td>{{ \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $invoiceStatus = DB::table('invoice')
                                                                        ->where('order_id', '=', $data->orderid)
                                                                        ->first();
                                                                @endphp
                                                                @if (!empty($invoiceStatus))
                                                                    {{-- View Invoice (use bi-receipt) --}}
                                                                    <a href="{{ url('/') }}/view-invoice/{{ $data->orderid }}"
                                                                        class="btn btn-info btn-sm texttooltip View-Order"
                                                                        data-template="viewOrder{{ $data->orderid }}-view">
                                                                        <i class="bi bi-receipt"></i>
                                                                        <div id="viewOrder{{ $data->orderid }}-view"
                                                                            class="d-none">
                                                                            <span>View Invoice</span>
                                                                        </div>
                                                                    </a>

                                                                    {{-- Edit Invoice --}}
                                                                    <a href="{{ url('/') }}/generate-invoice/{{ $data->orderid }}"
                                                                        class="btn btn-warning btn-sm texttooltip View-Order"
                                                                        data-template="viewOrder{{ $data->orderid }}-edit">
                                                                        <i class="bi bi-pencil-square"></i>
                                                                        <div id="viewOrder{{ $data->orderid }}-edit"
                                                                            class="d-none">
                                                                            <span>Edit Invoice</span>
                                                                        </div>
                                                                    </a>
                                                                @else
                                                                    {{-- Generate Invoice --}}
                                                                    <a href="{{ url('/') }}/generate-invoice/{{ $data->orderid }}"
                                                                        class="btn btn-success btn-sm texttooltip View-Order"
                                                                        data-template="viewOrder{{ $data->orderid }}-generate">
                                                                        <i class="bi bi-file-earmark-plus"></i>
                                                                        <div id="viewOrder{{ $data->orderid }}-generate"
                                                                            class="d-none">
                                                                            <span>Generate Invoice</span>
                                                                        </div>
                                                                    </a>
                                                                @endif

                                                                <!-- Manage Order Button -->
                                                                <button
                                                                    class="btn btn-primary btn-sm me-1 texttooltip Manage-Order"
                                                                    onclick="showOrderDialog('{{ $data->orderid }}', '{{ $data->status }}')"
                                                                    data-template="manageOrder{{ $data->orderid }}">
                                                                    <i class="bi bi-gear"></i>
                                                                    <div id="manageOrder{{ $data->orderid }}"
                                                                        class="d-none">
                                                                        <span>Manage Order</span>
                                                                    </div>
                                                                </button>

                                                                <!-- View Order Button -->
                                                                <a href="{{ url('/') }}/order-details/{{ $data->orderid }}"
                                                                    class="btn btn-info btn-sm texttooltip View-Order"
                                                                    data-template="viewOrder{{ $data->orderid }}">
                                                                    <i class="bi bi-eye"></i>
                                                                    <div id="viewOrder{{ $data->orderid }}"
                                                                        class="d-none">
                                                                        <span>View Order</span>
                                                                    </div>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card-footer d-md-flex justify-content-between align-items-center">
                                        <span>Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }}
                                            of
                                            {{ $orders->total() }} entries</span>
                                        <nav class="mt-2 mt-md-0 paginate">
                                            {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <!-- Include Alertify CSS and JS -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css" />
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

    <script>
        alertify.set('notifier', 'position', 'top-right');

        function showOrderDialog(orderId, currentStatus) {
            if (orderId) {
                $.ajax({
                    url: '{{ url('/get-invoice-status') }}',
                    type: 'POST',
                    data: {
                        orderId: orderId,
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(response) {
                        alertify.confirm(
                                'Manage Order',
                                `Order ID: ${orderId}<br>Please select an action for this order:`,
                                function() {},
                                function() {}
                            )
                            .set({
                                labels: {
                                    ok: '',
                                    cancel: ''
                                },
                                closable: true,
                                movable: true,
                                maximizable: false,
                                transition: 'fade'
                            })
                            .setContent(createDialogContent(orderId, currentStatus, response.status));
                    },
                    error: function(xhr, status, error) {
                        alertify.error('Error fetching invoice status: ' + error);
                    }
                });
            }
        }

        function createDialogContent(orderId, currentStatus, status) {
            const div = document.createElement('div');
            div.style.textAlign = 'center';
            div.style.padding = '20px';

            const normalizedStatus = currentStatus.trim().toLowerCase();
            let buttons = '';

            // Helper function to create confirmation dialog for status update
            const confirmStatusUpdate = (orderId, newStatus) => {
                return `alertify.confirm(
                    'Confirm Action',
                    'Are you sure you want to ${newStatus} this order?',
                    function() { updateOrderStatus('${orderId}', '${newStatus}'); },
                    function() { alertify.message('Action cancelled.'); }
                ).set('labels', { ok: 'Yes', cancel: 'No' });`;
            };

            if (normalizedStatus === 'ordered') {
                buttons = `
        <button class="btn btn-success btn-sm" style="margin: 5px;" onclick="${confirmStatusUpdate(orderId, 'Approved')}">Approve</button>
        <button class="btn btn-danger btn-sm" style="margin: 5px;" onclick="${confirmStatusUpdate(orderId, 'Cancelled')}">Cancel</button>
        ${status === 'notfound' ? `
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">Generate Invoice</a>
                                        ` : `
                                            <a href="{{ url('/') }}/view-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">View Invoice</a>
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-warning btn-sm" style="margin: 5px;">Edit Invoice</a>
                                        `}
    `;
            } else if (normalizedStatus === 'approved') {
                buttons = `
        <button class="btn btn-danger btn-sm" style="margin: 5px;" onclick="${confirmStatusUpdate(orderId, 'Cancelled')}">Cancel</button>
        <button class="btn btn-info btn-sm" style="margin: 5px;" onclick="${confirmStatusUpdate(orderId, 'Shipped')}">Ship</button>
        ${status === 'notfound' ? `
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">Generate Invoice</a>
                                        ` : `
                                            <a href="{{ url('/') }}/view-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">View Invoice</a>
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-warning btn-sm" style="margin: 5px;">Edit Invoice</a>
                                        `}
    `;
            } else if (normalizedStatus === 'shipped') {
                buttons = `
        <button class="btn btn-danger btn-sm" style="margin: 5px;" onclick="${confirmStatusUpdate(orderId, 'Cancelled')}">Cancel</button>
        ${status === 'notfound' ? `
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">Generate Invoice</a>
                                        ` : `
                                            <a href="{{ url('/') }}/view-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">View Invoice</a>
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-warning btn-sm" style="margin: 5px;">Edit Invoice</a>
                                        `}
    `;
            } else if (normalizedStatus === 'cancelled') {
                buttons = `
        <button class="btn btn-success btn-sm" style="margin: 5px;" onclick="${confirmStatusUpdate(orderId, 'Approved')}">Approve</button>
        ${status === 'notfound' ? `
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">Generate Invoice</a>
                                        ` : `
                                            <a href="{{ url('/') }}/view-invoice/${orderId}" class="btn btn-info btn-sm" style="margin: 5px;">View Invoice</a>
                                            <a href="{{ url('/') }}/generate-invoice/${orderId}" class="btn btn-warning btn-sm" style="margin: 5px;">Edit Invoice</a>
                                        `}
    `;
            }

            div.innerHTML = buttons;
            return div;
        }

        function updateOrderStatus(orderId, status) {
            const statusColors = {
                'Shipped': 'info',
                'Approved': 'success',
                'Ordered': 'primary',
                'Cancelled': 'danger'
            };
            const color = statusColors[status] || 'secondary';

            const statusElement = document.getElementById(`status-${orderId}`);

            if (statusElement) {
                statusElement.textContent = status;
                statusElement.className = `badge badge-${color}-soft text-${color}`;
            }

            const manageButton = document.querySelector(`button[onclick="showOrderDialog('${orderId}', '${status}')"]`);

            if (manageButton) {
                manageButton.disabled = (status === 'Cancelled');
            }

            alertify.confirm().close();

            fetch('{{ url('/') }}/update-order-status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        orderId: orderId,
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.status === 'Shipped') {
                        alertify.confirm(
                            'Shipment Update',
                            'Do you want to update shipment details?',
                            function() {
                                window.location.href = `{{ url('/') }}/order-details/${data.orderId}`;
                            },
                            function() {
                                alertify.message('You chose to skip for now.');
                            }
                        ).set('labels', {
                            ok: 'Proceed',
                            cancel: 'Skip for now'
                        });
                    } else {
                        location.reload();
                    }
                })
                .catch(error => {
                    alertify.error('Error updating status');
                });
        }
    </script>

    @include('include.footer');

</body>

</html>
