<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>Order Details | Ore Hub Admin</title>
    <style>
        .progress-steps {
            justify-content: center;
            display: flex;
        }

        /* Custom styles for the shipment info table */
        .shipment-info {
            max-width: 600px;
            /* Adjust width for a longer, slimmer look */
            margin: 0 auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .table-slim {
            width: 100%;
            border-collapse: collapse;
        }

        .table-slim th,
        .table-slim td {
            padding: 8px 12px;
            /* Reduced padding for slimmer rows */
            vertical-align: middle;
            font-size: 14px;
            /* Smaller font for compact look */
        }

        .table-slim th {
            background-color: #f8f9fa;
            width: 30%;
            /* Slimmer column for labels */
            font-weight: 600;
            text-align: left;
        }

        .table-slim td {
            background-color: #ffffff;
        }

        .table-slim tr:hover td {
            background-color: #f1f3f5;
            /* Subtle hover effect */
        }

        .form-control.editable-field {
            padding: 4px;
            /* Slim input fields */
            font-size: 14px;
            border-radius: 4px;
        }

        .action-buttons {
            text-align: right;
        }

        .btn-link {
            padding: 0;
            font-size: 1.2rem;
            margin-left: 10px;
        }

        .btn-link:hover {
            opacity: 0.8;
        }

        /* Hide input fields by default */
        .d-none {
            display: none;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {

            .table-slim th,
            .table-slim td {
                font-size: 12px;
                padding: 6px;
            }
        }

        .shmt {
            margin-bottom: 1rem;
            margin-top: 4px;
            color: black;
        }

        .action-buttons {
            display: flex;
            justify-content: space-between;
        }

        .rounded-pill {
            display: flex;
            height: 39px;
            background: #4e3ccc !important;
            border-color: #4e3ccc !important;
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
                    <div>
                        <div class="row mb-6">
                            <div class="col-12">
                                <div class="progress-container" style="margin: 0 !important">
                                    @php
                                        $status = $order_data[0]->orderStatus;
                                        $isCancelled = $status === 'Cancelled';
                                    @endphp
                                    <ul class="progress-steps">
                                        @if ($isCancelled)
                                            <div class="cancelled-state text-center">
                                                <span
                                                    class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-100 text-red-600 text-3xl mb-4"
                                                    style="color: red">✗</span>
                                                <p class="text-lg font-semibold text-red-600">Order Cancelled</p>
                                            </div>
                                        @else
                                            <li
                                                class="{{ in_array($status, ['Ordered', 'Approved', 'Shipped']) ? 'active' : ($isCancelled ? 'cancelled' : '') }}">
                                                <span class="step-icon">
                                                    {{ in_array($status, ['Ordered', 'Approved', 'Shipped']) ? '✓' : ($isCancelled ? '✗' : '1') }}
                                                </span>
                                                Order Placed
                                            </li>
                                            <li
                                                class="{{ in_array($status, ['Approved', 'Shipped']) ? 'active' : ($isCancelled ? 'cancelled' : '') }}">
                                                <span class="step-icon">
                                                    {{ in_array($status, ['Approved', 'Shipped']) ? '✓' : ($isCancelled ? '✗' : '2') }}
                                                </span>
                                                Approved
                                            </li>
                                            <li
                                                class="{{ $status === 'Shipped' ? 'active' : ($isCancelled ? 'cancelled' : '') }}">
                                                <span class="step-icon">
                                                    {{ $status === 'Shipped' ? '✓' : ($isCancelled ? '✗' : '3') }}
                                                </span>
                                                Shipped
                                            </li>
                                        @endif
                                    </ul>
                                    @if ($status === 'Shipped')
                                        <div class="shipment-info card p-3 mt-4">
                                            <h5 class="mb-3">Shipment Partner Details</h5>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-slim">
                                                    <tr>
                                                        <th>Shipment Partner</th>
                                                        <td>
                                                            <span class="display-text"
                                                                data-field="partnerName">{{ $order_data[0]->shipmentPartner ?? 'Shipment Partner Name' }}</span>
                                                            <input type="text"
                                                                class="form-control editable-field d-none"
                                                                data-field="partnerName"
                                                                value="{{ $order_data[0]->shipmentPartner }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Tracking URL</th>
                                                        <td>
                                                            <span class="display-text"
                                                                data-field="trackingUrl">{{ $order_data[0]->tracking_url ?? 'Enter Tracking Url' }}</span>
                                                            <input type="text"
                                                                class="form-control editable-field d-none"
                                                                data-field="trackingUrl"
                                                                value="{{ $order_data[0]->tracking_url }}">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Tracking ID</th>
                                                        <td>
                                                            <span class="display-text"
                                                                data-field="trackingId">{{ $order_data[0]->tracking_id ?? 'Enter Tracking ID' }}</span>
                                                            <input type="text"
                                                                class="form-control editable-field d-none"
                                                                data-field="trackingId"
                                                                value="{{ $order_data[0]->tracking_id }}">
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="action-buttons mt-2">
                                                <p class="shmt">Note : Please Update Your Details By Clicking Edit
                                                    Icon</p>
                                                <button class="btn btn-link text-primary" id="editBtn" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <button class="btn btn-link text-danger d-none" id="cancelBtn"
                                                    title="Cancel">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                                <button id="submitBtn"
                                                    class="btn btn-success px-4 py-2 rounded-pill shadow-sm d-none"
                                                    title="Submit">
                                                    <i class="bi bi-check-circle me-1"></i> Submit
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-xxl-12 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h4 class="mb-1">Order ID: {{ $order_data[0]->OrderId }}</h4>
                                                <div class="d-flex align-items-center">
                                                    <small>
                                                        Order Date:
                                                        {{ \Carbon\Carbon::parse($order_data[0]->orderdate)->format('F j, Y \a\t g:i a') }}
                                                    </small>
                                                </div>
                                            </div>
                                            <div>
                                                <a href="#!" class="btn btn-primary">Invoice</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table text-nowrap mb-0 table-centered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th scope="col">Products</th>
                                                        <th scope="col">Purchase Quantity (Ton)</th>
                                                        <th scope="col">Purchase Amount </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($order_data as $list)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <a href="#!">
                                                                        <img src="{{ url('public/images/ProductMainImages/' . (!empty($list->product_image) && file_exists(public_path('images/ProductMainImages/' . $list->product_image)) ? $list->product_image : 'defaultproduct.png')) }}"
                                                                            alt="Product Image"
                                                                            class="img-4by3-md rounded-3" />
                                                                    </a>
                                                                    <div class="ms-3">
                                                                        <h5 class="mb-0">
                                                                            <a href="#!"
                                                                                class="text-inherit">{{ $list->product_name }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $list->product_quantity }}</td>
                                                            <td>₹{{ number_format($list->product_purchase_price, 2) }}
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
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('include.footer')
    <script>
        alertify.defaults.theme.ok = "btn btn-primary";
        alertify.defaults.theme.cancel = "btn btn-secondary";

        document.addEventListener('DOMContentLoaded', () => {
            const editBtn = document.getElementById('editBtn');
            const submitBtn = document.getElementById('submitBtn');
            const cancelBtn = document.getElementById('cancelBtn');
            const table = document.querySelector('.table-slim');
            const note = document.querySelector('.shmt');
            let isEditing = false;

            editBtn.addEventListener('click', () => {
                isEditing = true;
                toggleEditMode(isEditing);
                note.classList.add('d-none'); // Hide note when edit is clicked
            });

            cancelBtn.addEventListener('click', () => {
                isEditing = false;
                toggleEditMode(isEditing);
                note.classList.remove('d-none'); // Show note when cancel is clicked
                alertify.message('Edit canceled.');
            });

            submitBtn.addEventListener('click', () => {
                alertify.confirm(
                    'Confirm Changes',
                    'Are you sure you want to save these changes?',
                    async () => {
                            await saveChanges();
                            note.classList.remove('d-none'); // Show note after submit
                        },
                        () => {
                            alertify.message('Changes canceled.');
                            note.classList.remove('d-none'); // Show note if confirm dialog is canceled
                        }
                );
            });

            function toggleEditMode(editing) {
                const displayFields = table.querySelectorAll('.display-text');
                const inputFields = table.querySelectorAll('.editable-field');

                displayFields.forEach((span, index) => {
                    span.classList.toggle('d-none', editing);
                    inputFields[index].classList.toggle('d-none', !editing);
                });

                editBtn.classList.toggle('d-none', editing);
                submitBtn.classList.toggle('d-none', !editing);
                cancelBtn.classList.toggle('d-none', !editing);
            }

            function saveChanges() {
                const $table = $(table);
                const inputFields = $table.find('.editable-field');
                const orderId = '{{ $order_data[0]->OrderId }}';
                const data = {
                    partnerName: $table.find('.editable-field[data-field="partnerName"]').val(),
                    trackingUrl: $table.find('.editable-field[data-field="trackingUrl"]').val(),
                    trackingId: $table.find('.editable-field[data-field="trackingId"]').val(),
                    orderId: orderId,
                };

                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: '{{ url('/update-shipment') }}',
                    type: 'POST',
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' || ''
                    },
                    data: JSON.stringify(data),
                    dataType: 'json',
                    success: function(result) {
                        if (result && result.success) {
                            // Update display text with new values
                            inputFields.each(function() {
                                const fieldName = $(this).data('field');
                                const $displaySpan = $table.find(
                                    `.display-text[data-field="${fieldName}"]`);
                                $displaySpan.text($(this).val() || '');
                            });

                            isEditing = false;
                            toggleEditMode(isEditing);
                            alertify.success('Changes saved successfully!');
                        } else {
                            alertify.error('Error saving changes: ' + (result.message ||
                                'Unknown error'));
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Error:', errorThrown);
                        alertify.error('Failed to save changes. Please try again.');
                    }
                });
            }
        });
    </script>
</body>

</html>
</xai>
