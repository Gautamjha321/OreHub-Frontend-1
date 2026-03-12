<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="author" content="Codescandy" />
    @include('include.header')
    <title>Edit Product | Ore Hub Admin</title>
    <style>
        .resizable-textarea {
            resize: both;
            overflow: auto;
            min-height: 100px;
            min-width: 300px;
            max-height: 500px;
            max-width: 100%;
        }

        .ck-editor__editable {
            min-height: 150px !important;
        }

        .ck-content table {
            table-layout: auto;
            width: 100%;
            border-collapse: collapse;
        }

        .ck-content td,
        .ck-content th {
            word-wrap: break-word;
            overflow-wrap: break-word;
            max-width: 250px;
            padding: 8px;
            border: 1px solid #ddd;
        }

        .ck-content td {
            white-space: normal;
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
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <div class="mb-5">
                                <h3 class="mb-0">Edit Product</h3>
                            </div>
                        </div>
                    </div>
                    <div>
                        <form id="productForm" action="{{ url('/') }}/update-product/{{ $product->id }}"
                            method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-lg-12 col-12">
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label" for="product_title">Product Title</label>
                                                <input type="text" class="form-control" id="product_title"
                                                    name="product_title" placeholder="Enter Product Title"
                                                    value="{{ old('product_title', $product->name) }}" required>
                                                <span class="error-message" id="product_title_error"></span>
                                                @error('product_title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="product_description">Product
                                                    Description</label>
                                                <textarea id="product_description" name="product_description" class="form-control"
                                                    placeholder="Enter Product Description" required rows="5">{{ old('product_description', $product->description) }}</textarea>
                                                <span class="error-message" id="product_description_error"></span>
                                                @error('product_description')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="product_usage">Product Usage
                                                    Applications</label>
                                                <textarea id="product_usage" name="product_usage" class="form-control" placeholder="Enter Product Usage Applications"
                                                    required rows="5">{{ old('product_usage', $product->uses_app) }}</textarea>
                                                <span class="error-message" id="product_usage_error"></span>
                                                @error('product_usage')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label" for="product_slug">Product Slug</label>
                                                <input type="text" class="form-control" id="product_slug"
                                                    name="product_slug" placeholder="product-slug"
                                                    value="{{ old('product_slug', $product->slug) }}">
                                                <span class="error-message" id="product_slug_error"></span>
                                                @error('product_slug')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="per_unit_price">Per Unit Price</label>
                                                <input type="number" step="0.01" class="form-control"
                                                    id="per_unit_price" name="per_unit_price" placeholder="49.00"
                                                    value="{{ old('per_unit_price', $product->price_per_unit) }}">
                                                <span class="error-message" id="per_unit_price_error"></span>
                                                @error('per_unit_price')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="total_stock">Total Stock</label>
                                                <input type="number" class="form-control" id="total_stock"
                                                    name="total_stock" placeholder="100"
                                                    value="{{ old('total_stock', $product->total_stock) }}" readonly>
                                                <span class="error-message" id="total_stock_error"></span>
                                                @error('total_stock')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="category">Select Category</label>
                                                <select class="form-control" id="category" name="category">
                                                    <option value="">-- Select Category --</option>
                                                    @foreach ($categories as $cat)
                                                        <option value="{{ $cat->id }}"
                                                            {{ old('category', $product->catg_id) == $cat->id ? 'selected' : '' }}>
                                                            {{ $cat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="error-message" id="category_error"></span>
                                                @error('category')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Product Status</label>
                                                <select class="form-select" name="status">
                                                    <option value="1"
                                                        {{ old('status', $product->status) == 1 ? 'selected' : '' }}>
                                                        Active</option>
                                                    <option value="0"
                                                        {{ old('status', $product->status) == 0 ? 'selected' : '' }}>
                                                        Inactive</option>
                                                </select>
                                            </div>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    id="in_stock" name="in_stock"
                                                    {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="in_stock">In Stock</label>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="compositions">Compositions Table
                                                    (Optional)</label>
                                                <textarea id="compositions" name="compositions" class="form-control resizable-textarea" rows="10"
                                                    placeholder="Enter table data">{{ old('compositions', $product->compositions) }}</textarea>
                                                <span class="error-message" id="compositions_error"></span>
                                                @error('compositions')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <h4 class="mb-4">Product Gallery</h4>
                                            <div class="mb-4 product-box">
                                                <p>Add Product Main Image (Required)</p>
                                                <div style="display: flex; gap: 100px;">
                                                    <input type="file" class="form-control" id="main_image"
                                                        name="main_image" accept="image/png, image/jpeg"
                                                        style="width: 318px; height: 38px;">
                                                    <div id="main-image-preview"
                                                        class="image-preview d-flex flex-wrap gap-3 mt-3">
                                                        @if ($product->product_image)
                                                            <div class="preview-item">
                                                                <img src="{{ url('/') }}/images/ProductMainImages/{{ $product->product_image }}"
                                                                    alt="Main Image Preview">
                                                                <button type="button" class="remove-btn"
                                                                    onclick="removeMainImage()">×</button>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <span class="error-message" id="main_image_error"></span>
                                                @error('main_image')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <p>Product Gallery Images (Optional)</p>
                                                <input type="file" id="product_images" name="product_images[]"
                                                    accept="image/png, image/jpeg" multiple hidden>
                                                <div id="upload-box"
                                                    class="border-dashed border border-2 p-3 rounded text-center"
                                                    style="cursor: pointer;">
                                                    <p class="text-muted">Click or Drag to Upload Images</p>
                                                    <div id="preview-container" class="d-flex flex-wrap gap-3 mt-3">
                                                        @php
                                                            $gallery_images = DB::table('product_images')
                                                                ->where('product_id', $product->id)
                                                                ->get();
                                                        @endphp
                                                        @foreach ($gallery_images as $image)
                                                            @php
                                                                $imgPath =
                                                                    'images/ProductGalleryImages/' . $image->image_url;
                                                                $imgSrc = file_exists(public_path($imgPath))
                                                                    ? $image->image_url
                                                                    : 'defaultproduct.png';
                                                            @endphp
                                                            <div class="preview-item"
                                                                data-existing-id="{{ $image->id }}">
                                                                <img src="{{ url('public/images/ProductGalleryImages/' . $imgSrc) }}"
                                                                    alt="Gallery Image {{ $loop->index + 1 }}">
                                                                <button type="button" class="remove-btn"
                                                                    onclick="removeGalleryImage({{ $loop->index }}, event, {{ $image->id }})">×</button>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <span class="error-message" id="product_images_error"></span>
                                                @error('product_images.*')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">Update Product</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @include('include.footer')
        <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
        <script>
            const mainImageInput = document.getElementById('main_image');
            const mainImagePreview = document.getElementById('main-image-preview');
            const galleryInput = document.getElementById('product_images');
            const galleryPreview = document.getElementById('preview-container');
            const uploadBox = document.getElementById('upload-box');
            const form = document.getElementById('productForm');
            const productTitleInput = document.getElementById('product_title');
            const productSlugInput = document.getElementById('product_slug');
            const compositionsTextarea = document.getElementById('compositions');

            let mainImageFile = null;
            let galleryFileList = [];
            let removedImageIds = [];
            let isSlugValid = true;

            let existingImages = [
                @foreach ($gallery_images as $image)
                    {
                        id: {{ $image->id }},
                        url: "{{ url('public/images/ProductGalleryImages/' . (file_exists(public_path('images/ProductGalleryImages/' . $image->image_url)) ? $image->image_url : 'defaultproduct.png')) }}"
                    }
                    @if (!$loop->last)
                        ,
                    @endif
                @endforeach
            ];

            // Function to generate slug from title
            function generateSlug(title) {
                return title
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .replace(/^-|-$/g, '');
            }

            // Function to check slug uniqueness via AJAX
            async function checkSlugUniqueness(slug) {
                try {
                    const response = await fetch('{{ url('/') }}/check-slug', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            slug: slug,
                            product_id: {{ $product->id }}
                        })
                    });
                    const data = await response.json();
                    return !data.exists;
                } catch (error) {
                    console.error('Error checking slug:', error);
                    return false;
                }
            }

            // Debounce function
            function debounce(func, wait) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), wait);
                };
            }

            // Auto-generate slug from title
            productTitleInput.addEventListener('input', debounce(async () => {
                const title = productTitleInput.value.trim();
                const slug = generateSlug(title);
                productSlugInput.value = slug;
                clearErrors('product_slug');

                if (slug) {
                    isSlugValid = await checkSlugUniqueness(slug);
                    if (!isSlugValid) {
                        showError('product_slug',
                            'This slug is already taken. Please modify the title or slug.');
                    } else if (!/^[a-z0-9-]+$/.test(slug)) {
                        showError('product_slug',
                            'Slug must be lowercase, alphanumeric, and may contain hyphens.');
                        isSlugValid = false;
                    }
                } else {
                    isSlugValid = false;
                }
            }, 500));

            // Manual slug changes
            productSlugInput.addEventListener('input', debounce(async () => {
                const slug = productSlugInput.value.trim();
                clearErrors('product_slug');

                if (slug) {
                    isSlugValid = await checkSlugUniqueness(slug);
                    if (!isSlugValid) {
                        showError('product_slug', 'This slug is already taken. Please choose another.');
                    } else if (!/^[a-z0-9-]+$/.test(slug)) {
                        showError('product_slug',
                            'Slug must be lowercase, alphanumeric, and may contain hyphens.');
                        isSlugValid = false;
                    }
                } else {
                    isSlugValid = false;
                }
            }, 500));

            // Main image preview
            mainImageInput.addEventListener('change', () => {
                mainImageFile = mainImageInput.files[0];
                renderMainImagePreview();
            });

            function renderMainImagePreview() {
                mainImagePreview.innerHTML = '';
                if (mainImageFile) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.classList.add('preview-item');
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="Main Image Preview">
                            <button type="button" class="remove-btn" onclick="removeMainImage()">×</button>
                        `;
                        mainImagePreview.appendChild(div);
                    };
                    reader.readAsDataURL(mainImageFile);
                } else if ({{ $product->product_image ? 'true' : 'false' }}) {
                    const div = document.createElement('div');
                    div.classList.add('preview-item');
                    div.innerHTML = `
                        <img src="{{ url('/') }}/images/ProductMainImages/{{ $product->product_image }}" alt="Main Image Preview">
                        <button type="button" class="remove-btn" onclick="removeMainImage()">×</button>
                    `;
                    mainImagePreview.appendChild(div);
                }
                const dt = new DataTransfer();
                if (mainImageFile) dt.items.add(mainImageFile);
                mainImageInput.files = dt.files;
            }

            function removeMainImage() {
                mainImageFile = null;
                renderMainImagePreview();
            }

            // Gallery images preview and drag-and-drop
            uploadBox.addEventListener('click', (e) => {
                if (!e.target.classList.contains('remove-btn')) {
                    galleryInput.click();
                }
            });

            galleryInput.addEventListener('change', () => {
                galleryFileList = galleryFileList.concat(Array.from(galleryInput.files));
                renderGalleryPreview();
            });

            uploadBox.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadBox.classList.add('border-primary');
            });

            uploadBox.addEventListener('dragleave', () => {
                uploadBox.classList.remove('border-primary');
            });

            uploadBox.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadBox.classList.remove('border-primary');
                galleryFileList = galleryFileList.concat(Array.from(e.dataTransfer.files));
                renderGalleryPreview();
            });

            function renderGalleryPreview() {
                galleryPreview.innerHTML = '';

                // Render existing images (from server, excluding removed ones)
                existingImages.forEach((image, index) => {
                    if (!removedImageIds.includes(image.id)) {
                        const div = document.createElement('div');
                        div.classList.add('preview-item');
                        div.setAttribute('data-existing-id', image.id);
                        div.innerHTML = `
                            <img src="${image.url}" alt="Gallery Image ${index + 1}">
                            <button type="button" class="remove-btn" onclick="removeGalleryImage(${index}, event, ${image.id})">×</button>
                        `;
                        galleryPreview.appendChild(div);
                    }
                });

                // Render new images (uploaded but not yet saved)
                galleryFileList.forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.classList.add('preview-item');
                        div.setAttribute('data-new-index', index);
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="Preview ${index + 1}">
                            <button type="button" class="remove-btn" onclick="removeGalleryImage(${index}, event, null)">×</button>
                        `;
                        galleryPreview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });

                // Update the file input with the current galleryFileList
                const dt = new DataTransfer();
                galleryFileList.forEach(file => dt.items.add(file));
                galleryInput.files = dt.files;
            }

            function removeGalleryImage(index, event, imageId) {
                event.stopPropagation();
                if (imageId) {
                    // Remove existing image (from server)
                    removedImageIds.push(imageId);
                } else {
                    // Remove new image (not yet saved)
                    galleryFileList.splice(index, 1);
                }
                renderGalleryPreview();
            }

            // Form validation
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (await validateForm()) {
                    // Append removed image IDs to form data
                    if (removedImageIds.length > 0) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'removed_images';
                        input.value = JSON.stringify(removedImageIds);
                        form.appendChild(input);
                    }
                    form.submit();
                }
            });

            async function validateForm() {
                let isValid = true;
                clearErrors();

                // Product Title
                const productTitle = document.getElementById('product_title').value.trim();
                if (!productTitle) {
                    showError('product_title', 'Product title is required.');
                    isValid = false;
                } else if (productTitle.length > 255) {
                    showError('product_title', 'Product title cannot exceed 255 characters.');
                    isValid = false;
                }

                // Product Description
                const productDescription = document.getElementById('product_description').value.trim();
                if (!productDescription) {
                    showError('product_description', 'Product description is required.');
                    isValid = false;
                }

                // Product Usage
                const productUsage = document.getElementById('product_usage').value.trim();
                if (!productUsage) {
                    showError('product_usage', 'Product usage is required.');
                    isValid = false;
                }

                // Product Category
                const category = document.getElementById('category').value.trim();
                if (!category) {
                    showError('category', 'Product category is required.');
                    isValid = false;
                }

                // Product Slug
                const productSlug = document.getElementById('product_slug').value.trim();
                const slugRegex = /^[a-z0-9-]+$/;
                if (!productSlug) {
                    showError('product_slug', 'Product slug is required.');
                    isValid = false;
                } else if (productSlug.length > 255) {
                    showError('product_slug', 'Product slug cannot exceed 255 characters.');
                    isValid = false;
                } else if (!slugRegex.test(productSlug)) {
                    showError('product_slug', 'Slug must be lowercase, alphanumeric, and may contain hyphens.');
                    isValid = false;
                } else if (!isSlugValid) {
                    showError('product_slug', 'This slug is already taken. Please choose another.');
                    isValid = false;
                }

                // Per Unit Price
                const perUnitPrice = document.getElementById('per_unit_price').value;
                if (!perUnitPrice) {
                    showError('per_unit_price', 'Per unit price is required.');
                    isValid = false;
                } else if (isNaN(perUnitPrice) || perUnitPrice < 0) {
                    showError('per_unit_price', 'Per unit price must be a non-negative number.');
                    isValid = false;
                }

                // Total Stock
                // const totalStock = document.getElementById('total_stock').value;
                // if (!totalStock) {
                //     showError('total_stock', 'Total stock is required.');
                //     isValid = false;
                // } else if (!Number.isInteger(Number(totalStock)) || totalStock < 0) {
                //     showError('total_stock', 'Total stock must be a non-negative integer.');
                //     isValid = false;
                // }

                // Main Image (not required if already exists)
                if (mainImageFile) {
                    const validImageTypes = ['image/jpeg', 'image/png'];
                    if (!validImageTypes.includes(mainImageFile.type)) {
                        showError('main_image', 'Main image must be a JPEG or PNG.');
                        isValid = false;
                    } else if (mainImageFile.size > 2 * 1024 * 1024) {
                        showError('main_image', 'Main image must not exceed 2MB.');
                        isValid = false;
                    }
                }

                // Gallery Images
                if (galleryFileList.length > 0) {
                    const validImageTypes = ['image/jpeg', 'image/png'];
                    galleryFileList.forEach((file, index) => {
                        if (!validImageTypes.includes(file.type)) {
                            showError('product_images', `Gallery image ${index + 1} must be a JPEG or PNG.`);
                            isValid = false;
                        } else if (file.size > 2 * 1024 * 1024) {
                            showError('product_images', `Gallery image ${index + 1} must not exceed 2MB.`);
                            isValid = false;
                        }
                    });
                }

                // Compositions (Optional)
                const compositions = document.getElementById('compositions').value.trim();
                if (compositions && !compositions.match(/<table[\s>]/i)) {
                    showError('compositions',
                        'Please enter a valid HTML table (e.g., <table><tr><td>Content</td></tr></table>) if providing compositions.'
                    );
                    isValid = false;
                }

                return isValid;
            }

            function showError(fieldId, message) {
                const field = document.getElementById(fieldId);
                const errorElement = document.getElementById(`${fieldId}_error`);
                field.classList.add('is-invalid');
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }

            function clearErrors() {
                const fields = ['product_title', 'product_description', 'product_usage', 'product_slug', 'per_unit_price',
                    'total_stock', 'main_image', 'product_images', 'category', 'compositions'
                ];
                fields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    const errorElement = document.getElementById(`${fieldId}_error`);
                    if (field) field.classList.remove('is-invalid');
                    if (errorElement) {
                        errorElement.textContent = '';
                        errorElement.style.display = 'none';
                    }
                });
            }

            renderGalleryPreview();

            document.addEventListener('DOMContentLoaded', function() {
                ClassicEditor
                    .create(document.querySelector('#compositions'), {
                        table: {
                            contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties',
                                'tableCellProperties'
                            ],
                            tableProperties: {
                                defaultProperties: {
                                    borderStyle: 'solid',
                                    borderColor: '#000',
                                    borderWidth: '1px'
                                }
                            },
                            tableCellProperties: {
                                defaultProperties: {
                                    width: 'auto'
                                }
                            }
                        },
                        placeholder: 'Enter table data'
                    })
                    .catch(error => {
                        console.error(error);
                    });
            });
        </script>
    </main>
</body>

</html>
