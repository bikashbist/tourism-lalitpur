@extends('site.layouts.app')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css" />

<style>
    .installation1 {
        transition: transform 0.8s;
        overflow: hidden;
        width: 100%;
        height: 300px;
    }

    .installation1 .installation2 {
        transition: transform 0.8s;
        overflow: hidden;
        width: 100%;
        height: 250px;
    }

    .installation1 .installation2 img {
        transition: all 500ms ease-out;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .installation1 .installation2:hover img {
        transform: scale(1.1);
    }
    
    .page-content {
        color: #333;
        line-height: 1.8;
    }
    
    .page-content p {
        margin-bottom: 1.5rem;
    }
</style>
@endsection

@section('content')
<?php
    // Helper function to get multilingual content
    function getMultilingual($data, $default = '') {
        if (is_array($data)) {
            return $data[app()->getLocale()] ?? $data['en'] ?? $default;
        }
        
        $decoded = json_decode($data, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded[app()->getLocale()] ?? $decoded['en'] ?? $default;
        }
        
        return $data ?: $default;
    }
    
    // Get multilingual title and description
    $pageTitle = isset($data['single']->title) ? getMultilingual($data['single']->title, 'Untitled Page') : 'Untitled Page';
    $pageDescription = isset($data['single']->short_description) ? getMultilingual($data['single']->short_description, '') : '';
    $pageThumb = $data['single']->thumbs ?? 'images/placeholder.png';
?>
<section class="our-blog-red"
    style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0),rgba(0, 0, 0, 0)),
           url({{ asset($pageThumb) }}) 
           no-repeat center center;
           background-size: cover;
           position: relative;
           height: 300px;">
    <div class="container">
        <div class="text-white py-3">
            <div class="py-4"></div>
            <h1>{{ $pageTitle }}</h1>
        </div>
    </div>
</section>

<section style="background-color: #fff">
    <div class="container py-5">
        @if(!empty($pageDescription))
        <div class="row">
            <div class="col-12 page-content">
                {!! $pageDescription !!}
            </div>
        </div>
        @endif
        
        @if(isset($data['files']) && $data['files']->count() > 0)
        <div class="row mt-5">
            <h3 class="mb-4">Gallery</h3>
            @foreach($data['files'] as $row)
                @php
                    $fileTitle = isset($row->title) ? getMultilingual($row->title, 'Gallery Image') : 'Gallery Image';
                @endphp
                
                @if(!empty($row->file))
                <div class="col-md-4 col-sm-6 mb-4">
                    <a href="{{ asset($row->file) }}"
                       data-fancybox="gallery"
                       data-caption="{{ $fileTitle }}">
                        <div class="installation1">
                            <div class="installation2">
                                <img src="{{ asset($row->file) }}"
                                     alt="{{ $fileTitle }}"
                                     onerror="this.src='{{ asset('images/placeholder.png') }}'">
                            </div>
                        </div>
                        @if($fileTitle && $fileTitle !== 'Gallery Image')
                        <div class="mt-2 text-center">
                            <p class="mb-0 text-dark">{{ $fileTitle }}</p>
                        </div>
                        @endif
                    </a>
                </div>
                @endif
            @endforeach
        </div>
        @endif
        
        @if(!isset($data['files']) || $data['files']->count() == 0)
        <div class="row">
            <div class="col-12 text-center">
                <p class="text-muted">No gallery images found for this page.</p>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const galleryItems = document.querySelectorAll("[data-fancybox='gallery']");
        if (galleryItems.length > 0) {
            Fancybox.bind("[data-fancybox='gallery']", {
                Toolbar: { 
                    display: ["close", "fullscreen", "download"] 
                },
                Thumbs: false,
                Spinner: true,
                Image: {
                    zoom: true
                }
            });
        }
        
        // Optional: Add image lazy loading
        const images = document.querySelectorAll('.installation2 img');
        images.forEach(img => {
            img.loading = 'lazy';
        });
    });
</script>
@endsection