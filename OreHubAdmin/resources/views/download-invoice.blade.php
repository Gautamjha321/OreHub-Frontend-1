<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    <title>Invoice | Ore Hub</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 0;
            padding: 30px;
            color: #333;
            background-color: #fff;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 14px;
            line-height: 24px;
        }

        .header-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .header-bg {
            background: #624bff;
            color: #fff;
            padding: 20px;
        }

        .logo {
            height: 60px;
        }

        .details-table {
            width: 100%;
            margin-bottom: 40px;
        }

        .details-table td {
            vertical-align: top;
            width: 50%;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th {
            background: #624bff;
            color: #fff;
            padding: 10px;
            text-align: left;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .total-row {
            font-weight: bold;
            background: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .blue-text {
            color: #624bff;
        }

        .shipment-box {
            margin-top: 30px;
            padding: 15px;
            border: 1px solid #eee;
            background: #fbfbfb;
        }
    </style>
</head>

<body>
    <table class="header-table">
        <tr>
            <td class="header-bg">
                <table width="100%">
                    <tr>
                        <td>
                            @php
                                $logoPath = public_path('images/logos/ore_hub_admin.png');
                                $logoData = '';
                                if (file_exists($logoPath)) {
                                    $logoData = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
                                }
                            @endphp
                            @if($logoData)
                                <img src="{{ $logoData }}" class="logo" alt="Logo">
                            @endif
                        </td>
                        <td class="text-right">
                            <h1 style="margin:0; font-size: 28px;">INVOICE</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="details-table">
        <tr>
            <td>
                <p><span class="blue-text font-bold">Invoice Date:</span> {{ \Carbon\Carbon::parse($order_data->invoice_date)->format('F d, Y') }}</p>
                <p><span class="blue-text font-bold">Invoice NO:</span> {{ $order_data->invoice_number }}</p>
            </td>
            <td class="text-right">
                <p class="font-bold">ORDER ID: {{ $order_data->order_id }}</p>
                <p>Order Date: {{ \Carbon\Carbon::parse($order_data->order_date)->format('F d, Y') }}</p>
            </td>
        </tr>
        <tr>
            <td style="padding-top: 20px;">
                <p class="font-bold blue-text">Billing Details</p>
                <p>{{ $order_data->order_by }}</p>
                <p>{{ $order_data->email }}</p>
                <p>{{ $order_data->phone_number }}</p>
            </td>
            <td class="text-right" style="padding-top: 20px;">
                <p class="font-bold blue-text">Address</p>
                <p>{{ $order_data->address }}</p>
                <p>
                    {{ implode(', ', array_filter([$order_data->state, $order_data->country, $order_data->pincode])) }}
                </p>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th class="text-right">Qty (Ton)</th>
                <th class="text-right">Price (₹)</th>
                <th class="text-right">Subtotal (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($product_data as $key => $value)
                @php
                    $subtotal = $value->product_quantity * $value->product_purchase_price;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $value->product_name }}</td>
                    <td class="text-right">{{ $value->product_quantity }}</td>
                    <td class="text-right">{{ number_format($value->product_purchase_price, 2) }}</td>
                    <td class="text-right">{{ number_format($subtotal, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Grand Total:</td>
                <td class="text-right">₹{{ number_format($product_data->sum(fn($p) => $p->product_quantity * $p->product_purchase_price), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="shipment-box">
        <p class="font-bold blue-text">Shipment Details</p>
        <p><strong>Partner:</strong> {{ $order_data->shipment_partner }}</p>
        <p><strong>Tracking ID:</strong> {{ $order_data->tracking_id }}</p>
        @if($order_data->tracking_url)
            <p><strong>Tracking URL:</strong> {{ $order_data->tracking_url }}</p>
        @endif
    </div>

    <div style="margin-top: 50px; text-align: center; color: #888; font-size: 12px;">
        <p>This is a computer-generated invoice. No signature is required.</p>
        <p>&copy; {{ date('Y') }} Ore Hub. All rights reserved.</p>
    </div>
</body>

</html>
