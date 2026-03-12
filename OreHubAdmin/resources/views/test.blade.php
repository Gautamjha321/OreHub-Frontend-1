<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h1>Test Form</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('test.submit') }}" id="testForm">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Specifications</label>
                <div id="specifications-editor">{!! old('specifications_raw') !!}</div>
                @error('specifications_raw')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                <input type="hidden" name="specifications" id="specifications-hidden">
            </div>

            <button type="submit" class="btn btn-success">Submit</button>
        </form>
    </div>

    <script>
        // Initialize Summernote
        $('#specifications-editor').summernote({
            height: 300,
            placeholder: 'Insert specifications table here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Function to parse table data from Summernote content
        function extractTableData() {
            const content = $('#specifications-editor').summernote('code');
            const parser = new DOMParser();
            const doc = parser.parseFromString(content, 'text/html');
            const tables = doc.getElementsByTagName('table');
            const specifications = [];

            if (tables.length > 0) {
                const rows = tables[0].getElementsByTagName('tr');
                for (let i = 0; i < rows.length; i++) {
                    const cells = rows[i].getElementsByTagName('td');
                    if (cells.length >= 4) { // Ensure at least 4 columns
                        specifications.push({
                            compound: cells[0].textContent.trim() || '',
                            content_percent: parseFloat(cells[1].textContent.trim()) || 0,
                            element: cells[2].textContent.trim() || '',
                            content_ppm: parseFloat(cells[3].textContent.trim()) || 0
                        });
                    }
                }
            }
            return specifications;
        }

        // Update hidden input on change
        $('#specifications-editor').on('summernote.change', function() {
            const specifications = extractTableData();
            $('#specifications-hidden').val(JSON.stringify(specifications));
        });

        // Validate and update hidden input before submission
        $('#testForm').on('submit', function(e) {
            const specifications = extractTableData();
            if (specifications.length === 0) {
                e.preventDefault();
                alert('Please add at least one row to the specifications table.');
                return;
            }
            $('#specifications-hidden').val(JSON.stringify(specifications));
        });
    </script>
</body>
</html>