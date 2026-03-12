<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="Codescandy">
    @include('include.header')
    <!-- Include jQuery and Alertify.js -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" />
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css" />
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <title>Tag Manager | Ore Hub Admin</title>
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
                                    <h3>Manage Tags</h3>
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
                                    <!-- Form for Meta and Content Tags -->
                                    <form id="tagForm" action="{{ route('save.tags') }}" method="POST">
                                        @csrf
                                        <!-- Page Name Dropdown -->
                                        <div class="mb-3">
                                            <label for="page_name" class="form-label">Page Name</label>
                                            <select name="page_name" id="page_name" class="form-control" required>
                                                <option value="">-- Select Page --</option>
                                                @foreach ($page_url as $page)
                                                    <option value="{{ $page->id }}">{{ $page->page_name }}</option>
                                                @endforeach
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
        @include('include.footer')
        <!-- JavaScript -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Initialize Alertify defaults
                alertify.set('notifier', 'position', 'top-right');

                const pageSelect = document.getElementById('page_name');
                const metaTitle = document.getElementById('meta_title');
                const metaKeywords = document.getElementById('meta_keywords');
                const metaDescription = document.getElementById('meta_description');
                const ogTitle = document.getElementById('og_title');
                const ogDescription = document.getElementById('og_description');
                const ogImageUrl = document.getElementById('og_image_url');
                const headTags = document.getElementById('head_tags');
                const bodyTags = document.getElementById('body_tags');
                const tagForm = document.getElementById('tagForm');

                // Fetch tags on page selection
                pageSelect.addEventListener('change', function() {
                    const pageIdValue = this.value;

                    if (pageIdValue) {
                        $.ajax({
                            url: `{{ url('/') }}/get-tags/${pageIdValue}`,
                            method: 'GET',
                            dataType: 'json',
                            success: function(response) {
                                if (response.success) {
                                    metaTitle.value = response.data.meta_title;
                                    metaKeywords.value = response.data.meta_keywords;
                                    metaDescription.value = response.data.meta_description;
                                    ogTitle.value = response.data.og_title;
                                    ogDescription.value = response.data.og_description;
                                    ogImageUrl.value = response.data.og_image_url;
                                    headTags.value = response.data.head_tags;
                                    bodyTags.value = response.data.body_tags;
                                } else {
                                    alertify.error('Failed to fetch tags: ' + (response.message ||
                                        'Unknown error'));
                                    metaTitle.value = '';
                                    metaKeywords.value = '';
                                    metaDescription.value = '';
                                    ogTitle.value = '';
                                    ogDescription.value = '';
                                    ogImageUrl.value = '';
                                    pageId.value = '';
                                    headTags.value = '';
                                    bodyTags.value = '';
                                }
                            },
                            error: function(xhr) {
                                alertify.error('Error fetching tags: ' + xhr.statusText);
                                metaTitle.value = '';
                                metaKeywords.value = '';
                                metaDescription.value = '';
                                ogTitle.value = '';
                                ogDescription.value = '';
                                ogImageUrl.value = '';
                                pageId.value = '';
                                headTags.value = '';
                                bodyTags.value = '';
                            }
                        });
                    } else {
                        metaTitle.value = '';
                        metaKeywords.value = '';
                        metaDescription.value = '';
                        ogTitle.value = '';
                        ogDescription.value = '';
                        ogImageUrl.value = '';
                        pageId.value = '';
                        headTags.value = '';
                        bodyTags.value = '';
                    }
                });

                tagForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    alertify.confirm(
                        'Confirm Save',
                        'Are you sure you want to save these tags?',
                        function() {
                            $.ajax({
                                url: tagForm.action,
                                method: 'POST',
                                data: $(tagForm).serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.success) {
                                        alertify.success(response.message ||
                                            'Tags saved successfully!');
                                    } else {
                                        alertify.error(response.message ||
                                            'Failed to save tags.');
                                    }
                                },
                                error: function(xhr) {
                                    let errorMsg = 'Error saving tags.';
                                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                                        errorMsg = Object.values(xhr.responseJSON.errors).flat()
                                            .join('<br>');
                                    }
                                    alertify.error(errorMsg);
                                }
                            });
                        },
                        function() {
                            alertify.message('Save canceled.');
                        }
                    );
                });
            });
        </script>
    </main>
</body>

</html>
