<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />

    @include('include.header')

    <title>Dashboard | Ore Hub Admin</title>
</head>

<body>
    <!-- Wrapper -->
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
                        <!-- row -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-md-flex border-bottom-0">
                                        <div class="flex-grow-1">
                                            <a href="{{ url('/') }}/add-products-view" class="btn btn-primary">+
                                                Add
                                                Product</a>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table id="example" class="table text-nowrap table-centered mt-0"
                                                style="width: 100%">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="pe-0">
                                                        </th>
                                                        <th class="ps-1">Product</th>
                                                        <th>Category</th>
                                                        <th>Added Date</th>
                                                        <th>Price</th>
                                                        <th>Quantity</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($product_list as $list)
                                                        <tr>
                                                            <td class="pe-0">
                                                            </td>
                                                            <td class="ps-0">
                                                                <div
                                                                    class="d-flex align-items-center position-relative">
                                                                    <div class="image-popup-wrapper position-relative">
                                                                        <img src="{{ url('public/images/ProductMainImages/' . (!empty($list->product_image) && file_exists(public_path('images/ProductMainImages/' . $list->product_image)) ? $list->product_image : 'defaultproduct.png')) }}"
                                                                            alt=""
                                                                            class="img-4by3-sm rounded-3 image-thumbnail" />

                                                                        <!-- Popup image -->
                                                                        <div class="image-popup">
                                                                            <img src="{{ url('public/images/ProductMainImages/' . (!empty($list->product_image) && file_exists(public_path('images/ProductMainImages/' . $list->product_image)) ? $list->product_image : 'defaultproduct.png')) }}"
                                                                                alt="Full Image" />
                                                                        </div>
                                                                    </div>

                                                                    <div class="ms-3">
                                                                        <h5 class="mb-0">
                                                                            <a href="#!"
                                                                                class="text-inherit">{{ $list->name }}</a>
                                                                        </h5>
                                                                        @php
                                                                            $gallery_images = DB::table(
                                                                                'product_images',
                                                                            )
                                                                                ->where('product_id', $list->id)
                                                                                ->pluck('image_url');
                                                                        @endphp
                                                                        @php
                                                                            $gallery_images = DB::table(
                                                                                'product_images',
                                                                            )
                                                                                ->where('product_id', $list->id)
                                                                                ->pluck('image_url');
                                                                        @endphp

                                                                        <span class="d-flex align-items-center gap-1">
                                                                            @foreach ($gallery_images->take(3) as $image)
                                                                                @php
                                                                                    $imgPath =
                                                                                        'images/ProductGalleryImages/' .
                                                                                        $image;
                                                                                    $imgSrc = file_exists(
                                                                                        public_path($imgPath),
                                                                                    )
                                                                                        ? $image
                                                                                        : 'defaultproduct.png';
                                                                                @endphp

                                                                                <div class="image-popup-wrapper"
                                                                                    style="width:20px; height:20px;">
                                                                                    <img src="{{ url('public/images/ProductGalleryImages/' . $imgSrc) }}"
                                                                                        alt="Gallery Image"
                                                                                        style="width: 20px; height: 20px; object-fit: cover; border-radius: 50%; border: 1px solid #ddd;"
                                                                                        title="Gallery Image" />
                                                                                    <div class="image-popup">
                                                                                        <img src="{{ url('public/images/ProductGalleryImages/' . $imgSrc) }}"
                                                                                            alt="Full Image" />
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                            @if ($gallery_images->count() > 3)
                                                                                <span>...</span>
                                                                            @endif
                                                                        </span>

                                                                    </div>
                                                                </div>
                                                            </td>

                                                            <td>{{ $list->category_name }}</td>
                                                            <td>{{ \Carbon\Carbon::parse($list->created_at)->format('m/d/Y') }}
                                                            <td>₹{{ $list->price_per_unit }}</td>
                                                            <td>{{ $list->total_stock }} {{ $list->unit }}</td>
                                                            </td>
                                                            <td class="status">
                                                                @if ($list->status == 1)
                                                                    <span class="badge badge-success-soft">Active</span>
                                                                @else
                                                                    <span
                                                                        class="badge badge-danger-soft">Inactive</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <!-- Toggle switch for status -->
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input status-toggle"
                                                                        type="checkbox" role="switch"
                                                                        id="in_stock_{{ $list->id }}"
                                                                        name="in_stock" data-id="{{ $list->id }}"
                                                                        {{ $list->status === '1' ? 'checked' : '' }}>
                                                                </div>

                                                                <!-- Edit button (optional) -->
                                                                <a href="{{ url('/') }}/edit-product/{{ $list->id }}"
                                                                    class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip"
                                                                    data-template="editOne">
                                                                    <i data-feather="edit" class="icon-xs"></i>
                                                                    <div id="editOne" class="d-none">
                                                                        <span>Edit</span>
                                                                    </div>
                                                                </a>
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

    @include('include.footer');
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.status-toggle').forEach(function(toggle) {
                toggle.addEventListener('change', function(e) {
                    const checkbox = e.target;
                    const itemId = checkbox.getAttribute('data-id');
                    const isChecked = checkbox.checked;
                    const newStatus = isChecked ? '1' : '0';

                    // Temporarily revert until confirmation
                    checkbox.checked = !isChecked;

                    alertify.confirm(
                        "Change Product Status",
                        `Are you sure you want to mark this item as <b>${newStatus === '1' ? 'Active' : 'Inactive'}</b>?`,
                        function() {
                            $.ajax({
                                url: "{{ url('/update-product-status') }}",
                                type: "POST",
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    id: itemId,
                                    status: newStatus
                                },
                                success: function(response) {
                                    if (response.success) {
                                        checkbox.checked =
                                            isChecked;
                                        let row = checkbox.closest(
                                            'tr');
                                        let statusTd = row.querySelector(
                                            'td.status'
                                        );

                                        if (isChecked) {
                                            statusTd.innerHTML =
                                                '<span class="badge badge-success-soft">Active</span>';
                                        } else {
                                            statusTd.innerHTML =
                                                '<span class="badge badge-danger-soft">Inactive</span>';
                                        }

                                        alertify.success("Status updated.");
                                    } else {
                                        checkbox.checked = !
                                            isChecked;
                                        alertify.error("Failed to update status.");
                                    }
                                },
                                error: function() {
                                    alertify.error("Server error occurred.");
                                }
                            });
                        },
                        function() {
                            alertify.message("Status change cancelled");
                        }
                    );
                });
            });
        });
    </script>

</body>

</html>
