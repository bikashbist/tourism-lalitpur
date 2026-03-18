@extends('site.layouts.app')
@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<style>
    .our-blog-red {}

    /* .blog-section-abc {
        background-color: #00021d;
    } */
      .image-container {
        transition: transform 0.8s;
        overflow: hidden;
        width: 100%;
        height: 300px;
    }

    .image-container .image-container1 {
        transition: transform 0.8s;
        overflow: hidden;
        width: 100%;
        height: 250px;
    }

    .image-container .image-container1 img {
        transition: all 500ms ease-out;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-container .image-container1:hover img {
        transform: scale(1.1);
    }

    body {
        background-color: #fff;
        color: #fff;
    }

    .payment-section {
        padding: 50px;
        text-align: center;
    }

    .payment-logos img {
        max-width: 100px;
        margin: 10px;
    }

    .contact-btn {
        margin-top: 20px;
    }
    .eventgallary {
        background: linear-gradient(to bottom,
                rgba(233, 7, 7, 0.8),
                rgba(0, 0, 0, 0.8)),
            url(./image/LED-Screen-6.webp) no-repeat center center;
        background-size: cover;
        position: relative;
        height: 320px;
    }

    .youtub {
        font-size: 50px;
    }
    section.blog-section-hhh {
        background: #080034!important;
    }
</style>
@endsection
@section('content')
@if(isset($data['category_name']) && $data['category_name']->id == 1)
    {{-- Show eventgallary section --}}
    <section class="eventgallary">
        <div class="container payment-section">
            <div class="row">
                <div class="col-md-6 d-flex flex-column justify-content-center align-items-start">
                    {{-- Get current language title for category --}}
                    @php
                        $categoryTitle = '';
                        if (is_array($data['category_name']->title)) {
                            $categoryTitle = $data['category_name']->title[app()->getLocale()] ?? 
                                           $data['category_name']->title['en'] ?? '';
                        } else {
                            $decoded = json_decode($data['category_name']->title, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $categoryTitle = $decoded[app()->getLocale()] ?? $decoded['en'] ?? '';
                            } else {
                                $categoryTitle = $data['category_name']->title;
                            }
                        }
                    @endphp
                    <p class="py-4">{{ $categoryTitle }}</p>
                    <h1>{{ $categoryTitle }}</h1>
                    <p class="lead">See our Latest {{ $categoryTitle }}</p>
                </div>
                <div class="col-md-6 payment-logos">
                    <div class="youtub">
                        <a href="https://www.youtube.com/@NamasteSound" target="_blank">
                            <i class="bi bi-youtube text-danger"></i>
                        </a>
                        <h1>Watch LIVE</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    {{-- Show our-blog-red section --}}
    {{-- Get category title for background section --}}
    @php
        $categoryTitle = 'Category';
        $categoryThumb = asset('images/default.jpg');
        
        if(isset($data['category_name'])) {
            if (is_array($data['category_name']->title)) {
                $categoryTitle = $data['category_name']->title[app()->getLocale()] ?? 
                               $data['category_name']->title['en'] ?? 'Category';
            } else {
                $decoded = json_decode($data['category_name']->title, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $categoryTitle = $decoded[app()->getLocale()] ?? $decoded['en'] ?? 'Category';
                } else {
                    $categoryTitle = $data['category_name']->title;
                }
            }
            
            if(isset($data['category_name']->thumbs) && !empty($data['category_name']->thumbs)) {
                $categoryThumb = asset($data['category_name']->thumbs);
            }
        }
    @endphp
    
    <section class="our-blog-red" 
        style="
            background: 
                url('{{ $categoryThumb }}') 
                no-repeat center center;
            background-size: cover;
            position: relative;
            height: 300px;
        ">
        <div class="container">
            <div class="text-white py-3">
                <p class="py-4">{{ $categoryTitle }}</p>
                <h1>{{ $categoryTitle }}</h1>
                <p class="lead">
                    See our Latest {{ $categoryTitle }}
                </p>
            </div>
        </div>
    </section>
@endif


<section class="blog-section-abc" style="background-color:#080034">
    <div class="container py-4">
        <div class="row">
            @if(isset($data['rows']) && count($data['rows']) > 0)
            @foreach($data['rows'] as $row)
            <div class="col-md-4 blog-card">
                <a href="{{ route('site.post.show', ['id'=> $row->post_unique_id]) }}">
                    <div class="blog1">
                        <div class="blog2">
                            <img src="{{ asset($row->thumbs)}}" alt="Blog 1" />
                        </div>
                        <div class="blog-card-body-a">
                            @php
                                // Get the appropriate language title
                                $postTitle = '';
                                if (is_array($row->title)) {
                                    $postTitle = $row->title[app()->getLocale()] ?? 
                                                $row->title['en'] ?? '';
                                } else {
                                    $decoded = json_decode($row->title, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $postTitle = $decoded[app()->getLocale()] ?? $decoded['en'] ?? '';
                                    } else {
                                        $postTitle = $row->title;
                                    }
                                }
                            @endphp
                            <a href="{{ route('site.post.show', ['id'=> $row->post_unique_id]) }}">{{ $postTitle }}</a>
                        </div>
                    </div>
                </a>
                <p class="date">{{ date('F, Y, D', strtotime($row->publish_date)) }}</p>
                 {{-- <p class="date">{{ date('F, Y, D', strtotime($row->created_at)) }}</p>
          --}}
            </div>
            @endforeach
            @else
            {{-- Get category title for error message --}}
            @php
                $categoryTitle = 'Category';
                if(isset($data['category_name'])) {
                    if (is_array($data['category_name']->title)) {
                        $categoryTitle = $data['category_name']->title[app()->getLocale()] ?? 
                                       $data['category_name']->title['en'] ?? 'Category';
                    } else {
                        $decoded = json_decode($data['category_name']->title, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            $categoryTitle = $decoded[app()->getLocale()] ?? $decoded['en'] ?? 'Category';
                        } else {
                            $categoryTitle = $data['category_name']->title;
                        }
                    }
                }
            @endphp
            <h2>{{ $categoryTitle }} Not Found's !</h2>
            @endif
        </div>
    </div>
</section>
@endsection
@section('js')

@endsection