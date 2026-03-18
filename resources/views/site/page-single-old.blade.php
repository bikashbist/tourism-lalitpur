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
</style>
@endsection

@section('content')
<section class="our-blog-red"
    style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0),rgba(0, 0, 0, 0)),
           url({{ asset($data['single']->thumbs ?? 'images/placeholder.png') }}) 
           no-repeat center center;
           background-size: cover;
           position: relative;
           height: 300px;">

    <div class="container">
        <div class="text-white py-3">
            @if(isset($data['single']->title))
                <p class="py-4">{{ $data['single']->title }}</p>
                <h1>{{ $data['single']->title }}</h1>
            @endif
        </div>
    </div>
</section>
<section style="background-color: #fff">
    <div class="container py-3">
        <div class="row">
             {!! $data['single']->short_description !!} 
           
            @if(isset($data['files']))
                @foreach($data['files'] as $row)
                    @if(!empty($row->file))
                        <div class="col-md-4 blog-card mb-3">
                            <a href="{{ $row->file }}"
                               data-fancybox="gallery"
                               data-caption="{{ $row->title ?? 'Image' }}">
                                <div class="installation1">
                                    <div class="installation2">
                                        <img src="{{ $row->file }}"
                                             alt="{{ $row->title ?? 'Gallery Image' }}"
                                             onerror="this.src='{{ asset('images/placeholder.png') }}'">
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endif
                @endforeach
            @else
                <p class="text-white">No Image Found</p>
            @endif
            
        </div>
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
                Toolbar: { display: ["close", "fullscreen", "download"] },
                Thumbs: false,
                Spinner: true
            });
        }
    });
</script>
@endsection
