<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    <!-- Bootstrap 5 CSS (CDN with local fallback) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <script>
        if (!window.fetch('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css').then(res => res.ok)) {
            document.write('<link href="/assets/css/bootstrap.min.css" rel="stylesheet">');
        }
    </script>
    <!-- bs-stepper CSS (CDN with local fallback) -->
    <link href="https://cdn.jsdelivr.net/npm/bs-stepper@1.7.0/dist/css/bs-stepper.min.css" rel="stylesheet">
    <script>
        if (!window.fetch('https://cdn.jsdelivr.net/npm/bs-stepper@1.7.0/dist/css/bs-stepper.min.css').then(res => res.ok)) {
            document.write('<link href="/assets/css/bs-stepper.min.css" rel="stylesheet">');
        }
    </script>
    <!-- Feather Icons CSS (corrected CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/feather-icons@4.29.0/dist/feather.min.css" rel="stylesheet">
    @include('include.header')
    <title>Edit Vendor | Ore Hub Admin</title>
    <style>
        .profile-image-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dee2e6;
            display: none;
            position: absolute;
            right: 0;
            top: -16px;
        }

        .profile-upload-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #007bff;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid #dee2e6;
            z-index: 9999;
            position: relative;
            top: -16px;
            right: -15px;
        }

        .preview-item img {
            max-width: 300px;
            max-height: 300px;
            border-radius: 10px;
            object-fit: contain;
            margin: 10px;
            border: 2px solid #dee2e6;
            transition: transform 0.2s;
        }

        .preview-item img:hover {
            transform: scale(1.1);
        }

        .preview-item p {
            margin: 10px;
            font-size: 0.9rem;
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
                            <div class="col-xxl-12 col-12">
                                <div>
                                    @if (session('success'))
                                        <div class="alert alert-success">{{ session('success') }}</div>
                                    @endif
                                    @if (session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <!-- Stepper -->
                                    <div id="stepperForm" class="bs-stepper">
                                        <div class="bs-stepper-header p-0 bg-transparent mb-4" role="tablist">
                                            <div class="step" data-target="#personal-info">
                                                <button type="button" class="step-trigger" role="tab"
                                                    id="stepperFormtrigger1" aria-controls="personal-info">
                                                    <span class="bs-stepper-circle me-2"><i data-feather="users"
                                                            class="icon-xs"></i></span>
                                                    <span class="bs-stepper-label">Personal Info</span>
                                                </button>
                                            </div>
                                            <div class="bs-stepper-line"></div>
                                            <div class="step" data-target="#document-details">
                                                <button type="button" class="step-trigger" role="tab"
                                                    id="stepperFormtrigger2" aria-controls="document-details">
                                                    <span class="bs-stepper-circle me-2"><i data-feather="file-text"
                                                            class="icon-xs"></i></span>
                                                    <span class="bs-stepper-label">Document Details</span>
                                                </button>
                                            </div>
                                            <div class="bs-stepper-line"></div>
                                            <div class="step" data-target="#bank-details">
                                                <button type="button" class="step-trigger" role="tab"
                                                    id="stepperFormtrigger3" aria-controls="bank-details">
                                                    <span class="bs-stepper-circle me-2"><i data-feather="credit-card"
                                                            class="icon-xs"></i></span>
                                                    <span class="bs-stepper-label">Bank Details</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="bs-stepper-content">
                                                    <form action="{{ url('/') }}/update-vendor"
                                                        method="POST" enctype="multipart/form-data" id="vendorForm">
                                                        @csrf
                                                        <input type="hidden" name="vendor_id"
                                                            value="{{ $vendor->id }}">
                                                        <!-- Content one: Personal Information -->
                                                        <div id="personal-info" role="tabpanel"
                                                            class="bs-stepper-pane fade"
                                                            aria-labelledby="stepperFormtrigger1">
                                                            <div class="mb-5 position-relative">
                                                                <h3 class="mb-1">Personal Information</h3>
                                                                <p class="mb-0">Please update the information below</p>
                                                                <div class="position-absolute end-0 top-0">
                                                                    <label for="profileImage" class="profile-upload-icon">
                                                                        <i data-feather="upload" class="icon-xs"></i>
                                                                    </label>
                                                                    <input type="file" class="form-control d-none"
                                                                        id="profileImage" name="profileImage"
                                                                        accept=".jpg,.jpeg,.png">
                                                                    <img id="profileImagePreview"
                                                                        class="profile-image-preview mt-2"
                                                                        src="{{ !empty($vendor->profile_photo) && file_exists(public_path('images/logos/' . $vendor->profile_photo))
                                                                            ? url('public/images/logos/' . $vendor->profile_photo)
                                                                            : url('public/images/logos/defaultuser.png') }}"
                                                                        alt="Profile Preview"
                                                                        style="{{ !empty($vendor->profile_photo) && file_exists(public_path('images/logos/' . $vendor->profile_photo))
                                                                            ? 'display: block;'
                                                                            : 'display: none;' }}">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="firstName">First Name</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter first name" id="firstName"
                                                                        name="firstName"
                                                                        value="{{ old('firstName', $vendor->firstname) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">First name is required</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="lastName">Last Name</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter last name" id="lastName"
                                                                        name="lastName"
                                                                        value="{{ old('lastName', $vendor->lastname) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Last name is required</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="phone">Phone</label>
                                                                    <input type="tel" class="form-control"
                                                                        placeholder="Enter phone number" id="phone"
                                                                        name="phone" pattern="[0-9]{10}"
                                                                        value="{{ old('phone', $vendor->phone_number) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid 10-digit phone number</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="email">Email</label>
                                                                    <input type="email" class="form-control"
                                                                        placeholder="Enter email" id="email"
                                                                        name="email"
                                                                        value="{{ old('email', $vendor->email) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid email</div>
                                                                </div>
                                                                <div class="mb-3 col-12">
                                                                    <label class="form-label" for="address">Address</label>
                                                                    <textarea class="form-control" placeholder="Enter address" id="address" name="address" rows="4" required>{{ old('address', $vendor->address) }}</textarea>
                                                                    <div class="invalid-feedback">Address is required</div>
                                                                </div>
                                                                <div class="mb-3 col-3">
                                                                    <label class="form-label" for="state">State</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter State" id="state" name="state"
                                                                        value="{{ old('state', $vendor->state) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">State is required</div>
                                                                </div>
                                                                <div class="mb-3 col-3">
                                                                    <label class="form-label" for="zip">Zip / Postal Code</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Zip / Postal Code" id="zip" name="zip"
                                                                        pattern="[0-9]{5,6}"
                                                                        value="{{ old('zip', $vendor->pincode) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid postal code</div>
                                                                </div>
                                                                <div class="mb-3 col-3">
                                                                    <label class="form-label">Country</label>
                                                                    <select class="form-select" id="country" name="country" required>
                                                                        <option value="" disabled>Select Country</option>
                                                                        <option value="India" {{ old('country', $vendor->country) == 'India' ? 'selected' : '' }}>
                                                                            India</option>
                                                                    </select>
                                                                    <div class="invalid-feedback">Please select a country</div>
                                                                </div>
                                                                <div class="mb-3 col-3">
                                                                    <label class="form-label" for="company">Company Name (Optional)</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Your Company Name" id="company"
                                                                        name="companyName"
                                                                        value="{{ old('companyName', $vendor->company_name) }}">
                                                                    <div class="invalid-feedback">Enter company name</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex justify-content-end">
                                                                <button class="btn btn-primary" onclick="stepperForm.next(); return false;">
                                                                    Proceed to Document Details <i class="fe fe-file-text ms-1"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <!-- Content two: Document Details -->
                                                        <div id="document-details" role="tabpanel"
                                                            class="bs-stepper-pane fade"
                                                            aria-labelledby="stepperFormtrigger2">
                                                            <div class="mb-5">
                                                                <h3 class="mb-1">Document Details</h3>
                                                                <p class="mb-0">Please update your identification and GSTIN details</p>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="aadhaar">Aadhaar Number</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter支配
                                                                        id="aadhaar" name="aadhaar" pattern="[0-9]{12}"
                                                                        value="{{ old('aadhaar', $vendor->aadhar_number) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid 12-digit Aadhaar number</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="pan">PAN Number</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter 10-digit PAN number" id="pan"
                                                                        name="pan" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                                                                        value="{{ old('pan', $vendor->pan_number) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid PAN number (e.g., ABCDE1234F)</div>
                                                                </div>
                                                                <div class="mb-3 col-12">
                                                                    <label class="form-label" for="gstin">GSTIN Number (Optional)</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter 15-digit GSTIN number" id="gstin"
                                                                        name="gstin"
                                                                        pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}"
                                                                        value="{{ old('gstin', $vendor->gstin) }}">
                                                                    <div class="invalid-feedback">Enter a valid 15-digit GSTIN number</div>
                                                                </div>
                                                            </div>
                                                            <div class="d-md-flex justify-content-between mt-4">
                                                                <button class="btn btn-outline-primary mb-2 mb-md-0"
                                                                    onclick="stepperForm.previous(); return false;">
                                                                    Back to Personal Info
                                                                </button>
                                                                <button class="btn btn-primary" onclick="stepperForm.next(); return false;">
                                                                    Proceed to Bank Details <i class="fe fe-credit-card ms-1"></i>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <!-- Content three: Bank Details & Document Upload -->
                                                        <div id="bank-details" role="tabpanel"
                                                            class="bs-stepper-pane fade"
                                                            aria-labelledby="stepperFormtrigger3">
                                                            <div class="mb-5">
                                                                <h3 class="mb-1">Bank Details & Document Upload</h3>
                                                                <p class="mb-0">Please update your bank details and upload required documents</p>
                                                            </div>
                                                            <div class="row">
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="bankName">Bank Name</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter bank name" id="bankName"
                                                                        name="bankName"
                                                                        value="{{ old('bankName', json_decode($vendor->bank_details)->bank_name) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Bank name is required</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="accountNumber">Account Number</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter account number" id="accountNumber"
                                                                        name="accountNumber" pattern="[0-9]{9,18}"
                                                                        value="{{ old('accountNumber', json_decode($vendor->bank_details)->account_number) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid account number</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="ifsc">IFSC Code</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter IFSC code" id="ifsc" name="ifsc"
                                                                        pattern="[A-Z]{4}0[A-Z0-9]{6}"
                                                                        value="{{ old('ifsc', json_decode($vendor->bank_details)->ifsc) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Enter a valid IFSC code (e.g., SBIN0001234)</div>
                                                                </div>
                                                                <div class="mb-3 col-md-6">
                                                                    <label class="form-label" for="accountHolder">Account Holder Name</label>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="Enter account holder name" id="accountHolder"
                                                                        name="accountHolder"
                                                                        value="{{ old('accountHolder', json_decode($vendor->bank_details)->account_holder) }}"
                                                                        required>
                                                                    <div class="invalid-feedback">Account holder name is required</div>
                                                                </div>
                                                                <div class="mb-3 col-12">
                                                                    <label class="form-label" for="aadhaarDoc">Upload Aadhaar Document (Optional)</label>
                                                                    <input type="file" class="form-control" id="aadhaarDoc"
                                                                        name="aadhaarDoc" accept=".pdf,.jpg,.jpeg,.png">
                                                                    <!-- No invalid-feedback for optional field -->
                                                                </div>
                                                                <div class="mb-3 col-12">
                                                                    <label class="form-label" for="panDoc">Upload PAN Document (Optional)</label>
                                                                    <input type="file" class="form-control" id="panDoc"
                                                                        name="panDoc" accept=".pdf,.jpg,.jpeg,.png">
                                                                    <!-- No invalid-feedback for optional field -->
                                                                </div>
                                                                <div class="mb-3 col-12">
                                                                    <label class="form-label" for="bankDoc">Upload Bank Document (e.g., Cancelled Cheque) (Optional)</label>
                                                                    <input type="file" class="form-control" id="bankDoc"
                                                                        name="bankDoc" accept=".pdf,.jpg,.jpeg,.png">
                                                                    <!-- No invalid-feedback for optional field -->
                                                                </div>
                                                                <div class="mb-3 col-12">
                                                                    <h5>Document Previews</h5>
                                                                    <div class="preview-container border p-3 rounded-3 d-flex flex-wrap">
                                                                        <div id="aadhaarPreview" class="preview-item">
                                                                            @if ($vendor->aadhar_document)
                                                                                @php
                                                                                    $aadhaarPath = 'assets/documents/' . $vendor->aadhar_document;
                                                                                @endphp
                                                                                @if (file_exists(public_path($aadhaarPath)) && preg_match('/\.(jpg|jpeg|png)$/i', $vendor->aadhar_document))
                                                                                    <img src="{{ url('/') }}/{{ $aadhaarPath }}"
                                                                                        alt="Aadhaar Preview">
                                                                                @elseif(file_exists(public_path($aadhaarPath)))
                                                                                    <p>{{ $vendor->aadhar_document }} (Not previewable, e.g., PDF)</p>
                                                                                @else
                                                                                    <p>File not found or inaccessible</p>
                                                                                @endif
                                                                            @endif
                                                                        </div>
                                                                        <div id="panPreview" class="preview-item">
                                                                            @if ($vendor->pan_document)
                                                                                @php
                                                                                    $panPath = 'assets/documents/' . $vendor->pan_document;
                                                                                @endphp
                                                                                @if (file_exists(public_path($panPath)) && preg_match('/\.(jpg|jpeg|png)$/i', $vendor->pan_document))
                                                                                    <img src="{{ url('/') }}/{{ $panPath }}"
                                                                                        alt="PAN Preview">
                                                                                @elseif(file_exists(public_path($panPath)))
                                                                                    <p>{{ $vendor->pan_document }} (Not previewable, e.g., PDF)</p>
                                                                                @else
                                                                                    <p>File not found or inaccessible</p>
                                                                                @endif
                                                                            @endif
                                                                        </div>
                                                                        <div id="bankPreview" class="preview-item">
                                                                            @if ($vendor->bank_documents)
                                                                                @php
                                                                                    $bankPath = 'assets/documents/' . $vendor->bank_documents;
                                                                                @endphp
                                                                                @if (file_exists(public_path($bankPath)) && preg_match('/\.(jpg|jpeg|png)$/i', $vendor->bank_documents))
                                                                                    <img src="{{ url('/') }}/{{ $bankPath }}"
                                                                                        alt="Bank Document Preview">
                                                                                @elseif(file_exists(public_path($bankPath)))
                                                                                    <p>{{ $vendor->bank_documents }} (Not previewable, e.g., PDF)</p>
                                                                                @else
                                                                                    <p>File not found or inaccessible</p>
                                                                                @endif
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="d-md-flex justify-content-between mt-4">
                                                                <button class="btn btn-outline-primary mb-2 mb-md-0"
                                                                    onclick="stepperForm.previous(); return false;">
                                                                    Back to Document Details
                                                                </button>
                                                                <button type="button" class="btn btn-primary" id="submitFormButton">
                                                                    Update Vendor
                                                                </button>
                                                            </div>
                                                            <input type="hidden" name="vendorID" value="{{ $vendor->id }}">
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('include.footer')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('#vendorForm');
                const stepper = document.querySelector('#stepperForm').bsStepper;

                // Validation patterns
                const patterns = {
                    phone: /^[0-9]{10}$/,
                    email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                    zip: /^[0-9]{5,6}$/,
                    aadhaar: /^[0-9]{12}$/,
                    pan: /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/,
                    gstin: /^([0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1})?$/,
                    accountNumber: /^[0-9]{9,18}$/,
                    ifsc: /^[A-Z]{4}0[A-Z0-9]{6}$/
                };

                // File preview handling
                function handleFilePreview(input, previewId) {
                    const file = input.files[0];
                    const preview = document.getElementById(previewId);
                    preview.innerHTML = '';

                    if (file) {
                        if (file.type === 'application/pdf') {
                            preview.innerHTML = `<p>${file.name} (PDF)</p>`;
                        } else if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.maxWidth = '300px';
                                img.style.maxHeight = '300px';
                                img.style.borderRadius = '10px';
                                img.style.objectFit = 'contain';
                                preview.appendChild(img);
                            };
                            reader.readAsDataURL(file);
                        }
                    }
                }

                // Profile image preview
                const profileImageInput = document.getElementById('profileImage');
                const profileImagePreview = document.getElementById('profileImagePreview');
                profileImageInput.addEventListener('change', function() {
                    if (this.files[0] && this.files[0].type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            profileImagePreview.src = e.target.result;
                            profileImagePreview.style.display = 'block';
                        };
                        reader.readAsDataURL(this.files[0]);
                    } else {
                        profileImagePreview.style.display = 'none';
                    }
                });

                // Document preview handlers
                document.getElementById('aadhaarDoc').addEventListener('change', () => handleFilePreview(document.getElementById('aadhaarDoc'), 'aadhaarPreview'));
                document.getElementById('panDoc').addEventListener('change', () => handleFilePreview(document.getElementById('panDoc'), 'panPreview'));
                document.getElementById('bankDoc').addEventListener('change', () => handleFilePreview(document.getElementById('bankDoc'), 'bankPreview'));

                // Validate input field
                function validateField(input) {
                    const field = input.id;
                    const value = input.value ? input.value.trim() : '';
                    const feedback = input.nextElementSibling && input.nextElementSibling.classList.contains('invalid-feedback')
                        ? input.nextElementSibling
                        : null;
                    let isValid = true;

                    // Clear previous validation
                    input.classList.remove('is-valid', 'is-invalid');
                    if (feedback) {
                        feedback.textContent = '';
                    }

                    // Validation rules
                    switch (field) {
                        case 'firstName':
                        case 'lastName':
                        case 'address':
                        case 'state':
                        case 'bankName':
                        case 'accountHolder':
                            if (!value && input.required) {
                                if (feedback) {
                                    feedback.textContent = `${input.previousElementSibling.textContent} is required`;
                                }
                                isValid = false;
                            }
                            break;
                        case 'phone':
                            if (!patterns.phone.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid 10-digit phone number';
                                }
                                isValid = false;
                            }
                            break;
                        case 'email':
                            if (!patterns.email.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid email';
                                }
                                isValid = false;
                            }
                            break;
                        case 'zip':
                            if (!patterns.zip.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid postal code';
                                }
                                isValid = false;
                            }
                            break;
                        case 'country':
                            if (!value) {
                                if (feedback) {
                                    feedback.textContent = 'Please select a country';
                                }
                                isValid = false;
                            }
                            break;
                        case 'aadhaar':
                            if (!patterns.aadhaar.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid 12-digit Aadhaar number';
                                }
                                isValid = false;
                            }
                            break;
                        case 'pan':
                            if (!patterns.pan.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid PAN number (e.g., ABCDE1234F)';
                                }
                                isValid = false;
                            }
                            break;
                        case 'gstin':
                            if (value && !patterns.gstin.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid 15-digit GSTIN number';
                                }
                                isValid = false;
                            }
                            break;
                        case 'accountNumber':
                            if (!patterns.accountNumber.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid account number';
                                }
                                isValid = false;
                            }
                            break;
                        case 'ifsc':
                            if (!patterns.ifsc.test(value)) {
                                if (feedback) {
                                    feedback.textContent = 'Enter a valid IFSC code (e.g., SBIN0001234)';
                                }
                                isValid = false;
                            }
                            break;
                        case 'profileImage':
                        case 'aadhaarDoc':
                        case 'panDoc':
                        case 'bankDoc':
                            // File inputs are optional, no validation feedback needed
                            break;
                    }

                    // Update input classes (skip file inputs)
                    if (field !== 'profileImage' && field !== 'aadhaarDoc' && field !== 'panDoc' && field !== 'bankDoc') {
                        input.classList.add(isValid ? 'is-valid' : 'is-invalid');
                    }
                    return isValid;
                }

                // Validate entire step
                function validateStep(step) {
                    const inputs = step.querySelectorAll('input:not([type="file"]), select, textarea');
                    let isValid = true;

                    inputs.forEach(input => {
                        if (!validateField(input)) {
                            isValid = false;
                        }
                    });

                    return isValid;
                }

                // Validate all steps
                function validateAllSteps() {
                    const steps = [
                        document.getElementById('personal-info'),
                        document.getElementById('document-details'),
                        document.getElementById('bank-details')
                    ];
                    let isValid = true;

                    steps.forEach(step => {
                        if (!validateStep(step)) {
                            isValid = false;
                        }
                    });

                    return isValid;
                }

                const originalNext = stepper.next;
                stepper.next = function() {
                    const currentStep = document.querySelector('.bs-stepper-pane.active');
                    if (validateStep(currentStep)) {
                        originalNext.call(this);
                        return false;
                    }
                };

                document.getElementById('submitFormButton').addEventListener('click', function(e) {
                    e.preventDefault();
                    const activeStep = document.querySelector('.bs-stepper-pane.active');
                    if (activeStep.id === 'bank-details' && validateAllSteps()) {
                        form.submit();
                    }
                });

                form.querySelectorAll('input, select, textarea').forEach(input => {
                    input.addEventListener('input', () => validateField(input));
                    input.addEventListener('change', () => validateField(input));
                });

                feather.replace();
            });
        </script>
    </main>
</body>

</html>