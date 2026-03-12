<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>Customers | Ore Hub Admin</title>

    <style>
        .alignItem {
            position: relative;
            top: -95px;
            float: right;
        }
    </style>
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
                                                    <h3>Customers</h3>
                                                </a>
                                            </div>
                                            <div class="col-md-6 text-lg-end mb-3">
                                                <button class="btn btn-light me-1" id="bulkDeleteBtn" disabled><i
                                                        data-feather="trash-2" class="icon-xs"></i> Bulk Delete</button>
                                                <button class="btn btn-light" id="exportCsvBtn">Export as CSV</button>
                                            </div>

                                            <div class="col-lg-4 col-md-6">
                                                <form id="searchForm" style="display:flex !important;"
                                                    onsubmit="event.preventDefault(); redirectToPrettyURL();">
                                                    @csrf
                                                    @php
                                                        $statusValue = '';
                                                        if (
                                                            request('searchValue') == 'active' ||
                                                            request('searchValue') == 'inactive'
                                                        ) {
                                                            $searchValue = '';
                                                            $statusValue = request('searchValue');
                                                        } elseif (request('searchValue') == 'all') {
                                                            $statusValue = '';
                                                            $searchValue = '';
                                                        } else {
                                                            $searchValue = base64_decode(request('searchValue'));
                                                        }
                                                    @endphp
                                                    <div class="position-relative">
                                                        <input type="search" class="form-control pe-5"
                                                            id="SearchInputFilter"
                                                            placeholder="Search for Name, Email, Phone, Date" required
                                                            value="{{ $searchValue ?? '' }}">
                                                    </div>
                                                    <div class="btn-group" role="group" aria-label="Third group">
                                                        <button type="submit" class="btn btn-primary"><i
                                                                data-feather="search" class="icon-xs"></i></button>
                                                    </div>
                                                </form>
                                            </div>

                                            <div class="col-lg-2 col-md-6 mt-3 mt-md-0 d-flex align-items-center">
                                                <!-- Refresh Button -->
                                                <button type="button" class="btn btn-primary"
                                                    onclick="window.location.href='{{ url('/all-buyers') }}'">
                                                    <i data-feather="rotate-ccw" class="icon-xs"></i>
                                                </button>

                                                <!-- Status Filter Dropdown -->
                                                <select class="form-select" id="statusFilter"
                                                    aria-label="Status filter">
                                                    <option value="all"
                                                        {{ $statusValue !== 'active' && $statusValue !== 'inactive' ? 'selected' : '' }}>
                                                        All Status
                                                    </option>
                                                    <option value="1"
                                                        {{ $statusValue == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="0"
                                                        {{ $statusValue == 'inactive' ? 'selected' : '' }}>In Active
                                                    </option>
                                                </select>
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
                                                                <input class="form-check-input" type="checkbox"
                                                                    id="checkAll">
                                                                <label class="form-check-label" for="checkAll"></label>
                                                            </div>
                                                        </th>
                                                        <th class="ps-1">Buyers Name</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                        <th>Profile %</th>
                                                        <th>Create Date</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($user_list as $data)
                                                        @php
                                                            $bankDetails = json_decode($data->bank_details, true);
                                                        @endphp

                                                        <tr>
                                                            <td class="pe-0">
                                                                <div class="form-check">
                                                                    <input class="form-check-input customer-checkbox"
                                                                        type="checkbox" value="{{ $data->id }}"
                                                                        id="contactCheckbox{{ $data->id }}">
                                                                    <label class="form-check-label"
                                                                        for="contactCheckbox{{ $data->id }}"></label>
                                                                </div>
                                                            </td>
                                                            <td class="ps-1">
                                                                <div class="d-flex align-items-center">
                                                                    <a href="#!">
                                                                        <img src="{{ url('/') }}/images/logos/{{ !empty($data->profile_photo) && file_exists(public_path('images/logos/' . $data->profile_photo)) ? $data->profile_photo : 'defaultuser.png' }}"
                                                                            alt="Image"
                                                                            class="avatar avatar-sm rounded-circle">
                                                                    </a>
                                                                    <div class="ms-2">
                                                                        <h5 class="mb-0">
                                                                            <a href="#!"
                                                                                class="text-inherit">{{ trim("{$data->firstname} {$data->lastname}") ?: 'No Name' }}</a>
                                                                        </h5>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $data->phone_number }}</td>
                                                            <td>{{ $data->email }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center"
                                                                    style="min-width: 150px;">
                                                                    <div class="progress w-100"
                                                                        style="height: 18px; background-color: #f1f1f1;">
                                                                        <div class="progress-bar
                                                                            @if ($data->profile_percentage < 50) bg-danger
                                                                            @elseif($data->profile_percentage < 80) bg-warning
                                                                            @else bg-success @endif"
                                                                            role="progressbar"
                                                                            style="width: {{ $data->profile_percentage }}%;"
                                                                            aria-valuenow="{{ $data->profile_percentage }}"
                                                                            aria-valuemin="0" aria-valuemax="100">
                                                                            {{ $data->profile_percentage }}%
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ \Carbon\Carbon::parse($data->created_at)->format('m/d/Y') }}
                                                            </td>
                                                            <td>
                                                                @if ($data->status == 1)
                                                                    <span
                                                                        class="badge badge-success-soft text-success">Active</span>
                                                                @else
                                                                    <span class="badge badge-danger-soft text-danger">In
                                                                        Active</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <!-- View Button -->
                                                                <a class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip view-customer"
                                                                    data-id="{{ $data->id }}"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#viewUserModal{{ $data->id }}"
                                                                    data-template="viewOne">
                                                                    <i data-feather="eye" class="icon-xs"></i>
                                                                    <div id="viewOne" class="d-none">
                                                                        <span>View Details</span>
                                                                    </div>
                                                                </a>
                                                                <!-- Delete Button (unchanged) -->
                                                                <a class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip delete-customer"
                                                                    data-id="{{ $data->id }}"
                                                                    data-template="trashOne">
                                                                    <i data-feather="trash-2" class="icon-xs"></i>
                                                                    <div id="trashOne" class="d-none">
                                                                        <span>Delete</span>
                                                                    </div>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <!-- Modal -->
                                                        <div class="modal fade" id="viewUserModal{{ $data->id }}"
                                                            tabindex="-1" role="dialog"
                                                            aria-labelledby="myLargeModalLabel{{ $data->id }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-xl"
                                                                style="max-width: 90vw;">
                                                                <div class="modal-content">
                                                                    <div class="modal-header"
                                                                        style="background-color: #ffffff; color: #4f46e5; border-bottom: 2px solid #e2e8f0;">
                                                                        <h5 class="modal-title"
                                                                            id="myLargeModalLabel{{ $data->id }}">
                                                                            User Details</h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body p-4"
                                                                        style="background-color: #f9f9fb;">
                                                                        <div class="user-details card shadow-sm p-4"
                                                                            style="background-color: #ffffff; border: 1px solid #e2e8f0;">
                                                                            <div class="grid grid-cols-2 gap-4"
                                                                                style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                                                                                <!-- User Info Section -->
                                                                                <div class="p-3 border rounded"
                                                                                    style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                                    <h6 style="color: #4f46e5;">User
                                                                                        Information</h6>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">Username:</strong>
                                                                                        <span>{{ trim("{$data->firstname} {$data->lastname}") ?: 'No Name' }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">User
                                                                                            ID:</strong>
                                                                                        <span>{{ $data->id }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-2 mt-2 d-flex align-items-center alignItem">
                                                                                        <a href="#!">
                                                                                            <img src="{{ url('/') }}/images/logos/{{ !empty($data->profile_photo) && file_exists(public_path('images/logos/' . $data->profile_photo)) ? $data->profile_photo : 'defaultuser.png' }}"
                                                                                                alt="Image"
                                                                                                class="avatar avatar-sm rounded-circle avatarTwo">
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Aadhaar Details -->
                                                                                <div class="p-3 border rounded"
                                                                                    style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                                    <h6 style="color: #4f46e5;">Aadhaar
                                                                                        Details</h6>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">Aadhaar
                                                                                            Number:</strong>
                                                                                        <span>{{ $data->aadhar_number ?? 'Not Provided' }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">Aadhaar
                                                                                            Document:</strong>
                                                                                        <span>{{ $data->aadhar_document ?? 'Update Aadhaar Documents' }}</span>
                                                                                        @if (!empty($data->aadhar_document))
                                                                                            <a href="{{ url('/') }}/assets/documents/{{ $data->aadhar_document }}"
                                                                                                class="btn btn-sm btn-outline-info ms-2"
                                                                                                target="_blank">
                                                                                                <i data-feather="eye"
                                                                                                    class="icon-xs me-1"></i>View
                                                                                            </a>
                                                                                            <a href="{{ url('/') }}/assets/documents/{{ $data->aadhar_document }}"
                                                                                                class="btn btn-sm ms-2"
                                                                                                style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                                download>
                                                                                                <i data-feather="download"
                                                                                                    class="icon-xs me-1"></i>Download
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <!-- PAN Details -->
                                                                                <div class="p-3 border rounded"
                                                                                    style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                                    <h6 style="color: #4f46e5;">PAN
                                                                                        Details</h6>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">PAN
                                                                                            Number:</strong>
                                                                                        <span>{{ $data->pan_number ?? 'Not Provided' }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">PAN
                                                                                            Document:</strong>
                                                                                        <span>{{ $data->pan_document ?? 'Update Pan Document' }}</span>
                                                                                        @if (!empty($data->pan_document))
                                                                                            <a href="{{ url('/') }}/assets/documents/{{ $data->pan_document }}"
                                                                                                class="btn btn-sm btn-outline-info ms-2"
                                                                                                target="_blank">
                                                                                                <i data-feather="eye"
                                                                                                    class="icon-xs me-1"></i>View
                                                                                            </a>
                                                                                            <a href="{{ url('/') }}/assets/documents/{{ $data->pan_document }}"
                                                                                                class="btn btn-sm ms-2"
                                                                                                style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                                download>
                                                                                                <i data-feather="download"
                                                                                                    class="icon-xs me-1"></i>Download
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <!-- GST Details -->
                                                                                <div class="p-3 border rounded"
                                                                                    style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                                    <h6 style="color: #4f46e5;">GST
                                                                                        Details</h6>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">GST
                                                                                            Number:</strong>
                                                                                        <span>{{ $data->gst_number ?? 'Not Provided' }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">GST
                                                                                            Document:</strong>
                                                                                        <span>{{ $data->gst_document ?? 'Upload Gst Documents' }}</span>
                                                                                        @if (!empty($data->gst_document))
                                                                                            <a href="{{ url('/') }}/assets/documents/{{ $data->gst_document }}"
                                                                                                class="btn btn-sm btn-outline-info ms-2"
                                                                                                target="_blank">
                                                                                                <i data-feather="eye"
                                                                                                    class="icon-xs me-1"></i>View
                                                                                            </a>
                                                                                            <a href="{{ url('/') }}/assets/documents/{{ $data->gst_document }}"
                                                                                                class="btn btn-sm ms-2"
                                                                                                style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                                download>
                                                                                                <i data-feather="download"
                                                                                                    class="icon-xs me-1"></i>Download
                                                                                            </a>
                                                                                        @endif
                                                                                    </div>
                                                                                </div>
                                                                                <!-- Bank Details -->
                                                                                <div class="p-3 border rounded"
                                                                                    style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                                    <h6 style="color: #4f46e5;">Bank
                                                                                        Details</h6>
                                                                                    @if (is_array($bankDetails))
                                                                                        @foreach ($bankDetails as $key => $details)
                                                                                            <div
                                                                                                class="mt-2 d-flex align-items-center">
                                                                                                <strong
                                                                                                    class="text-muted me-2"
                                                                                                    style="min-width: 100px;">{{ ucwords(str_replace('_', ' ', $key)) }}:</strong>
                                                                                                <span>{{ $details ?? 'Not Provided' }}</span>
                                                                                            </div>
                                                                                        @endforeach
                                                                                        <div
                                                                                            class="mt-2 d-flex align-items-center">
                                                                                            <strong
                                                                                                class="text-muted me-2"
                                                                                                style="min-width: 100px;">Bank
                                                                                                Document:</strong>
                                                                                            <span>{{ $data->bank_documents ?? 'Update Bank Document' }}</span>
                                                                                            @if (!empty($data->bank_documents))
                                                                                                <a href="{{ url('/') }}/assets/documents/{{ $data->bank_documents }}"
                                                                                                    class="btn btn-sm btn-outline-info ms-2"
                                                                                                    target="_blank">
                                                                                                    <i data-feather="eye"
                                                                                                        class="icon-xs me-1"></i>View
                                                                                                </a>
                                                                                                <a href="{{ url('/') }}/assets/documents/{{ $data->bank_documents }}"
                                                                                                    class="btn btn-sm ms-2"
                                                                                                    style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                                    download>
                                                                                                    <i data-feather="download"
                                                                                                        class="icon-xs me-1"></i>Download
                                                                                                </a>
                                                                                            @endif
                                                                                        </div>
                                                                                    @else
                                                                                        <div
                                                                                            class="mt-2 d-flex align-items-center">
                                                                                            <strong
                                                                                                class="text-muted me-2"
                                                                                                style="min-width: 100px;">Bank
                                                                                                Details:</strong>
                                                                                            <span>Not Provided</span>
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                                <!-- Address -->
                                                                                <div class="p-3 border rounded"
                                                                                    style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                                    <h6 style="color: #4f46e5;">Address
                                                                                    </h6>
                                                                                    <div
                                                                                        class="mt-2 d-flex align-items-center">
                                                                                        <strong class="text-muted me-2"
                                                                                            style="min-width: 100px;">Address:</strong>
                                                                                        <span>{{ $data->address ?? 'Update Address' }}</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer"
                                                                        style="border-top: 1px solid #e2e8f0;">
                                                                        <button type="button"
                                                                            class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- Modal End -->
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card-footer d-md-flex justify-content-between align-items-center">
                                        <span>Showing {{ $user_list->firstItem() }} to {{ $user_list->lastItem() }} of
                                            {{ $user_list->total() }} entries</span>
                                        <nav class="mt-2 mt-md-0 paginate">
                                            {{ $user_list->appends(request()->query())->links('pagination::bootstrap-5') }}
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

    <script>
        $(document).ready(function() {
            $('#checkAll').on('change', function() {
                $('.customer-checkbox').prop('checked', $(this).prop('checked'));
                toggleBulkDeleteButton();
            });
            $(document).on('change', '.customer-checkbox', function() {
                toggleBulkDeleteButton();
            });

            function toggleBulkDeleteButton() {
                const checkedCount = $('.customer-checkbox:checked').length;
                $('#bulkDeleteBtn').prop('disabled', checkedCount === 0);
            }
            //search filter
            let warningShown = false;

            $('#searchInput').on('input', function() {
                let query = $(this).val().trim();
                const status = $('#statusFilter').val();

                if (query.length > 0 && query.length < 3) {
                    if (!warningShown) {
                        alertify.warning('Please enter at least 3 characters to search');
                        warningShown = true;
                    }
                    return;
                } else {
                    warningShown = false;
                }

                const malformedDatePattern = /^(\d{2})\/(\d{2})-(\d{4})$/;
                if (malformedDatePattern.test(query)) {
                    const match = query.match(malformedDatePattern);
                    const [_, mm, dd, yyyy] = match;
                    query = `${yyyy}-${mm}-${dd}`;
                    $('#searchInput').val(query);
                }

                const isDate = /^\d{4}-\d{2}-\d{2}$/.test(query);
                if (query.includes('-') && !isDate) {
                    if (!warningShown) {
                        alertify.warning('Please enter date in YYYY-MM-DD format');
                        warningShown = true;
                    }
                    return;
                } else {
                    warningShown = false;
                }

                const isPhoneLike = /^[\d\-\s]+$/.test(query);
                if (isPhoneLike && query.length >= 7) {
                    query = query.replace(/\D/g, '');
                    if (query.length < 10) {
                        if (!warningShown) {
                            alertify.warning('Please enter a valid 10-digit phone number');
                            warningShown = true;
                        }
                        return;
                    }
                    $('#searchInput').val(query);
                } else {
                    warningShown = false;
                }

                const validPatterns = [
                    /^name:.+/i,
                    /^email:.+@.+\..+/i,
                    /^\d{10}$/,
                    /^\d{4}-\d{2}-\d{2}$/,
                    /^.+$/
                ];

                const isValid = validPatterns.some(pattern => pattern.test(query));
                if (!isValid && query.length > 0) {
                    if (!warningShown) {
                        alertify.warning(
                            'Invalid search. Use "name:John", "email:user@site.com", or valid date/number'
                        );
                        warningShown = true;
                    }
                    return;
                }

                warningShown = false;
                filterTable(query, status);
            });

            $('#statusFilter').on('change', function() {
                let status = $(this).val(); // Get selected value

                // Trim the value in case it's not clean
                status = status.trim();

                if (status !== '') {
                    let searchValue = '';

                    if (status === '1') {
                        searchValue = 'active';
                    } else if (status === '0') {
                        searchValue = 'inactive';
                    } else {
                        searchValue = status; // fallback for any other custom status
                    }

                    // Redirect to the filtered URL
                    window.location.href = `/OreHubAdmin/all-buyers/${searchValue}`;
                }
            });
            // function filterTable(query, status) {
            //     $.ajax({
            //         url: '{{ route('customers.filter') }}',
            //         method: 'GET',
            //         data: {
            //             search: query,
            //             status: status
            //         },
            //         success: function(response) {
            //             $('#customerTable tbody').html(response.html);
            //             $('.paginate').html(response.pagination);
            //         },
            //         error: function() {
            //             alertify.error('Error filtering data');
            //         }
            //     });
            // }

            //single user delete
            $('.delete-customer').on('click', function(e) {
                e.preventDefault();
                const customerId = $(this).data('id');

                alertify.confirm(
                    'Delete Customer',
                    'Are you sure you want to delete this customer?',
                    function() {
                        // Confirmed
                        $.ajax({
                            url: '{{ route('customers.delete') }}',
                            method: 'POST',
                            data: {
                                id: customerId,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $(`#contactCheckbox${customerId}`).closest('tr')
                                        .remove();
                                    alertify.success('Customer deleted successfully');
                                } else {
                                    alertify.error('Error deleting customer');
                                }
                            },
                            error: function() {
                                alertify.error('Error deleting customer');
                            }
                        });
                    },
                    function() {
                        // Canceled
                        alertify.message('Delete canceled');
                    }
                ).set('labels', {
                    ok: 'Yes',
                    cancel: 'No'
                });
            });
            // Bulk delete
            $('#bulkDeleteBtn').on('click', function() {
                const selectedIds = $('.customer-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (selectedIds.length === 0) {
                    alertify.warning('Please select at least one customer to delete');
                    return;
                }

                alertify.confirm(
                    'Bulk Delete',
                    `Are you sure you want to delete ${selectedIds.length} customer(s)?`,
                    function() {
                        // Confirmed
                        $.ajax({
                            url: '{{ route('customers.bulkDelete') }}',
                            method: 'POST',
                            data: {
                                ids: selectedIds,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('.customer-checkbox:checked').closest('tr').remove();
                                    $('#checkAll').prop('checked', false);
                                    toggleBulkDeleteButton();
                                    alertify.success(
                                        'Selected customers deleted successfully');
                                } else {
                                    alertify.error('Error deleting customers');
                                }
                            },
                            error: function() {
                                alertify.error('Error deleting customers');
                            }
                        });
                    },
                    function() {
                        // Cancelled
                        alertify.message('Bulk delete cancelled');
                    }
                ).set('labels', {
                    ok: 'Yes',
                    cancel: 'No'
                });
            });
            // Export as CSV
            $('#exportCsvBtn').on('click', function() {
                window.location.href = '{{ route('customers.export') }}';
            });

            feather.replace();
        });
    </script>

    <script>
        function redirectToPrettyURL() {
            const searchValue = document.getElementById("SearchInputFilter").value.trim();
            if (searchValue !== '') {
                const base64Encoded = btoa(searchValue);
                const encoded = encodeURIComponent(base64Encoded);
                window.location.href = `/OreHubAdmin/all-buyers/${encoded}`;
            }
        }
    </script>

</body>

</html>
