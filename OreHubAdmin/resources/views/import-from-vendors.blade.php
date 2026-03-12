<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>Import Ores | Ore Hub Admin</title>
</head>

<body>
    <main id="main-wrapper" class="main-wrapper">
        @include('include.headernav')
        @include('include.sidenav')
        <div id="app-content">
            <div class="app-content-area">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <div class="card">
                                <div class="card-header d-md-flex border-bottom-0">
                                    <div class="flex-grow-1">
                                        <h4 class="mb-0">Ore Import Order Details</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form id="orderForm" class="row g-3 needs-validation"
                                        action="{{ url('/') }}/import-vendors-post" enctype="multipart/form-data"
                                        method="post" novalidate>
                                        @csrf
                                        <!-- Product Selection -->
                                        <div class="col-md-6">
                                            <label for="product" class="form-label text-sm font-medium">Select
                                                Product</label>
                                            <select id="product" name="product" class="form-select" required>
                                                <option value="" disabled selected>Select a product</option>
                                                @foreach ($product_list as $product)
                                                    <option value="{{ $product->id }}">{{ $product->name }}
                                                        ({{ $product->category_name }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a product.</div>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="col-md-6">
                                            <label for="quantity" class="form-label text-sm font-medium">Quantity
                                                (Ton)</label>
                                            <input type="number" id="quantity" name="quantity" min="1"
                                                step="1" class="form-control" required>
                                            <div class="invalid-feedback">Please enter a valid quantity (minimum 1 ton).
                                            </div>
                                        </div>

                                        <!-- Order Date -->
                                        <div class="col-md-4">
                                            <label for="orderDate" class="form-label text-sm font-medium">Order
                                                Date</label>
                                            <input type="date" id="orderDate" name="orderDate" class="form-control"
                                                max="{{ date('Y-m-d') }}" required>
                                            <div class="invalid-feedback">Please select a valid order date (not in the
                                                future).</div>
                                        </div>

                                        <!-- Price Per Unit -->
                                        <div class="col-md-4">
                                            <label for="UnitPrice" class="form-label text-sm font-medium">Purchase Price
                                                / (Ton)</label>
                                            <input type="number" id="UnitPrice" name="UnitPrice" min="0.01"
                                                step="0.01" class="form-control" required>
                                            <div class="invalid-feedback">Please enter a valid price (minimum 0.01).
                                            </div>
                                        </div>

                                        <!-- Vendor Selection -->
                                        <div class="col-md-4">
                                            <label for="vendor" class="form-label text-sm font-medium">Select
                                                Vendor</label>
                                            <select id="vendor" name="vendor" class="form-select" required>
                                                <option value="" disabled selected>Select a vendor</option>
                                                @foreach ($vendor_list as $vendor)
                                                    <option value="{{ $vendor->vendor_id }}">{{ $vendor->firstname }}
                                                        {{ $vendor->lastname }}</option>
                                                @endforeach
                                            </select>
                                            <div class="invalid-feedback">Please select a vendor.</div>
                                        </div>

                                        <!-- Add to Original Stock -->
                                        {{-- <div class="col-md-6 d-flex align-items-center">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="addToStock"
                                                    name="addToStock">
                                                <label class="form-check-label ms-2 text-sm" for="addToStock">Add to
                                                    Original Stock</label>
                                            </div>
                                        </div> --}}

                                        <!-- Document Upload (Optional) -->
                                        <div class="col-md-12">
                                            <label for="document" class="form-label text-sm font-medium">Upload Document
                                                (Optional)</label>
                                            <input type="file" id="document" name="document"
                                                accept=".pdf,.doc,.docx" class="form-control">
                                            <div class="invalid-feedback">Please upload a valid document (.pdf, .doc,
                                                .docx, max 5MB).</div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-primary" id="submitOrder">Submit
                                                Order</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('include.footer')

        <!-- Bootstrap Validation JavaScript -->
        <script>
            // Bootstrap form validation
            (function() {
                'use strict';
                // Fetch the form to apply custom Bootstrap validation
                const form = document.getElementById('orderForm');
                const fileInput = document.getElementById('document');

                form.addEventListener('submit', function(event) {
                    let isValid = true;

                    // Check form validity using HTML5 validation (excludes file input since it's optional)
                    if (!form.checkValidity()) {
                        isValid = false;
                    }

                    // Custom validation for file input (only if a file is provided)
                    if (fileInput.files.length > 0) {
                        const file = fileInput.files[0];
                        const allowedTypes = ['application/pdf', 'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                        ];
                        const maxSize = 5 * 1024 * 1024; // 5MB in bytes

                        if (!allowedTypes.includes(file.type)) {
                            fileInput.classList.add('is-style');
                            fileInput.classList.remove('is-valid');
                            isValid = false;
                        } else if (file.size > maxSize) {
                            fileInput.classList.add('is-invalid');
                            fileInput.classList.remove('is-valid');
                            isValid = false;
                        } else {
                            fileInput.classList.add('is-valid');
                            fileInput.classList.remove('is-invalid');
                        }
                    }

                    // Apply Bootstrap validation styles
                    form.classList.add('was-validated');

                    // Prevent form submission if invalid
                    if (!isValid) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                }, false);

                // Real-time validation for UnitPrice to prevent negative values
                const unitPriceInput = document.getElementById('UnitPrice');
                unitPriceInput.addEventListener('input', function() {
                    if (unitPriceInput.value < 0.01) {
                        unitPriceInput.classList.add('is-invalid');
                        unitPriceInput.classList.remove('is-valid');
                    } else {
                        unitPriceInput.classList.add('is-valid');
                        unitPriceInput.classList.remove('is-invalid');
                    }
                });

                // Real-time validation for Quantity to prevent negative values
                const quantityInput = document.getElementById('quantity');
                quantityInput.addEventListener('input', function() {
                    if (quantityInput.value < 1) {
                        quantityInput.classList.add('is-invalid');
                        quantityInput.classList.remove('is-valid');
                    } else {
                        quantityInput.classList.add('is-valid');
                        quantityInput.classList.remove('is-invalid');
                    }
                });
            })();
        </script>
    </main>
</body>

</html>
