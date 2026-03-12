<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>View Invoice | Ore Hub Admin</title>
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
            background-color: #4c38cc;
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
            background-color: #4c38cc;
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

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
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
                                <div class="invoice-header">
                                    <img src="{{ url('/') }}/images/logos/ore_hub_admin.png"
                                        alt="Company Logo" />
                                    <h1>Invoice</h1>
                                </div>
                                <div class="invoice-details">
                                    <div>
                                        <p class="text-light date">Invoice Date</p>
                                        <p class="font-bold">{{ \Carbon\Carbon::parse($order_data->invoice_date)->format('F d, Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-light date">Invoice NO.</p>
                                        <p class="font-bold">{{ $order_data->invoice_number }}</p>
                                    </div>
                                    <div>
                                        <p class="font-bold">ORDER ID : {{ $order_data->order_id }}</p>
                                        <p>Order By : {{ $order_data->order_by }}</p>
                                        <p class="font-bold">Order Date : {{ \Carbon\Carbon::parse($order_data->order_date)->format('F d, Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p>Number: {{ $order_data->phone_number }}</p>
                                        <p>Email: {{ $order_data->email }}</p>
                                        <p>
                                            {{ $order_data->address }}
                                            @if ($order_data->state || $order_data->country || $order_data->pincode)
                                                , {{ implode(', ', array_filter([$order_data->state, $order_data->country, $order_data->pincode])) }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="table--box">
                                    <table class="table" role="grid" aria-describedby="invoice-table-description">
                                        <caption id="invoice-table-description" class="sr-only">Invoice product details including product name, quantity, and purchase price.</caption>
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Product Name</th>
                                                <th scope="col" class="text-center">Qty(Ton)</th>
                                                <th scope="col" class="text-center">Purchase Price(₹)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($product_data as $key => $value)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td class="text-center">{{ $value->product_name }}</td>
                                                    <td class="text-center">{{ $value->product_quantity }}</td>
                                                    <td class="text-center">{{ number_format($value->product_purchase_price, 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center">No products found.</td>
                                                </tr>
                                            @endforelse
                                            @if ($product_data->isNotEmpty())
                                                <tr class="total-row">
                                                    <td colspan="3"></td>
                                                    <td class="text-right font-bold" style="text-align: center">
                                                        Total: ₹{{ number_format($product_data->sum(fn($product) => $product->product_quantity * $product->product_purchase_price), 2) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                                <div class="notes">
                                    <h5>Shipment Partner Details</h5>
                                    <p class="italic">Name : {{ $order_data->shipment_partner }}</p>
                                    <p class="italic">Tracking URL : <a href="{{ $order_data->tracking_url }}" target="_blank" rel="noopener">{{ $order_data->tracking_url }}</a></p>
                                    <p class="italic">Tracking ID : {{ $order_data->tracking_id }}</p>
                                </div>
                                <div class="payment text-center">
                                    <a href="{{ url('/download-invoice/' . $order_data->order_id) }}"
                                        class="btn">
                                        Download Invoice as PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('include.footer')
</body>

</html>