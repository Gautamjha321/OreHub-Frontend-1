<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Alertify.js CSS -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css" />
    @include('include.header')

    <!-- Custom CSS -->
    <style>
        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-align: center;
            padding: 15px;
            background: #ffffff;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .category-card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .category-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            transition: opacity 0.3s;
            cursor: pointer;
        }

        .category-card:hover img {
            opacity: 0.9;
        }

        .category-title {
            font-size: 1.2rem;
            margin-top: 15px;
            color: #222;
            font-weight: 500;
        }

        .change-image-btn {
            margin-top: 15px;
            background-color: #4a38bf;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .change-image-btn:hover {
            background-color: #4a38bf;
        }

        .image-input {
            display: none;
            margin-top: 10px;
        }

        .sbtn {
            display: flex;
            margin: 0 auto;
        }

        /* Modal Image Styling */
        #imagePreviewModal .modal-dialog {
            max-width: 80%;
        }

        #imagePreviewModal img {
            width: 100%;
            height: auto;
            max-height: 80vh;
            object-fit: contain;
        }

        @media (max-width: 768px) {
            .category-card {
                margin-bottom: 20px;
            }

            .category-card img {
                height: 150px;
            }

            #imagePreviewModal .modal-dialog {
                max-width: 95%;
            }
        }

        /* Tab Styling */
        .nav-tabs .nav-link {
            font-weight: 500;
            color: #333;
        }

        .nav-tabs .nav-link.active {
            color: #4a38bf;
            border-color: #4a38bf;
        }
    </style>
    <title>Manage Content | Ore Hub Admin</title>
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
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="mb-0">Manage Content</h3>
                                </div>
                                <div class="card-body">
                                    <!-- Success Message -->
                                    @if (session('success'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                    <!-- Error Message -->
                                    @if (session('error'))
                                        <div class="alert alert-danger" role="alert">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    <!-- Tabs Navigation -->
                                    <ul class="nav nav-tabs" id="contentTabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="images-tab" data-bs-toggle="tab" href="#images" role="tab" aria-controls="images" aria-selected="true">Update Images</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="content-tab" data-bs-toggle="tab" href="#content" role="tab" aria-controls="content" aria-selected="false">Update Content</a>
                                        </li>
                                    </ul>

                                    <!-- Tabs Content -->
                                    <div class="tab-content" id="contentTabsContent">
                                        <!-- Update Images Tab -->
                                        <div class="tab-pane fade show active" id="images" role="tabpanel" aria-labelledby="images-tab">
                                            <div class="row">
                                                @foreach ($groupedData as $key => $items)
                                                    @foreach ($items as $index => $item)
                                                        <div class="col-md-4 mb-4">
                                                            <div class="category-card">
                                                                <div>
                                                                    <img src="http://localhost:5173/src/assets/image/{{ $item->value_s }}"
                                                                        alt="" id="image-{{ $item->id }}"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#imagePreviewModal"
                                                                        data-image="http://localhost:5173/src/assets/image/{{ $item->value_s }}">
                                                                </div>
                                                                <div>
                                                                    <button class="change-image-btn"
                                                                        data-id="{{ $item->id }}"
                                                                        data-key="{{ $item->key_s }}">Change Image</button>
                                                                    <input type="file" class="image-input"
                                                                        id="input-{{ $item->id }}" accept="image/*">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                            <!-- Submit Button for Images -->
                                            <button type="button" id="submitChanges" class="btn btn-primary sbtn">Submit Changes</button>
                                        </div>

                                        <!-- Update Content Tab -->
                                        <div class="tab-pane fade" id="content" role="tabpanel" aria-labelledby="content-tab">
                                            <div class="col-12">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h3>Manage Tags</h3>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Form for Meta and Content Tags -->
                                                        <form id="tagForm" action="{{ route('save.tags') }}" method="POST">
                                                            @csrf
                                                            <!-- Page Name Dropdown -->
                                                            <div class="mb-3">
                                                                <label for="page_name" class="form-label">Page Name</label>
                                                                <select name="page_name" id="page_name" class="form-control" required>
                                                                    <option value="">-- Select Page --</option>
                                                                    {{-- @foreach ($page_url as $page)
                                                                        <option value="{{ $page->id }}">{{ $page->page_name }}</option>
                                                                    @endforeach --}}
                                                                </select>
                                                                @error('page_name')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- Meta Title -->
                                                            <div class="mb-3">
                                                                <label for="meta_title" class="form-label">Meta Title</label>
                                                                <textarea name="meta_title" id="meta_title" class="form-control" rows="1">{{ old('meta_title') }}</textarea>
                                                                @error('meta_title')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- Meta Keywords -->
                                                            <div class="mb-3">
                                                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                                                <textarea name="meta_keywords" id="meta_keywords" class="form-control" rows="1">{{ old('meta_keywords') }}</textarea>
                                                                @error('meta_keywords')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- Meta Description -->
                                                            <div class="mb-3">
                                                                <label for="meta_description" class="form-label">Meta Description</label>
                                                                <textarea name="meta_description" id="meta_description" class="form-control" rows="1">{{ old('meta_description') }}</textarea>
                                                                @error('meta_description')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- OG Title -->
                                                            <div class="mb-3">
                                                                <label for="og_title" class="form-label">OG Title</label>
                                                                <textarea name="og_title" id="og_title" class="form-control" rows="1">{{ old('og_title') }}</textarea>
                                                                @error('og_title')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- OG Description -->
                                                            <div class="mb-3">
                                                                <label for="og_description" class="form-label">OG Description</label>
                                                                <textarea name="og_description" id="og_description" class="form-control" rows="1">{{ old('og_description') }}</textarea>
                                                                @error('og_description')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- OG Image URL -->
                                                            <div class="mb-3">
                                                                <label for="og_image_url" class="form-label">OG Image URL</label>
                                                                <textarea name="og_image_url" id="og_image_url" class="form-control" rows="1">{{ old('og_image_url') }}</textarea>
                                                                @error('og_image_url')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- Head Tags -->
                                                            <div class="mb-3">
                                                                <label for="head_tags" class="form-label">Head Script Tags</label>
                                                                <textarea name="head_tags" id="head_tags" class="form-control" rows="9">{{ old('head_tags') }}</textarea>
                                                                @error('head_tags')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <!-- Body Tags -->
                                                            <div class="mb-3">
                                                                <label for="body_tags" class="form-label">Body Script Tags</label>
                                                                <textarea name="body_tags" id="body_tags" class="form-control" rows="9">{{ old('body_tags') }}</textarea>
                                                                @error('body_tags')
                                                                    <span class="text-danger">{{ $message }}</span>
                                                                @enderror
                                                            </div>

                                                            <button type="submit" class="btn btn-primary">Save Tags</button>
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
        </div>
        <!-- Image Preview Modal -->
        <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <img id="modalImage" src="" alt="Image Preview" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
        @include('include.footer')
    </main>
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script>
        $(document).ready(function() {
            // Set up CSRF token for AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            alertify.set('notifier', 'position', 'top-right');

            // Handle image click to open modal
            $('.category-card img').on('click', function() {
                const imageSrc = $(this).data('image');
                $('#modalImage').attr('src', imageSrc);
            });

            // Handle Change Image button click
            $('.change-image-btn').on('click', function() {
                const categoryId = $(this).data('id');
                $(`#input-${categoryId}`).click();
            });

            // Handle file input change
            $('.image-input').on('change', function() {
                const categoryId = this.id.split('-')[1];
                const originalImage = $(`#image-${categoryId}`)[0];
                const file = this.files[0];

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        originalImage.src = e.target.result; // Update preview
                        $(originalImage).data('image', e.target.result); // Update modal data
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Handle Submit button for images
            $('#submitChanges').on('click', function() {
                alertify.confirm(
                    'Confirm Submit',
                    'Are you sure you want to save all changes?',
                    function() {
                        const formData = new FormData();
                        $('.image-input').each(function() {
                            if (this.files[0]) {
                                const categoryId = this.id.split('-')[1];
                                const key = $(`.change-image-btn[data-id="${categoryId}"]`).data('key');
                                formData.append(`image_${categoryId}`, this.files[0]);
                                formData.append(`key_${categoryId}`, key);
                            }
                        });

                        $.ajax({
                            url: '/save-changes',
                            method: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    alertify.success(response.message || 'Changes saved successfully!');
                                    setTimeout(() => location.reload(), 1000);
                                } else {
                                    alertify.error(response.message || 'Failed to save changes.');
                                }
                            },
                            error: function(xhr) {
                                let errorMsg = 'Error saving changes.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                alertify.error(errorMsg);
                            }
                        });
                    },
                    function() {
                        alertify.message('Submit canceled.');
                    }
                );
            });
        });
    </script>
</body>

</html>