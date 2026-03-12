<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    <title>Deals | Dash UI - Responsive Bootstrap 5 Admin Dashboard</title>
    @include('include.header')

    <style>
        .task-kanban-container .task-card {
            width: 100%;
        }

        .task-kanban-container {
            overflow: hidden;
        }

        .text-nowrap {
            white-space: wrap !important;
        }

        .bg-success-subtle {
            background-color: #cbd5e1 !important;
            border-color: #b0adb4 !important;
        }

        .avatar-xs {
            height: 2.5rem;
            width: 2.5rem;
        }

        .search-form {
            display: flex;
        }

        .search-icon {
            position: absolute;
            margin-left: 193px;
            margin-top: 7px;
        }

        .allignImg {
            position: relative;
            top: -95px;
            float: right;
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
            <div class="app-content-area kanban-content-area">

                <div class="container-fluid">

                    <div class="row mb-5">
                        <div class="col-12">
                            <div class="d-lg-flex flex-row align-items-center justify-content-between">
                                <div class="mb-3 mb-lg-0">
                                    <form class="search-form" id="dealSearchForm" onsubmit="return false;">
                                        <i data-feather="search" class="search-icon"></i>
                                        <input type="search" class="form-control" id="vendorSearchInput"
                                            name="vendorSearch" placeholder="Search Deals, client name"
                                            oninput="filterVendors(this.value)" />
                                    </form>
                                </div>

                                <div class="d-flex flex-column flex-md-row gap-3">
                                    <div class="d-flex gap-3">
                                        <div>
                                            <a href="{{ url('/') }}/add-vendors" class="btn btn-primary">
                                                <i data-feather="plus" class="icon-xxs"></i>
                                                Add New Vendor
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="task-kanban-container pb-8">
                                <div class="row">
                                    @if (count($vendor_list) > 0)
                                        @foreach ($vendor_list as $list)
                                            @php
                                                // dd($list);
                                                $bankDetails = json_decode($list->bank_details, true);
                                            @endphp
                                            <div class="col-sm-12 co-md-3 col-lg-4 mt-3">
                                                <div
                                                    class="bg-success-subtle shadow-none border-top rounded-3 p-3 task-card border-top border-success  pb-0">
                                                    <div class="d-flex flex-column gap-2 mb-4">
                                                        <div class="d-flex flex-row justify-content-between">
                                                            <div>
                                                                <h4 class="mb-0 text-truncate">
                                                                    <a href="#!">{{ @$list->firstname }}
                                                                        {{ @$list->lastname }}</a>
                                                                </h4>
                                                            </div>
                                                            <div class="d-flex flex-row gap-2"
                                                                style="gap: 1.5rem !important">
                                                                <div>
                                                                    <a href="javascript:void(0);"
                                                                        class="text-reset delete-vendor-btn"
                                                                        data-id="{{ $list->id }}">
                                                                        <i data-feather="trash" class="icon-xxs"></i>
                                                                    </a>
                                                                </div>
                                                                <div>
                                                                    <a href="{{ url('/') }}/edit-vendor/{{ $list->id }}"
                                                                        class="text-reset">
                                                                        <i data-feather="edit" class="icon-xxs"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="task-kanban">
                                                        <div class="card">
                                                            <div class="card-body d-flex flex-column">
                                                                <div
                                                                    class="d-flex flex-row justify-content-between align-items-center">
                                                                    <div class="d-flex align-items-center gap-2">
                                                                        <img src="{{ url('/') }}/images/logos/{{ !empty($list->profile_photo) && file_exists(public_path('images/logos/' . $list->profile_photo)) ? $list->profile_photo : 'defaultuser.png' }}"
                                                                            alt="Image"
                                                                            class="rounded-circle avatar-xs">
                                                                    </div>
                                                                    <div>
                                                                        <a class="btn btn-ghost btn-icon btn-sm rounded-circle texttooltip view-customer"
                                                                            data-id="{{ $list->id }}"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#viewUserModal{{ $list->id }}"
                                                                            data-template="viewOne">
                                                                            <i data-feather="eye" class="icon-xs"></i>
                                                                            <div id="viewOne" class="d-none">
                                                                                <span>View Details</span>
                                                                            </div>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                                <div class="collapse show"
                                                                    id="collapseExample{{ $list->id }}">
                                                                    <div class="mt-4 d-flex flex-column gap-2">
                                                                        <div class="">
                                                                            <table
                                                                                class="table table-borderless mb-0 text-nowrap table-sm">
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td class="px-0">
                                                                                            <i data-feather="home"
                                                                                                class="icon-xxs text-gray-400"></i>
                                                                                            <span
                                                                                                class="text-gray-500 ms-1">Company:</span>
                                                                                        </td>

                                                                                        <td class="px-0">
                                                                                            {{ $list->company_name }}
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="px-0">
                                                                                            <i data-feather="flag"
                                                                                                class="icon-xxs text-gray-400"></i>
                                                                                            <span
                                                                                                class="text-gray-500 ms-1">Join
                                                                                                Date:</span>
                                                                                        </td>

                                                                                        <td class="px-0">
                                                                                            {{ \Carbon\Carbon::parse('April 15, 2025')->format('Y-m-d') }}
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="px-0">
                                                                                            <i data-feather="user"
                                                                                                class="icon-xxs text-gray-400"></i>
                                                                                            @php
                                                                                                $added_by = \App\Models\User::find(
                                                                                                    $list->added_by,
                                                                                                );
                                                                                            @endphp
                                                                                            <span
                                                                                                class="text-gray-500 ms-1">Added
                                                                                                By
                                                                                                Owner:</span>
                                                                                        </td>
                                                                                        <td class="px-0">
                                                                                            {{ @$added_by->firstname }}
                                                                                            {{ @$added_by->lastname }}
                                                                                        </td>
                                                                                    </tr>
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
                                            <!-- Modal -->
                                            {{-- <div class="modal fade gd-example-modal-lg"
                                                id="viewUserModal{{ $list->id }}" tabindex="-1" role="dialog"
                                                aria-labelledby="myLargeModalLabel{{ $list->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header"
                                                            style="background-color: #ffff; color: #ffffff; border-bottom: 2px solid #ffff;">
                                                            <h5 class="modal-title"
                                                                id="myLargeModalLabel{{ $list->id }}">
                                                                User Details
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-4"
                                                            style="background-color: #f9f9fb;">
                                                            <div class="user-details card shadow-sm p-4"
                                                                style="background-color: #ffffff; border: 1px solid #e2e8f0;">
                                                                <!-- User Info Section -->
                                                                <div class="mb-4 p-3 border rounded usrdtls"
                                                                    style="border-color: #e2e8f0; background-color: #ffffff;">
                                                                    <div>
                                                                        <h6 style="color: #4f46e5;">User
                                                                            Information</h6>
                                                                        <div class="mt-2">
                                                                            <strong
                                                                                class="text-muted">Username:</strong>
                                                                            <span
                                                                                class="ms-2">{{ trim("{$list->firstname} {$list->lastname}") ?: 'No Name' }}</span>
                                                                        </div>
                                                                        <div class="mt-2">
                                                                            <strong class="text-muted">User
                                                                                ID:</strong>
                                                                            <span
                                                                                class="ms-2">{{ $list->id }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div>
                                                                        <a href="#!">
                                                                            <img src="{{ url('/') }}/images/logos/{{ !empty($list->profile_photo) && file_exists(public_path('images/logos/' . $list->profile_photo)) ? $list->profile_photo : 'defaultuser.png' }}"
                                                                                alt="Image"
                                                                                class="avatar avatar-sm rounded-circle avatarTwo">
                                                                        </a>
                                                                    </div>

                                                                </div>
                                                                <!-- Aadhar Details -->
                                                                <div class="mb-4 p-3 border rounded"
                                                                    style="border-color: #e2e8f0;">
                                                                    <h6 style="color: #4f46e5;">Aadhar
                                                                        Details</h6>
                                                                    <div class="mt-2">
                                                                        <strong class="text-muted">Aadhar
                                                                            Number:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->aadhar_number ?? 'Not Provided' }}</span>
                                                                    </div>
                                                                    <div class="mt-2 d-flex align-items-center">
                                                                        <strong class="text-muted">Aadhar
                                                                            Document:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->aadhar_document ?? 'Update Aadhar Documents ' }}</span>
                                                                        @if (!empty($list->aadhar_document))
                                                                            <a href="{{ url('/') }}/assets/documents/{{ $list->aadhar_document }}"
                                                                                class="btn btn-sm btn-outline-info ms-2"
                                                                                target="_blank">
                                                                                <i data-feather="eye"
                                                                                    class="icon-xs me-1"></i>View
                                                                            </a>
                                                                        @endif
                                                                        @if (!empty($list->aadhar_document))
                                                                            <a href="{{ url('/') }}/assets/documents/{{ $list->aadhar_document }}"
                                                                                class="btn btn-sm ms-2"
                                                                                style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                {{ !empty($list->aadhar_document) ? 'download' : '' }}>
                                                                                <i data-feather="download"
                                                                                    class="icon-xs me-1"></i>Download
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <!-- PAN Details -->
                                                                <div class="mb-4 p-3 border rounded"
                                                                    style="border-color: #e2e8f0;">
                                                                    <h6 style="color: #4f46e5;">PAN Details
                                                                    </h6>
                                                                    <div class="mt-2">
                                                                        <strong class="text-muted">PAN
                                                                            Number:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->pan_number ?? 'Not Provided' }}</span>
                                                                    </div>
                                                                    <div class="mt-2 d-flex align-items-center">
                                                                        <strong class="text-muted">PAN
                                                                            Document:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->pan_document ?? 'Update Pan Document' }}</span>
                                                                        @if (!empty($list->pan_document))
                                                                            <a href="{{ url('/') }}/assets/documents/{{ $list->pan_document }}"
                                                                                class="btn btn-sm btn-outline-info ms-2"
                                                                                target="_blank">
                                                                                <i data-feather="eye"
                                                                                    class="icon-xs me-1"></i>View
                                                                            </a>
                                                                        @endif
                                                                        @if (!empty($list->pan_document))
                                                                            <a href="{{ url('/') }}/assets/documents/{{ $list->pan_document }}"
                                                                                class="btn btn-sm ms-2"
                                                                                style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                {{ !empty($list->pan_document) ? 'download' : '' }}>
                                                                                <i data-feather="download"
                                                                                    class="icon-xs me-1"></i>Download
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <!-- GST Details -->
                                                                <div class="mb-4 p-3 border rounded"
                                                                    style="border-color: #e2e8f0;">
                                                                    <h6 style="color: #4f46e5;">GST Details
                                                                    </h6>
                                                                    <div class="mt-2">
                                                                        <strong class="text-muted">GST
                                                                            Number:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->gst_number ?? 'Not Provided' }}</span>
                                                                    </div>
                                                                    <div class="mt-2 d-flex align-items-center">
                                                                        <strong class="text-muted">GST
                                                                            Document:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->gst_document ?? 'Upload Gst Documents' }}</span>
                                                                        @if (!empty($list->gst_document))
                                                                            <a href="{{ url('/') }}/assets/documents/{{ $list->gst_document ?? 'default_gst.pdf' }}"
                                                                                class="btn btn-sm btn-outline-info ms-2"
                                                                                target="_blank">
                                                                                <i data-feather="eye"
                                                                                    class="icon-xs me-1"></i>View
                                                                            </a>
                                                                        @endif
                                                                        @if (!empty($list->gst_document))
                                                                            <a href="{{ url('/') }}/assets/documents/{{ $list->gst_document }}"
                                                                                class="btn btn-sm ms-2"
                                                                                style="border: 1px solid #4f46e5; color: #4f46e5;"
                                                                                {{ !empty($list->gst_document) ? 'download' : '' }}>
                                                                                <i data-feather="download"
                                                                                    class="icon-xs me-1"></i>Download
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <!-- Bank Details -->
                                                                <div class="mb-4 p-3 border rounded"
                                                                    style="border-color: #e2e8f0;">
                                                                    <h6 style="color: #4f46e5;">Bank
                                                                        Details</h6>
                                                                    @if (is_array($bankDetails))
                                                                        @foreach ($bankDetails as $key => $details)
                                                                            <div class="mt-2">
                                                                                <strong class="text-muted">
                                                                                    {{ ucwords(str_replace('_', ' ', $key)) }}:
                                                                                </strong>
                                                                                <span
                                                                                    class="ms-2">{{ $details ?? 'Not Provided' }}</span>
                                                                            </div>
                                                                        @endforeach
                                                                    @else
                                                                        <div class="mt-2">
                                                                            <strong class="text-muted">Bank
                                                                                Details:</strong>
                                                                            <span class="ms-2">Not
                                                                                Provided</span>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                <!-- Address -->
                                                                <div class="mb-4 p-3 border rounded"
                                                                    style="border-color: #e2e8f0;">
                                                                    <h6 style="color: #4f46e5;">Address
                                                                    </h6>
                                                                    <div class="mt-2">
                                                                        <strong class="text-muted">Address:</strong>
                                                                        <span
                                                                            class="ms-2">{{ $list->address ?? 'Update Address' }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer"
                                                            style="border-top: 1px solid #e2e8f0;">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                            <div class="modal fade" id="viewUserModal{{ $list->id }}"
                                                tabindex="-1" role="dialog"
                                                aria-labelledby="myLargeModalLabel{{ $list->id }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-xl" style="max-width: 90vw;">
                                                    <div class="modal-content">
                                                        <div class="modal-header"
                                                            style="background-color: #ffffff; color: #4f46e5; border-bottom: 2px solid #e2e8f0;">
                                                            <h5 class="modal-title"
                                                                id="myLargeModalLabel{{ $list->id }}">User Details
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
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
                                                                        <h6 style="color: #4f46e5;">User Information
                                                                        </h6>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">Username:</strong>
                                                                            <span>{{ trim("{$list->firstname} {$list->lastname}") ?: 'No Name' }}</span>
                                                                        </div>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">User
                                                                                ID:</strong>
                                                                            <span>{{ $list->id }}</span>
                                                                        </div>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">Company
                                                                                Name:</strong>
                                                                            <span>{{ $list->company_name }}</span>
                                                                        </div>
                                                                        <div
                                                                            class="mt-2 mt-2 d-flex align-items-center allignImg">
                                                                            <a href="#!">
                                                                                <img src="{{ url('/') }}/images/logos/{{ !empty($list->profile_photo) && file_exists(public_path('images/logos/' . $list->profile_photo)) ? $list->profile_photo : 'defaultuser.png' }}"
                                                                                    alt="Image"
                                                                                    class="avatar avatar-sm rounded-circle avatarTwo">
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                    <!-- Aadhaar Details -->
                                                                    <div class="p-3 border rounded"
                                                                        style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                        <h6 style="color: #4f46e5;">Aadhaar Details
                                                                        </h6>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">Aadhaar
                                                                                Number:</strong>
                                                                            <span>{{ $list->aadhar_number ?? 'Not Provided' }}</span>
                                                                        </div>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">Aadhaar
                                                                                Document:</strong>
                                                                            <span>{{ $list->aadhar_document ?? 'Update Aadhaar Document' }}</span>
                                                                            @if (!empty($list->aadhar_document))
                                                                                <a href="{{ url('/') }}/assets/documents/{{ $list->aadhar_document }}"
                                                                                    class="btn btn-sm btn-outline-info ms-2"
                                                                                    target="_blank">
                                                                                    <i data-feather="eye"
                                                                                        class="icon-xs me-1"></i>View
                                                                                </a>
                                                                                <a href="{{ url('/') }}/assets/documents/{{ $list->aadhar_document }}"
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
                                                                        <h6 style="color: #4f46e5;">PAN Details</h6>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">PAN
                                                                                Number:</strong>
                                                                            <span>{{ $list->pan_number ?? 'Not Provided' }}</span>
                                                                        </div>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">PAN
                                                                                Document:</strong>
                                                                            <span>{{ $list->pan_document ?? 'Update PAN Document' }}</span>
                                                                            @if (!empty($list->pan_document))
                                                                                <a href="{{ url('/') }}/assets/documents/{{ $list->pan_document }}"
                                                                                    class="btn btn-sm btn-outline-info ms-2"
                                                                                    target="_blank">
                                                                                    <i data-feather="eye"
                                                                                        class="icon-xs me-1"></i>View
                                                                                </a>
                                                                                <a href="{{ url('/') }}/assets/documents/{{ $list->pan_document }}"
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
                                                                        <h6 style="color: #4f46e5;">GST Details</h6>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">GST
                                                                                Number:</strong>
                                                                            <span>{{ $list->gst_number ?? 'Not Provided' }}</span>
                                                                        </div>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">GST
                                                                                Document:</strong>
                                                                            <span>{{ $list->gst_document ?? 'Update GST Document' }}</span>
                                                                            @if (!empty($list->gst_document))
                                                                                <a href="{{ url('/') }}/assets/documents/{{ $list->gst_document }}"
                                                                                    class="btn btn-sm btn-outline-info ms-2"
                                                                                    target="_blank">
                                                                                    <i data-feather="eye"
                                                                                        class="icon-xs me-1"></i>View
                                                                                </a>
                                                                                <a href="{{ url('/') }}/assets/documents/{{ $list->gst_document }}"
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
                                                                        <h6 style="color: #4f46e5;">Bank Details</h6>
                                                                        @if (is_array($bankDetails))
                                                                            @foreach ($bankDetails as $key => $details)
                                                                                <div
                                                                                    class="mt-2 d-flex align-items-center">
                                                                                    <strong class="text-muted me-2"
                                                                                        style="min-width: 100px;">{{ ucwords(str_replace('_', ' ', $key)) }}:</strong>
                                                                                    <span>{{ $details ?? 'Not Provided' }}</span>
                                                                                </div>
                                                                            @endforeach
                                                                            <div
                                                                                class="mt-2 d-flex align-items-center">
                                                                                <strong class="text-muted me-2"
                                                                                    style="min-width: 100px;">Bank
                                                                                    Document:</strong>
                                                                                <span>{{ $list->bank_documents ?? 'Update Bank Document' }}</span>
                                                                                @if (!empty($list->bank_documents))
                                                                                    <a href="{{ url('/') }}/assets/documents/{{ $list->bank_documents }}"
                                                                                        class="btn btn-sm btn-outline-info ms-2"
                                                                                        target="_blank">
                                                                                        <i data-feather="eye"
                                                                                            class="icon-xs me-1"></i>View
                                                                                    </a>
                                                                                    <a href="{{ url('/') }}/assets/documents/{{ $list->bank_documents }}"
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
                                                                                <strong class="text-muted me-2"
                                                                                    style="min-width: 100px;">Bank
                                                                                    Details:</strong>
                                                                                <span>Not Provided</span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <!-- Address -->
                                                                    <div class="p-3 border rounded"
                                                                        style="border-color: #e2e8f0; background-color: #ffffff; min-width: 0;">
                                                                        <h6 style="color: #4f46e5;">Address</h6>
                                                                        <div class="mt-2 d-flex align-items-center">
                                                                            <strong class="text-muted me-2"
                                                                                style="min-width: 100px;">Address:</strong>
                                                                            <span>{{ $list->address ?? 'Update Address' }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer"
                                                            style="border-top: 1px solid #e2e8f0;">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Modal End -->
                                        @endforeach
                                    @else
                                        <div class="col-sm-12 co-md-3 col-lg-4 mt-3"  style="margin: 0 auto;margin-top: 1.5rem !important;">
                                            <h5>No Record Found</h5>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-md-flex justify-content-between align-items-center"
                            style="justify-content: space-around !important;">
                            <nav class="mt-2 mt-md-0 paginate">
                                {{ $vendor_list->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
    @include('include.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-vendor-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var vendorId = this.getAttribute('data-id');
                    var deleteUrl = "{{ url('/') }}/delete-vendor/" + vendorId;
    
                    alertify.confirm('Delete Confirmation', 
                        'Are you sure you want to delete this vendor?',
                        function () {
                            // User clicked OK
                            window.location.href = deleteUrl;
                        }, 
                        function () {
                            // User clicked Cancel
                            alertify.error('Deletion cancelled');
                        }
                    ).set('labels', {ok: 'Yes', cancel: 'No'}).set('transition', 'slide');
                });
            });
        });
    </script>
    
</body>

</html>
