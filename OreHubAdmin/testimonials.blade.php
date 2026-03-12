<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <!-- Include Alertify.js CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <!-- Include jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <title>Testimonials | Ore Hub Admin</title>
    <style>
        .alignItem {
            position: relative;
            top: -95px;
            float: right;
        }

        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            border-radius: 0.3rem;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
        }

        .add-tst {
            width: 168px;
            padding: 7px;
        }
    </style>
</head>

@php
    use Illuminate\Support\Facades\File;
@endphp

<body>
    <main id="main-wrapper" class="main-wrapper">
        @include('include.headernav')
        @include('include.sidenav')

        <div id="app-content">
            <!-- Container fluid -->
            <div class="app-content-area">
                <div class="container-fluid">
                    <div>
                        <!-- row -->
                        <div class="row">
                            <div class="col-12">
                                <!-- card -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <div class="row justify-content-between">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="input-group">
                                                    <input type="search" class="form-control" id="searchInput"
                                                        placeholder="Search for name, designation, company, or testimonial">
                                                    <button class="btn btn-primary" id="searchButton">
                                                        <i data-feather="search" class="icon-xs"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-6 mt-3 mt-md-0">
                                                <button class="btn btn-primary add-tst" data-bs-toggle="modal"
                                                    data-bs-target="#addTestimonialModal">
                                                    <i data-feather="plus" class="icon-xs me-2"></i>Add Testimonial
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive table-card">
                                            <table class="table text-nowrap mb-0 table-centered table-hover"
                                                id="testimonials-table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="pe-0">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="" id="checkAll">
                                                                <label class="form-check-label" for="checkAll"></label>
                                                            </div>
                                                        </th>
                                                        <th class="ps-1">Name</th>
                                                        <th>Designation</th>
                                                        <th>Company</th>
                                                        <th>Testimonial</th>
                                                        <th>Create Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($testimonials as $testimonial)
                                                        <tr id="testimonial-{{ $testimonial->id }}">
                                                            <td class="pe-0">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        value="{{ $testimonial->id }}"
                                                                        id="contactCheckbox{{ $testimonial->id }}">
                                                                    <label class="form-check-label"
                                                                        for="contactCheckbox{{ $testimonial->id }}"></label>
                                                                </div>
                                                            </td>
                                                            <td class="ps-1">
                                                                <div class="d-flex align-items-center">
                                                                    @php

                                                                        $externalImagePath =
                                                                            'D:/OdishaOreHub/src/assets/image/' .
                                                                            $testimonial->image;
                                                                        $defaultImageUrl = url(
                                                                            'public/images/logos/defaultuser.png',
                                                                        );

                                                                        $imageUrl =
                                                                            !empty($testimonial->image) &&
                                                                            File::exists($externalImagePath)
                                                                                ? 'http://localhost:5173/src/assets/image/' .
                                                                                    $testimonial->image
                                                                                : $defaultImageUrl;
                                                                    @endphp

                                                                    <a href="#!">
                                                                        <img src="{{ $imageUrl }}" alt="Image"
                                                                            class="avatar avatar-sm rounded-circle">
                                                                    </a>
                                                                    <div class="ms-2">
                                                                        <h5 class="mb-0"><a href="#!"
                                                                                class="text-inherit">{{ $testimonial->name }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $testimonial->designation }}</td>
                                                            <td>{{ $testimonial->company }}</td>
                                                            <td>
                                                                @php
                                                                    $words = str_word_count(
                                                                        $testimonial->testimonial,
                                                                        1,
                                                                    );
                                                                    $wordCount = count($words);
                                                                    $shortTestimonial =
                                                                        $wordCount > 3
                                                                            ? implode(' ', array_slice($words, 0, 3)) .
                                                                                '...'
                                                                            : $testimonial->testimonial;
                                                                @endphp
                                                                {{ $shortTestimonial }}
                                                                @if ($wordCount > 10)
                                                                    <a href="javascript:void(0);"
                                                                        class="text-primary view-testimonial"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#viewTestimonialModal"
                                                                        data-id="{{ $testimonial->id }}"
                                                                        data-testimonial="{{ $testimonial->testimonial }}">More</a>
                                                                @endif
                                                            </td>
                                                            <td>{{ \Carbon\Carbon::parse($testimonial->created_at)->format('m/d/Y') }}
                                                            </td>
                                                            <td>
                                                                <a href="javascript:void(0);"
                                                                    class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip delete-testimonial"
                                                                    data-template="delete{{ $testimonial->id }}"
                                                                    data-id="{{ $testimonial->id }}"
                                                                    data-url="{{ route('testimonials.delete', $testimonial->id) }}">
                                                                    <i data-feather="trash-2" class="icon-xs"></i>
                                                                    <div id="delete{{ $testimonial->id }}"
                                                                        class="d-none">
                                                                        <span>Delete</span>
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
                                        <span>Showing {{ $testimonials->firstItem() }} to
                                            {{ $testimonials->lastItem() }} of
                                            {{ $testimonials->total() }} entries</span>
                                        <nav class="mt-2 mt-md-0 paginate">
                                            {{ $testimonials->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Testimonial Modal -->
        <div class="modal fade" id="addTestimonialModal" tabindex="-1" aria-labelledby="addTestimonialModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addTestimonialModalLabel">Add New Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addTestimonialForm" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="designation" class="form-label">Designation</label>
                                <input type="text" class="form-control" id="designation" name="designation"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="company" class="form-label">Company</label>
                                <input type="text" class="form-control" id="company" name="company" required>
                            </div>
                            <div class="mb-3">
                                <label for="testimonial" class="form-label">Testimonial</label>
                                <textarea class="form-control" id="testimonial" name="testimonial" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control" id="image" name="image"
                                    accept="image/*">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submitTestimonial">Save
                            Testimonial</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- View Testimonial Modal -->
        <div class="modal fade" id="viewTestimonialModal" tabindex="-1" aria-labelledby="viewTestimonialModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewTestimonialModalLabel">View Testimonial</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="fullTestimonialText"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        {{-- <a href="#" id="editTestimonialButton" class="btn btn-primary">Edit</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('include.footer')

    <script>
        $(document).ready(function() {
            // Initialize Feather Icons on page load
            feather.replace();

            // Search functionality
            function performSearch() {
                var searchValue = $('#searchInput').val();
                refreshTable(searchValue);
            }

            // Search button click handler
            $('#searchButton').on('click', function(e) {
                e.preventDefault();
                performSearch();
            });

            // Enter key press handler
            $('#searchInput').on('keypress', function(e) {
                if (e.which === 13) { // Enter key
                    e.preventDefault();
                    performSearch();
                }
            });

            // Input change handler to detect when search is cleared
            $('#searchInput').on('input', function() {
                var searchValue = $(this).val();
                if (searchValue === '') {
                    performSearch(); // Trigger search when input is cleared
                }
            });

            // Handle delete button click
            $(document).on('click', '.delete-testimonial', function() {
                var id = $(this).data('id');
                var url = $(this).data('url');

                alertify.confirm(
                    'Confirm Delete',
                    'Are you sure you want to delete this testimonial?',
                    function() {
                        $.ajax({
                            url: url,
                            type: 'GET',
                            data: {
                                "_token": "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#testimonial-' + id).fadeOut(300, function() {
                                        $(this).remove();
                                    });
                                    alertify.success('Testimonial deleted successfully');
                                    performSearch(); // Refresh table with current search
                                } else {
                                    alertify.error('Error deleting testimonial: ' + (
                                        response.message || 'Unknown error'));
                                }
                            },
                            error: function(xhr) {
                                alertify.error('Error deleting testimonial: ' + (xhr
                                    .responseJSON?.message || 'Server error'));
                            }
                        });
                    },
                    function() {
                        alertify.error('Delete cancelled');
                    }
                );
            });

            // Handle add testimonial form submission
            $('#submitTestimonial').on('click', function() {
                var form = $('#addTestimonialForm');
                var formData = new FormData(form[0]);
                formData.append('_token', "{{ csrf_token() }}");

                // Reset previous validation states
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').remove();

                // Get form field values
                var name = $('#name').val().trim();
                var designation = $('#designation').val().trim();
                var company = $('#company').val().trim();
                var testimonial = $('#testimonial').val().trim();
                var image = $('#image')[0].files[0];

                // Validation flags
                var isValid = true;
                var errors = [];

                // Validate Name
                if (!name) {
                    isValid = false;
                    errors.push('Name is required.');
                    $('#name').addClass('is-invalid');
                    $('#name').after('<div class="invalid-feedback">Name is required.</div>');
                } else if (name.length < 2) {
                    isValid = false;
                    errors.push('Name must be at least 2 characters long.');
                    $('#name').addClass('is-invalid');
                    $('#name').after(
                        '<div class="invalid-feedback">Name must be at least 2 characters long.</div>');
                }

                // Validate Designation
                if (!designation) {
                    isValid = false;
                    errors.push('Designation is required.');
                    $('#designation').addClass('is-invalid');
                    $('#designation').after('<div class="invalid-feedback">Designation is required.</div>');
                }

                // Validate Company
                if (!company) {
                    isValid = false;
                    errors.push('Company is required.');
                    $('#company').addClass('is-invalid');
                    $('#company').after('<div class="invalid-feedback">Company is required.</div>');
                }

                // Validate Testimonial
                if (!testimonial) {
                    isValid = false;
                    errors.push('Testimonial is required.');
                    $('#testimonial').addClass('is-invalid');
                    $('#testimonial').after('<div class="invalid-feedback">Testimonial is required.</div>');
                } else if (testimonial.length < 10) {
                    isValid = false;
                    errors.push('Testimonial must be at least 10 characters long.');
                    $('#testimonial').addClass('is-invalid');
                    $('#testimonial').after(
                        '<div class="invalid-feedback">Testimonial must be at least 10 characters long.</div>'
                    );
                }

                // Validate Image (if provided)
                if (image) {
                    var validImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!validImageTypes.includes(image.type)) {
                        isValid = false;
                        errors.push('Image must be a JPEG, PNG, or GIF file.');
                        $('#image').addClass('is-invalid');
                        $('#image').after(
                            '<div class="invalid-feedback">Image must be a JPEG, PNG, or GIF file.</div>'
                        );
                    } else if (image.size > 2 * 1024 * 1024) { // 2MB limit
                        isValid = false;
                        errors.push('Image size must not exceed 2MB.');
                        $('#image').addClass('is-invalid');
                        $('#image').after(
                            '<div class="invalid-feedback">Image size must not exceed 2MB.</div>');
                    }
                }

                // If validation fails, show errors
                if (!isValid) {
                    alertify.error('Please fix the following errors:<br>' + errors.join('<br>'));
                    return;
                }

                // Proceed with AJAX submission if validation passes
                $.ajax({
                    url: "{{ route('testimonials.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $('#addTestimonialModal').modal('hide');
                            form[0].reset();
                            alertify.success('Testimonial added successfully');
                            performSearch(); // Refresh table
                        } else {
                            alertify.error('Error adding testimonial: ' + (response.message ||
                                'Unknown error'));
                        }
                    },
                    error: function(xhr) {
                        alertify.error('Error adding testimonial: ' + (xhr.responseJSON
                            ?.message || 'Server error'));
                    }
                });
            });

            // Handle view testimonial click
            $(document).on('click', '.view-testimonial', function() {
                var testimonialText = $(this).data('testimonial');
                var testimonialId = $(this).data('id');
                $('#fullTestimonialText').text(testimonialText);
                $('#editTestimonialButton').attr('href', "{{ url('testimonials/edit') }}/" +
                    testimonialId);
                $('#viewTestimonialModal').modal('show');
            });

            // Function to refresh table data
            function refreshTable(search = '') {
                $.ajax({
                    url: "{{ route('testimonials.getData') }}",
                    type: 'GET',
                    data: {
                        searchValue: btoa(search),
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#testimonials-table tbody').html($(response).find(
                            '#testimonials-table tbody').html());
                        $('.card-footer nav').html($(response).find('.card-footer nav').html());
                        $('.card-footer span').html($(response).find('.card-footer span').html());
                        feather.replace();
                    },
                    error: function(xhr) {
                        alertify.error('Error fetching table data: ' + (xhr.responseJSON?.message ||
                            'Server error'));
                    }
                });
            }

            // Handle pagination clicks
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                var url = $(this).attr('href');
                var searchValue = $('#searchInput').val();
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: {
                        searchValue: btoa(searchValue),
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#testimonials-table tbody').html($(response).find(
                            '#testimonials-table tbody').html());
                        $('.card-footer nav').html($(response).find('.card-footer nav').html());
                        $('.card-footer span').html($(response).find('.card-footer span')
                            .html());
                        feather.replace();
                    },
                    error: function(xhr) {
                        alertify.error('Error fetching table data: ' + (xhr.responseJSON
                            ?.message ||
                            'Server error'));
                    }
                });
            });
        });
    </script>
</body>

</html>
