@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Add | SCMS
@endsection
@section('styles')
<!-- PLUGINS STYLES-->
<style>
    .nav-pills {
        justify-content: space-around;
    }

    .help-block {
        color: red;
    }

    .bootstrap-tagsinput {
        width: 100%;
    }

    .label-info {
        background-color: #17a2b8;
    }

    .label {
        display: inline-block;
        padding: .25em .4em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: .25rem;
        transition: color .15s ease-in-out, background-color .15s ease-in-out,
            border-color .15s ease-in-out, box-shadow .15s ease-in-out;
    }
    
    .upload-options {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .upload-option {
        flex: 1;
        text-align: center;
        padding: 20px;
        border: 2px solid #ddd;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .upload-option:hover {
        border-color: #007bff;
        background-color: #f8f9fa;
    }
    
    .upload-option.active {
        border-color: #007bff;
        background-color: #e7f3ff;
    }
    
    .upload-option i {
        font-size: 48px;
        margin-bottom: 10px;
    }
    
    .upload-form {
        display: none;
    }
    
    .upload-form.active {
        display: block;
    }
</style>
<link href="{{asset('assets/cms/plugin/dropzone/css/dropzone.css')}}" rel="stylesheet" />
@endsection
@section('content')

<h1 class="h4 text-primary">Add Content to Gallery</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <!-- Upload Options -->
        <div class="upload-options">
            <div class="upload-option active" data-type="image">
                <i class="fas fa-images text-primary"></i>
                <h4>Upload Images</h4>
                <p>Drag & drop images or click to browse</p>
            </div>
            <div class="upload-option" data-type="youtube">
                <i class="fab fa-youtube text-danger"></i>
                <h4>Add YouTube Videos</h4>
                <p>Add multiple YouTube video URLs</p>
            </div>
        </div>
        
        <!-- Image Upload Form -->
        <div id="image-upload-form" class="upload-form active">
            <form action="{{ route($_base_route.'.store')}}" class="dropzone" id="my-awesome-dropzone" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="album_id" value="{{ $id }}">
            </form>
        </div>
        
        <!-- YouTube Upload Form -->
        <div id="youtube-upload-form" class="upload-form">
            <form action="{{ route($_base_route.'.store') }}" method="POST">
                @csrf
                <input type="hidden" name="album_id" value="{{ $id }}">
                
                <div id="youtube-urls-container">
                    <div class="form-group">
                        <label for="youtube_url_0">YouTube URL</label>
                        <div class="input-group">
                            <input type="url" 
                                   name="youtube_urls[]" 
                                   id="youtube_url_0" 
                                   class="form-control" 
                                   placeholder="https://www.youtube.com/watch?v=VIDEO_ID"
                                   required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-danger remove-url" style="display: none;">Remove</button>
                            </div>
                        </div>
                        <small class="form-text text-muted">Paste the full YouTube URL here</small>
                    </div>
                </div>
                
                <button type="button" id="add-more-urls" class="btn btn-secondary mb-3">
                    <i class="fas fa-plus"></i> Add Another URL
                </button>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save YouTube Videos
                    </button>
                    <button type="button" id="switch-to-images" class="btn btn-outline-secondary">
                        <i class="fas fa-images"></i> Switch to Image Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="{{ asset('assets/cms/plugin/dropzone/dropzone.js') }}"></script>
<script>
    $(document).ready(function() {
        // Dropzone configuration
        Dropzone.options.myAwesomeDropzone = {
            paramName: "file",
            maxFilesize: 50, // MB
            acceptedFiles: "image/*",
            addRemoveLinks: true,
            dictDefaultMessage: "Drop images here or click to upload",
            dictRemoveFile: "Remove",
            init: function() {
                this.on("success", function(file, response) {
                    // You can add custom success handling here
                });
            }
        };
        
        // Upload type switching
        $('.upload-option').click(function() {
            const type = $(this).data('type');
            
            // Update active states
            $('.upload-option').removeClass('active');
            $(this).addClass('active');
            
            // Show corresponding form
            $('.upload-form').removeClass('active');
            $(`#${type}-upload-form`).addClass('active');
        });
        
        // YouTube URL management
        let urlCounter = 1;
        
        $('#add-more-urls').click(function() {
            const newInput = `
                <div class="form-group">
                    <label for="youtube_url_${urlCounter}">YouTube URL ${urlCounter + 1}</label>
                    <div class="input-group">
                        <input type="url" 
                               name="youtube_urls[]" 
                               id="youtube_url_${urlCounter}" 
                               class="form-control" 
                               placeholder="https://www.youtube.com/watch?v=VIDEO_ID"
                               required>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-danger remove-url">Remove</button>
                        </div>
                    </div>
                </div>`;
            
            $('#youtube-urls-container').append(newInput);
            urlCounter++;
            
            // Show remove buttons
            $('.remove-url').show();
        });
        
        // Remove URL field
        $(document).on('click', '.remove-url', function() {
            if ($('#youtube-urls-container .form-group').length > 1) {
                $(this).closest('.form-group').remove();
            }
        });
        
        // Switch back to images button
        $('#switch-to-images').click(function() {
            $('.upload-option[data-type="image"]').click();
        });
        
        // YouTube URL validation
        $('form').on('submit', function(e) {
            if ($('#youtube-upload-form').hasClass('active')) {
                let isValid = true;
                let urls = [];
                
                $('input[name="youtube_urls[]"]').each(function() {
                    const url = $(this).val().trim();
                    if (url !== '') {
                        // Basic YouTube URL validation
                        const youtubeRegex = /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/;
                        if (!youtubeRegex.test(url)) {
                            isValid = false;
                            $(this).addClass('is-invalid');
                            if (!$(this).next('.invalid-feedback').length) {
                                $(this).after('<div class="invalid-feedback">Please enter a valid YouTube URL</div>');
                            }
                        } else {
                            urls.push(url);
                            $(this).removeClass('is-invalid');
                            $(this).next('.invalid-feedback').remove();
                        }
                    }
                });
                
                if (urls.length === 0) {
                    alert('Please add at least one YouTube URL');
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
@endsection