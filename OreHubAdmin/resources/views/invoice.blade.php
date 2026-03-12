<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>Invoice Generator | Odisha Ore Hub Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css" media="all" />
    <style>
        .invoice-page {
            font-family: 'Inter', sans-serif, 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9fafb;
        }

        .invoice-page .card {
            max-width: 800px;
            margin: 2rem auto;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        .invoice-page .card:hover {
            transform: translateY(-4px);
        }

        .invoice-page .invoice-header {
            background: #624bff;
            color: #ffffff;
            padding: 12px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .invoice-page .invoice-header img {
            height: 50px;
            margin-bottom: 0.5rem;
        }

        .invoice-page .invoice-header h1 {
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            margin: 0;
        }

        .invoice-page .invoice-details {
            padding: 10px 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .invoice-page .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .invoice-page .table th {
            background-color: #624bff;
            color: #ffffff;
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #624bff;
        }

        .invoice-page .table td {
            padding: 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .invoice-page .total-row td {
            background-color: #edf2f7;
            font-weight: 600;
        }

        .invoice-page .notes,
        .invoice-page .payment {
            padding: 1.5rem;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }

        .invoice-page .notes h5,
        .invoice-page .payment .font-bold {
            color: #624bff;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .invoice-page .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: #624bff;
            color: #ffffff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.2s ease;
            cursor: pointer;
        }

        .invoice-page .btn:hover {
            background-color: #4a38cc;
        }

        .invoice-page .btn-regenerate {
            background-color: #4a38cc;
            margin-left: 0.5rem;
        }

        .invoice-page .btn-regenerate:hover {
            background-color: #3b2ca3;
        }

        .invoice-page .theme-toggle {
            position: fixed;
            top: 1rem;
            right: 1rem;
            padding: 0.5rem;
            background-color: #624bff;
            color: #ffffff;
            border-radius: 50%;
            cursor: pointer;
            border: none;
        }

        .invoice-page .theme-toggle:hover {
            background-color: #4a38cc;
        }

        @media (max-width: 768px) {
            .invoice-page .invoice-details {
                grid-template-columns: 1fr;
            }

            .invoice-page .table th,
            .invoice-page .table td {
                font-size: 0.875rem;
                padding: 0.5rem;
            }

            .invoice-page .card {
                margin: 1rem;
            }
        }

        .invoice-page .table th:focus,
        .invoice-page .table td:focus,
        .invoice-page .btn:focus {
            outline: 2px solid #624bff;
            outline-offset: 2px;
        }

        /* Dark Mode */
        .invoice-page[data-theme="dark"] {
            background-color: #1a202c;
        }

        .invoice-page[data-theme="dark"] .card {
            background: #2d3748;
        }

        .invoice-page[data-theme="dark"] .invoice-details,
        .invoice-page[data-theme="dark"] .notes,
        .invoice-page[data-theme="dark"] .payment {
            background: #2d3748;
            border-color: #4a5568;
        }

        .invoice-page[data-theme="dark"] .table td {
            border-color: #4a5568;
        }

        .invoice-page[data-theme="dark"] .total-row td {
            background-color: #4a5568;
        }

        .invoice-page[data-theme="dark"] .text-light {
            color: #a0aec0;
        }

        .invoice-page[data-theme="dark"] .font-bold {
            color: #e2e8f0;
        }

        .text-right {
            text-align: right;
        }

        .text-right p {
            margin-bottom: 5px !important;
        }

        .date {
            font-size: 16px;
            font-weight: 600;
            color: #624bff !important;
        }

        .invoice-page .form-control {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 0.5rem;
            width: 100%;
        }

        .invoice-page .form-control:focus {
            border-color: #624bff;
            outline: none;
            box-shadow: 0 0 0 2px rgba(98, 75, 255, 0.2);
        }

        .invoice-page .text-right .form-control {
            text-align: right;
        }

        .alert {
            margin: 1rem;
            padding: 1rem;
            border-radius: 6px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .field-group {
            margin-bottom: 0.5rem;
        }
    </style>
</head>

<body class="invoice-page">
    <main id="main-wrapper" class="main-wrapper">
        @include('include.headernav')
        @include('include.sidenav')
        <div id="app-content">
            <div class="app-content-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card" role="region" aria-label="Invoice details">
                                <!-- Feedback Alert -->
                                <div id="feedback" class="alert" style="display: none;"></div>
                                <form id="invoice-form">
                                    @csrf
                                    <div class="invoice-header">
                                        <img src="{{ url('/') }}/images/logos/ore_hub_admin.png"
                                            alt="Odisha Ore Hub Logo" />
                                        <h1>Invoice</h1>
                                    </div>
                                    <div class="invoice-details">
                                        <div>
                                            <div class="field-group">
                                                <p class="text-light date">Invoice Date</p>
                                                <input type="date" class="form-control" name="invoice_date"
                                                    value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required />
                                            </div>
                                            <div class="field-group">
                                                <p>Order By</p>
                                                <input type="text" class="form-control" name="order_by"
                                                    value="{{ $order_data[0]->orderby }}" required />
                                            </div>
                                            <div class="field-group">
                                                <p class="font-bold">Order Date</p>
                                                <input type="date" class="form-control" name="order_date"
                                                    value="{{ \Carbon\Carbon::parse($order_data[0]->orderDate)->format('Y-m-d') }}"
                                                    required />
                                            </div>
                                            <div class="field-group">
                                                <p>State</p>
                                                <input type="text" class="form-control" name="state"
                                                    value="{{ $order_data[0]->state }}" />
                                            </div>
                                            <div class="field-group">
                                                <p>Country</p>
                                                <input type="text" class="form-control" name="country"
                                                    value="{{ $order_data[0]->country }}" />
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="field-group">
                                                <p class="text-light date">Invoice NO.</p>
                                                <div
                                                    style="display: flex; align-items: center; justify-content: flex-end;">
                                                    <input type="text" class="form-control" name="invoice_number"
                                                        id="invoice-number"
                                                        value="INOOH{{ sprintf('%08d', rand(10000000, 99999999)) }}"
                                                        required readonly />
                                                    <button type="button" class="btn btn-regenerate"
                                                        onclick="regenerateInvoiceNumber()">Regenerate</button>
                                                </div>
                                            </div>
                                            <div class="field-group">
                                                <p class="font-bold">Order ID: {{ $order_data[0]->orderid }}</p>
                                            </div>
                                            <div class="field-group">
                                                <p>Number</p>
                                                <input type="tel" class="form-control" name="phone_number"
                                                    value="{{ $order_data[0]->phone_number }}" required
                                                    pattern="[0-9]{10}" title="Phone number must be 10 digits" />
                                            </div>
                                            <div class="field-group">
                                                <p>Email</p>
                                                <input type="email" class="form-control" name="email"
                                                    value="{{ $order_data[0]->email }}" required />
                                            </div>
                                            <div class="field-group">
                                                <p>Pincode</p>
                                                <input type="text" class="form-control" name="pincode"
                                                    value="{{ $order_data[0]->pincode }}" pattern="[0-9]{6}"
                                                    title="Pincode must be 6 digits" />
                                            </div>
                                            <div class="field-group">
                                                <p>Address</p>
                                                <textarea class="form-control" name="address" rows="3">{{ $order_data[0]->address }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table--box">
                                        <table class="table" role="grid">
                                            <thead>
                                                <tr>
                                                    <th scope="col">#</th>
                                                    <th scope="col">Product Name</th>
                                                    <th scope="col" class="text-center">Qty(Ton)</th>
                                                    <th scope="col" class="text-center">Purchase Price(₹)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($order_data as $key => $value)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $value->product_name }}</td>
                                                        <td class="text-center">{{ $value->product_quantity }}</td>
                                                        <td class="text-center">{{ $value->product_purchase_price }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr class="total-row">
                                                    <td colspan="3"></td>
                                                    <td class="text-right font-bold" style="text-align: center">Total:
                                                        ₹{{ $order_data[0]->totalamount }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="notes">
                                        <h5>Shipment Partner Details</h5>
                                        <div class="field-group">
                                            <p class="italic">Name</p>
                                            <input type="text" class="form-control" name="shipment_partner"
                                                value="{{ $order_data[0]->shipment_partner }}" />
                                        </div>
                                        <div class="field-group">
                                            <p class="italic">Tracking URL</p>
                                            <input type="url" class="form-control" name="tracking_url"
                                                value="{{ $order_data[0]->tracking_url }}" />
                                        </div>
                                        <div class="field-group">
                                            <p class="italic">Tracking ID</p>
                                            <input type="text" class="form-control" name="tracking_id"
                                                value="{{ $order_data[0]->tracking_id }}" />
                                        </div>
                                    </div>
                                    <div class="payment text-center">
                                        <button type="submit" class="btn">Save Invoice</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('include.footer')
    <script>
        function regenerateInvoiceNumber() {
            const randomNumber = Math.floor(10000000 + Math.random() * 90000000); // 8-digit random number
            document.getElementById('invoice-number').value = `INOOH${randomNumber}`;
        }

        document.getElementById('invoice-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const feedback = document.getElementById('feedback');
            const phoneNumber = document.querySelector('input[name="phone_number"]').value;
            const pincode = document.querySelector('input[name="pincode"]').value;

            // Client-side validation
            if (!/^[0-9]{10}$/.test(phoneNumber)) {
                feedback.style.display = 'block';
                feedback.className = 'alert alert-danger';
                feedback.textContent = 'Phone number must be 10 digits.';
                setTimeout(() => feedback.style.display = 'none', 5000);
                return;
            }
            if (pincode && !/^[0-9]{6}$/.test(pincode)) {
                feedback.style.display = 'block';
                feedback.className = 'alert alert-danger';
                feedback.textContent = 'Pincode must be 6 digits.';
                setTimeout(() => feedback.style.display = 'none', 5000);
                return;
            }

            const formData = new FormData(this);
            formData.append('order_id', '{{ $order_data[0]->orderid }}');

            fetch('{{ route('invoice.save') }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    }
                })
                .then(response => response.json())
                .then(data => {
                    window.location.href = `{{ url('/') }}/view-invoice/${data.orderid}`;
                })
                .catch(error => {
                    feedback.style.display = 'block';
                    feedback.className = 'alert alert-danger';
                    feedback.textContent = 'An error occurred. Please try again.';
                    setTimeout(() => feedback.style.display = 'none', 5000);
                });
        });
    </script>
</body>

</html>
