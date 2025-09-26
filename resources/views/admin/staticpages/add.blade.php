<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Static Page Manager - Purple Admin</title>

    <!-- Purple Admin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />

    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-scroller">
        @include('partials.header')
        <div class="container-fluid page-body-wrapper">
            @include('partials.sidebar')

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title">Static Page Manager</h3>
                    </div>

                    <div class="row">
                        <div class="col-12 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Create Static Page</h4>

                                    <form action="{{ route('create-static-post') }}" method="POST">
                                        @csrf

                                        <!-- Title -->
                                        <div class="form-group mb-3">
                                            <label>Title</label>
                                            <input type="text" class="form-control" name="title"
                                                value="{{ old('title') }}" placeholder="Page Title">
                                            @error('title')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Slug -->
                                        <div class="form-group mb-3">
                                            <label>Slug</label>
                                            <input type="text" class="form-control" name="slug"
                                                value="{{ old('slug') }}" placeholder="page-slug">
                                            @error('slug')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Content -->
                                        <div class="form-group mb-3">
                                            <label>Content</label>
                                            <div id="summernote-toolbar-container" style="margin-bottom:5px;"></div>
                                            <textarea id="summernote-floating" name="content">{{ old('content') }}</textarea>
                                            @error('content')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                                        <button type="reset" class="btn btn-light">Cancel</button>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('partials.footer')
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/misc.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var $ = jQuery.noConflict(true);

            $('#summernote-floating').summernote({
                placeholder: 'Write your page content here...',
                height: 300,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                    ['font', ['superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']],
                    ['misc', ['undo', 'redo']]
                ],
                toolbarContainer: '#summernote-toolbar-container',
                callbacks: {
                    onChange: function(contents, $editable) {
                        // Update live preview div
                        $('#live-output').html(contents);

                        // Autosave if needed
                        localStorage.setItem('autosave_content', contents);

                        $('#html-output').text(contents);
                        // Autosave
                        localStorage.setItem('autosave_content', contents);
                    }
                }
            });

            // Load autosaved content if exists
            if (localStorage.getItem('autosave_content')) {
                var savedContent = localStorage.getItem('autosave_content');
                $('#summernote-floating').summernote('code', savedContent);
                $('#live-output').html(savedContent);
            } else {
                $('#live-output').html($('#summernote-floating').val());
            }
        });
    </script>

</body>

</html>
