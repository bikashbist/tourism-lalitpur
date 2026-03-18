@extends('site.layouts.app')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        .lightbox-image-details img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
    </style>

    {{-- LightGallery core + plugins --}}
    <link href="{{ asset('assets/site/lightgallery/dist/css/lightgallery.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/lightgallery/dist/css/lg-zoom.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/site/lightgallery/dist/css/lg-fb-comment-box.min.css') }}" rel="stylesheet">
@endsection


@section('content')
    <section class="news-blog news-blog-services d-flex align-items-center justify-content-center"
        style="background: linear-gradient(to bottom, rgba(145, 138, 138, 0), rgba(0, 0, 0, 0)), 
           url('{{ asset($data['single']->image) }}') no-repeat center center;
           background-size: cover; position: relative; height: 300px;">

        <div class="container">
            <div class="d-flex align-items-center justify-content-center">
                {{-- <div class="d-flex justify-content-center py-5">
                <div class="px-2">
                    <a href="" class=" bg-dark-a ">
                        <span>Gallery</span>
                    </a>
                </div>
            </div> --}}
                <div>
                    <div class="text-center text-white">
                        <h2>
                            @if (isset($data['single']->title))
                                {{ $data['single']->title }}
                            @endif
                        </h2>
                    </div>
                    <div class="d-flex justify-content-center ">
                        <div class="d-flex namaste-text-details">
                            @if (isset($all_view['setting']->logo))
                                <img class="namaste-logo-details" src="{{ asset($all_view['setting']->logo) }}">
                            @endif
                            <p class="px-2">
                                BY <a href="">
                                    @if (isset($all_view['setting']->site_name))
                                        {{ $all_view['setting']->site_name }}
                                    @endif
                                </a> / {{ date('F, Y, D', strtotime($data['single']->created_at)) }} / IN
                                <a href="">
                                    @if (isset($data['single']->postCategory))
                                        {{ $data['single']->postCategory->title }}
                                    @endif
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="services-gallery-photo" style="background-color: #fff;">
        <div class="container py-4">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row py-3" id="lightgallery">
                        @if (isset($data['file']))
                            @foreach ($data['file'] as $row)
                                <a href="{{ $row->file }}" data-lg-size="1024-800" class="col-lg-4 col-md-6 py-2">
                                    <img alt="{{ $row->title }}" class="w-100" src="{{ $row->file }}" />
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


@section('js')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

    {{-- LightGallery core + plugins --}}
    <script src="{{ asset('assets/site/lightgallery/dist/js/lightgallery.min.js') }}"></script>
    <script src="{{ asset('assets/site/lightgallery/dist/js/lg-zoom.min.js') }}"></script>
    <script src="{{ asset('assets/site/lightgallery/lib/jquery.mousewheel.min.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#lightgallery').lightGallery({
                selector: 'a',
                zoom: true, // enable zoom plugin
                actualSize: false, // disable snap-to-full on double tap
                scale: 0.5, // initial zoom scale (50%)
                enableZoomAfter: 300, // delay before zoom is enabled
                download: false // optional: hide download button
            });
        });
    </script>
@endsection
