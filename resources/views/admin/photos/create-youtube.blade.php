@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Add YouTube Videos | SCMS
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

    .youtube-input-group {
        margin-bottom: 15px;
    }

    .btn-add-more {
        margin-top: 10px;
    }
</style>
@endsection
@section('content')

<h1 class="h4 text-primary">Add YouTube Videos to Gallery</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.store') }}" method="POST">
            @csrf
            <input type="hidden" name="album_id" value="{{ $id }}">
            
            <div id="youtube-urls-container">
                <div class="youtube-input-group">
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
                </div>
            </div>
            
            <button type="button" id="add-more-urls" class="btn btn-secondary btn-add-more">
                <i class="fas fa-plus"></i> Add Another URL
            </button>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save All Videos
                </button>
                <a href="{{ route('admin.photos.index', $id) }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let urlCounter = 1;
        
        // Add more URL fields
        $('#add-more-urls').click(function() {
            const newInput = `
                <div class="youtube-input-group">
                    <label for="youtube_url_${urlCounter}">YouTube URL</label>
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
            
            // Show remove button on all but first
            $('.remove-url').show();
        });
        
        // Remove URL field
        $(document).on('click', '.remove-url', function() {
            if ($('.youtube-input-group').length > 1) {
                $(this).closest('.youtube-input-group').remove();
            }
        });
        
        // Validate YouTube URLs on form submit
        $('form').submit(function(e) {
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
                        $(this).after('<div class="invalid-feedback">Please enter a valid YouTube URL</div>');
                    } else {
                        urls.push(url);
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
        });
    });
</script>
@endsection