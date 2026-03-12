<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>Import Logs | Ore Hub Admin</title>
</head>

<body>

    <main id="main-wrapper" class="main-wrapper">
        @include('include.headernav')
        @include('include.sidenav')
        <div id="app-content">
            <div class="app-content-area">
                <div class="container-fluid">
                    <div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <div class="row justify-content-between">
                                            <div class="col-md-6 mb-3">
                                                <a class="">
                                                    <h3>Import Logs</h3>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table text-nowrap mb-0 table-centered table-hover"
                                                id="customerTable">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="pe-0">
                                                            <div class="form-check">

                                                            </div>
                                                        </th>
                                                        <th class="ps-1">Vendor Name</th>
                                                        <th>Product Name</th>
                                                        <th>Quantity (Ton)</th>
                                                        <th>Price/Unit(₹)</th>
                                                        <th>Added By</th>
                                                        <th>Created Date</th>
                                                        <th>Document</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($import_log as $data)
                                                        <tr>
                                                            <td class="pe-0">
                                                                <div class="form-check">

                                                                </div>
                                                            </td>
                                                            <td class="ps-1">
                                                                {{ $data->vendorFirstname }} {{ $data->vendorLastname }}
                                                            </td>
                                                            <td>{{ $data->pname }}</td>
                                                            <td>{{ $data->total_purcase_quntinty }} tons</td>
                                                            <td>₹{{ number_format($data->price_per_quantinty, 2) }}</td>
                                                            <td>{{ $data->userFirstname }} {{ $data->userLastname }}
                                                            </td>
                                                            <td>{{ \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}
                                                            </td>
                                                            <td>
                                                                @if (!empty($data->product_document) && file_exists(public_path('assets/documents/' . $data->product_document)))
                                                                    <a href="{{ url('public/assets/documents/' . $data->product_document) }}"
                                                                        target="_blank">View</a>
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="card-footer d-md-flex justify-content-between align-items-center">
                                        <span>Showing {{ $import_log->firstItem() }} to {{ $import_log->lastItem() }}
                                            of
                                            {{ $import_log->total() }} entries</span>
                                        <nav class="mt-2 mt-md-0 paginate">
                                            {{ $import_log->appends(request()->query())->links('pagination::bootstrap-5') }}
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

    @include('include.footer')

</body>

</html>
