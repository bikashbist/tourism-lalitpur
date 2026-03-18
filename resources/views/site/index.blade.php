@extends('site.layouts.app')
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/site/plugin/lightbox/lightbox.css') }}" />
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">

    <style>
        .banner-video {
            height: 500px;
            /* fixed height */
            width: 100%;
            /* full width */
            object-fit: cover;
            /* crop nicely if aspect ratio differs */
        }
    </style>
@endsection
@section('content')

    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach ($data['banner'] as $key => $row)
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="{{ $key }}"
                    class="{{ $key == 0 ? 'active' : '' }}" aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                    aria-label="Slide {{ $key + 1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner slider-img">
            @if (count($data['banner']) > 0)
                @foreach ($data['banner'] as $key => $row)
                    <div class="carousel-item position-relative {{ $key == 0 ? 'active' : '' }}">
                        <div class="banner-wrapper">
                            <img src="{{ asset($row->image) }}" class="d-block w-100 banner-img" alt="Banner Image">
                            <div class="carousel-caption container slider-test">
                                <h5>{{ $row->title[app()->getLocale()] ?? $row->title['en'] }}</h5>
                                <p>{!! $row->description[app()->getLocale()] ?? $row->description['en'] !!}</p>
                                <a class="read-more-slider" href="{{ $row->url }}">
                                    {{ $row->title_second[app()->getLocale()] ?? $row->title_second['en'] }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p>Slider Not Found!</p>
            @endif
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="container my-lg-5 my-3">
        <div class="row">
            <div class="col-lg-9">

                <div class="introduction ">
                    @php
                        $aboutCeos = App\Models\AboutCeo::all();
                    @endphp

                    @foreach ($aboutCeos as $aboutCeo)
                        <div class="about-text-namastey ">
                            <h2 class="bg-theme mb-0  py-2 text-white px-2 fs-4">
                                 {{ $aboutCeo->title[app()->getLocale()] ?? $aboutCeo->title['en'] }}
                            </h2>

                            <p> {!! $aboutCeo->short_description[app()->getLocale()] ?? $aboutCeo->short_description['en'] !!}</p>

                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-3">
                <div class="bg-teams h-100">
                    @php
                        $teams = App\Models\OurTeam::where('status', 1)->orderBy('display_order')->get();
                        $currentLocale = app()->getLocale(); // Get current language
                    @endphp

                    @if ($teams->count() > 0)
                        <div id="teamCarousel" class="carousel slide" data-bs-ride="carousel">
                            {{-- Indicators --}}
                            @if ($teams->count() > 1)
                                <div class="carousel-indicators">
                                    @foreach ($teams as $index => $team)
                                        <button type="button" data-bs-target="#teamCarousel"
                                            data-bs-slide-to="{{ $index }}"
                                            class="{{ $index == 0 ? 'active' : '' }}"
                                            aria-current="{{ $index == 0 ? 'true' : 'false' }}"
                                            aria-label="Slide {{ $index + 1 }}">
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            <div class="carousel-inner">
                                @foreach ($teams as $index => $team)
                                    {{-- Decode JSON data --}}
                                    @php
                                        $title = json_decode($team->title, true) ?? ['en' => '', 'np' => ''];
                                        $designation = json_decode($team->designation, true) ?? [
                                            'en' => '',
                                            'np' => '',
                                        ];
                                        $shortDescription = json_decode($team->short_description, true) ?? [
                                            'en' => '',
                                            'np' => '',
                                        ];

                                        // Get content in current locale, fallback to English
                                        $displayTitle = $title[$currentLocale] ?? ($title['en'] ?? 'Team Member');
                                        $displayDesignation =
                                            $designation[$currentLocale] ?? ($designation['en'] ?? '');
                                        $displayDescription =
                                            $shortDescription[$currentLocale] ?? ($shortDescription['en'] ?? '');
                                    @endphp

                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <div class="align-items-center mb-3 text-white text-center p-lg-4 p-3  rounded">
                                            <img src="{{ asset($team->image) }}"
                                                class="rounded-circle object-fit-cover me-3 shadow"
                                                alt="{{ $displayTitle }}" width="140" height="140" loading="lazy">

                                            <div class="mt-3">
                                                <h5 class="mb-0">{{ $displayTitle }}</h5>
                                                <small class="text-light d-block mb-2">
                                                    {{ $displayDesignation }}
                                                </small>

                                                @if (!empty($team->phone))
                                                    <p class="mb-2">
                                                        <i class="fas fa-phone-alt"></i>
                                                        <a href="tel:{{ $team->phone }}">{{ $team->phone }}</a>
                                                    </p>
                                                @endif

                                                @if (!empty($team->email))
                                                    <p class="mb-2">
                                                        <i class="fas fa-envelope"></i>
                                                        <a href="mailto:{{ $team->email }}">{{ $team->email }}</a>
                                                    </p>
                                                @endif

                                                {{-- @if (!empty($displayDescription))
                                                <p class="small text-muted">{!! Str::limit($displayDescription, 100) !!}</p>
                                            @endif --}}


                                                <a class="read-more-slider d-inline-block mt-3" href="#">
                                                    Read More
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Controls - Only show if more than 1 team member --}}
                            @if ($teams->count() > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-dark  p-2" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-dark  p-2" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            No team members found.
                        </div>
                    @endif
                </div>
            </div>





        </div>
    </div>
    {{-- calender section for later use --}}
    {{-- <div class="calendar-section">
        <div class="container">
            <div class=" my-lg-4 my-3">
                <div id="calendar"></div>
            </div>
        </div>
    </div> --}}



    <section class="services-section-a">
        <div class="container py-3">
            @php
                $currentLocale = app()->getLocale(); // Get current language
            @endphp

            <h2 class="mb-2 text-center text-white">
                @if ($currentLocale == 'np')
                    हाम्रो सेवाहरू
                @else
                    Our Services
                @endif
            </h2>
            <p class="mb-5 text-center text-white">
                @if ($currentLocale == 'np')
                    हामी गुणस्तर र व्यावसायिकतालाई सबैभन्दा माथि राख्छौं
                @else
                    We Put Quality and Professionalism Above Every Else
                @endif
            </p>

            <div class="row">
                @if (isset($data['services']) && count($data['services']) > 0)
                    @foreach ($data['services'] as $key => $row)
                        @php
                            // Decode JSON data for multilingual fields
                            $title = json_decode($row->title, true) ?? ['en' => '', 'np' => ''];
                            $description = json_decode($row->description, true) ?? ['en' => '', 'np' => ''];
                            $shortDescription = json_decode($row->short_description, true) ?? ['en' => '', 'np' => ''];

                            // Get content in current locale with fallback to English
                            $displayTitle = $title[$currentLocale] ?? ($title['en'] ?? 'Service');
                            $displayDescription = $description[$currentLocale] ?? ($description['en'] ?? '');
                            $displayShortDescription =
                                $shortDescription[$currentLocale] ?? ($shortDescription['en'] ?? '');
                        @endphp

                        <div class="col-md-6 mb-4">
                            <a href="{{ route('site.services.show', ['id' => $row->id]) }}"
                                class="Live-Event-Management">
                                <div class="service-box d-flex align-items-center justify-content-between hover-box">
                                    <h4 class="ml-3">{{ $displayTitle }}</h4>
                                    <img src="{{ asset($row->image) }}" class="img-fluid" alt="{{ $displayTitle }}">
                                </div>
                                @if (!empty($displayShortDescription))
                                    <p class="service-short-desc mt-2 text-white">
                                        {{ Str::limit($displayShortDescription, 100) }}</p>
                                @endif
                            </a>
                        </div>
                    @endforeach
                @else
                    <p class="container" style="text-align: center;">
                        @if ($currentLocale == 'np')
                            कुनै सेवाहरू फेला परेनन् !!
                        @else
                            Services Not Found !!
                        @endif
                    </p>
                @endif

                <div class="d-flex justify-content-center py-4" style="gap: 20px;">
                    <div class="">
                        <a href="{{ route('site.contact') }}" class="lern-more-box">
                            @if ($currentLocale == 'np')
                                थप जान्नुहोस्
                            @else
                                Learn More
                            @endif
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    {{-- <section class="blog-section" style="background-color: #fff">
        <div class="container py-lg-4 py-3">
            <div class="row">
                <div class="col-12 py-2">
                    <h1 class=" bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">Place To see</h1>
                </div>

                @php
                    use App\Models\BlogCategory;
                    $categories = BlogCategory::where('status', 1)->where('id', '>', 5)->orderBy('order')->get();
                @endphp

                @if ($categories->count())
                    @foreach ($categories as $category)
                        <div class="col-md-4 blog-card py-2">
                            <a class="text-decoration-none"
                                href="{{ route('site.category.show', ['id' => $category->id]) }}">
                                <div class="blog1">
                                    <div class="blog2">
                                        @if ($category->thumbs)
                                            <img src="{{ asset($category->thumbs) }}" alt="{{ $category->title }}">
                                        @else
                                            <div class="bg-secondary d-flex align-items-center justify-content-center"
                                                style="height: 200px;">
                                                <i class="fas fa-image text-white fa-2x"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="blog-card-body py-2">
                                        <h5 class="text-dark">{{ $category->title }}</h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p class="text-white">No categories found.</p>
                @endif
            </div>
        </div>
    </section> --}}

    {{-- <section class="blog-section">
        <div class="container py-5">
            <div class="row">
                <div class="col-6">
                    @if (isset($data['photo_gallery']))
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            Photo Gallery
                        </h1>
                    @endif
                </div>
                <div class="col-6 text-right">
                    @if (isset($data['photo_gallery']))
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $data['photo_gallery_category_id'] ?? 16]) }}">
                                Photo Gallery
                            </a>
                        </p>
                    @endif
                </div>

                @if (!empty($data['photo_gallery']))
                    @foreach ($data['photo_gallery'] as $row)
                        <div class="col-md-4 blog-card py-2">
                            <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                <div class="blog1">
                                    <div class="blog2">
                                        <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}">
                                    </div>
                                    <div class="blog-card-body py-2">
                                        <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                            {{ $row->current_title }}
                                        </a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p>{{ __('No Blogs Found!') }}</p>
                @endif
            </div>
        </div>
    </section> --}}
    

    <section class="travel-section">
        <div class="container py-5">
            <div class="row g-3">
                <div class="col-6">
                    @if (isset($data['photo_gallery']))
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            
                             @if ($currentLocale == 'np')
                                फोटो ग्यालरी
                            @else
                                Photo Gallery
                            @endif
                        </h1>
                    @endif
                </div>
                <div class="col-6 text-right">
                    @if (isset($data['photo_gallery']))
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $data['photo_gallery_category_id'] ?? 16]) }}">
                                   @if ($currentLocale == 'np')
                                फोटो ग्यालरी
                            @else
                                Photo Gallery
                            @endif
                            </a>
                        </p>
                    @endif
                </div>
                @if (!empty($data['photo_gallery']))
                    @foreach ($data['photo_gallery'] as $index => $row)
                        @php
                            // Assign classes based on position
                            $classes = '';
                            if ($index == 0 || $index == 2) {
                                $classes = 'col-md-3'; // equal size
                            } elseif ($index == 1) {
                                $classes = 'col-md-6'; // bigger
                            } elseif ($index == 3 || $index == 4) {
                                $classes = 'col-md-6'; // equal second row
                            }
                        @endphp

                        <div class="{{ $classes }}">
                            <div class="destination-card position-relative h-100">
                                <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                    <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}"
                                        class="img-fluid w-100 rounded">
                                    <div
                                        class="destination-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white">
                                        <h5 class="fw-bold mb-1">{{ $row->current_title }} </h5>
                                        <p class="mb-0">Tours Available: {{ $row->tours_count ?? 0 }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>{{ __('No Destinations Found!') }}</p>
                @endif
            </div>
        </div>
    </section>

        <section class="travel-section">
        <div class="container py-5">
            <div class="row g-3">
                <div class="col-6">
                    @if (isset($data['video_gallery']))
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            
                               @if ($currentLocale == 'np')
                                भिडियो ग्यालरी
                            @else
                                Video Gallery
                            @endif
                        </h1>
                    @endif
                </div>
                <div class="col-6 text-right">
                    @if (isset($data['video_gallery']))
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $data['video_gallery_category_id'] ?? 16]) }}">
                                 @if ($currentLocale == 'np')
                                भिडियो ग्यालरी
                            @else
                                Video Gallery
                            @endif
                            </a>
                        </p>
                    @endif
                </div>
                @if (!empty($data['video_gallery']))
                    @foreach ($data['video_gallery'] as $index => $row)
                        @php
                            // Assign classes based on position
                            $classes = '';
                            if ($index == 0 || $index == 2) {
                                $classes = 'col-md-3'; // equal size
                            } elseif ($index == 1) {
                                $classes = 'col-md-6'; // bigger
                            } elseif ($index == 3 || $index == 4) {
                                $classes = 'col-md-4'; // equal second row
                            }
                        @endphp

                        <div class="{{ $classes }}">
                            <div class="destination-card position-relative h-100">
                                <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                    <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}"
                                        class="img-fluid w-100 rounded">
                                    <div
                                        class="destination-overlay position-absolute bottom-0 start-0 w-100 p-3 text-white">
                                        <h5 class="fw-bold mb-1">{{ $row->current_title }} </h5>
                                        <p class="mb-0">Tours Available: {{ $row->tours_count ?? 0 }}</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p>{{ __('No Destinations Found!') }}</p>
                @endif
            </div>
        </div>
    </section>
  
    <section class="news-section">
        <div class="container py-lg-4 py-3">
            <div class="row">
                <div class="col-6 py-3">
                    @if (isset($data['news_category']))
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            {{ __('News') }}
                        </h1>
                    @endif
                </div>
                <div class="col-6 text-right py-3">
                    @if (isset($data['news_category']))
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $data['news_category']->id]) }}">
                                {{ __('All News') }}
                            </a>
                        </p>
                    @endif
                </div>

                @if (!empty($data['news_posts']))
                    @foreach ($data['news_posts'] as $row)
                        <div class="col-md-4 blog-card py-2">
                            <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                <div class="blog1 news-blog-posts">
                                    <div class="blog2">
                                        <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}">
                                    </div>
                                    <div class="blog-card-body py-2">
                                        <a class="text-white"
                                            href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                            {{ $row->current_title }}
                                        </a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p>{{ __('No News Found!') }}</p>
                @endif
            </div>
        </div>
    </section>
    <section class="blog-section">
        <div class="container py-5">
            <div class="row">
                <div class="col-6">
                    @if (isset($data['blog_category']))
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            {{ __('Blog') }}
                        </h1>
                    @endif
                </div>
                <div class="col-6 text-right">
                    @if (isset($data['blog_category']))
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $data['blog_category']->id]) }}">
                                {{ __('All Blogs') }}
                            </a>
                        </p>
                    @endif
                </div>

                @if (!empty($data['blog_posts']))
                    @foreach ($data['blog_posts'] as $row)
                        <div class="col-md-4 blog-card py-2">
                            <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                <div class="blog1 blogs-blog-posts">
                                    <div class="blog2">
                                        <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}">
                                    </div>
                                    <div class="blog-card-body py-2">
                                        <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                            {{ $row->current_title }}
                                        </a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p>{{ __('No Blogs Found!') }}</p>
                @endif
            </div>
        </div>
    </section>


    <section class="event-section">
        <div class="container pb-lg-5 pb-3">
            <div class="row">
                <div class="col-6">
                    @if (isset($data['event_category']))
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            {{ __('Events') }}
                        </h1>
                    @endif
                </div>
                <div class="col-6 text-right">
                    @if (isset($data['event_category']))
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $data['event_category']->id]) }}">
                                {{ __('All Events') }}
                            </a>
                        </p>
                    @endif
                </div>

                @if (!empty($data['event_posts']))
                    @foreach ($data['event_posts'] as $row)
                        <div class="col-md-4 blog-card py-2">
                            <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                <div class="blog1 blogs-blog-posts">
                                    <div class="blog2">
                                        <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}">
                                    </div>
                                    <div class="blog-card-body py-2">
                                        <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                            {{ $row->current_title }}
                                        </a>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p>{{ __('No Events Found!') }}</p>
                @endif
            </div>
        </div>
    </section>


    


    {{-- @foreach ($data['categories'] as $catData)
        <section class="blog-section">
            <div class="container py-5">
                <div class="row">
                    <div class="col-6">
                        <h1 class="bg-theme d-inline-block text-white px-3 py-2 fs-4 mb-0">
                            {{ $catData['category']->title }}
                        </h1>
                    </div>
                    <div class="col-6 text-right">
                        <p class="view-all">
                            <a class="fw-bold"
                                href="{{ route('site.category.show', ['id' => $catData['category']->id]) }}">
                                {{ __('View All') }}
                            </a>
                        </p>
                    </div>

                    @if (!empty($catData['posts']))
                        @foreach ($catData['posts'] as $row)
                            <div class="col-md-4 blog-card py-2">
                                <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                    <div class="blog1">
                                        <div class="blog2">
                                            <img src="{{ asset($row->thumbs) }}" alt="{{ $row->current_title }}">
                                        </div>
                                        <div class="blog-card-body py-2">
                                            <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                                {{ $row->current_title }}
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @else
                        <p>{{ __('No posts found!') }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endforeach --}}
@endsection
@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const slider = document.querySelector("#slider ul");
            const slides = document.querySelectorAll("#slider ul li");
            let index = 0;

            function moveRight() {
                index = (index + 1) % slides.length;
                slider.style.transform = `translateX(-${index * 100}%)`;
            }

            function moveLeft() {
                index = (index - 1 + slides.length) % slides.length;
                slider.style.transform = `translateX(-${index * 100}%)`;
            }

            document.querySelector(".control_next").addEventListener("click", moveRight);
            document.querySelector(".control_prev").addEventListener("click", moveLeft);

            setInterval(moveRight, 19000); // Automatic sliding
        });
    </script>
    <script src="{{ asset('assets/site/plugin/lightjs/lightbox-plus-jquery.js') }}"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/@splidejs/splide-extension-auto-scroll@0.4.2/dist/js/splide-extension-auto-scroll.min.js">
    </script>

    <!-- FullCalendar JS -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Splide('#artistSplide', {
                type: 'loop',
                perPage: 4,
                gap: '0rem',
                arrows: false,
                pagination: false,
                drag: false,
                autoScroll: {
                    speed: 1, // Controls scroll speed
                    pauseOnHover: false, // Prevents pause on hover
                    pauseOnFocus: false, // Prevents pause on focus
                    rewind: false, // Keeps it looping
                },
                breakpoints: {
                    1200: {
                        perPage: 4
                    },
                    992: {
                        perPage: 3
                    },
                    768: {
                        perPage: 2
                    },
                    576: {
                        perPage: 1
                    }
                }
            }).mount({
                AutoScroll: window.splide.Extensions.AutoScroll
            });
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            // Get calendar events from PHP (only category 19)
            var calendarEvents = @json($data['calendar_events'] ?? []);

            // If no events, show a message
            if (calendarEvents.length === 0) {
                calendarEl.innerHTML = '<div class="text-center py-5"><p>No calendar events found.</p></div>';
                return;
            }

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 650,
                events: calendarEvents,

                // Make events clickable to view the post
                eventClick: function(info) {
                    if (info.event.url) {
                        window.location.href = info.event.url;
                    }
                },

                // Optional: Customize event appearance
                eventContent: function(arg) {
                    return {
                        html: '<div style="padding: 2px; font-size: 12px;">' + arg.event.title +
                            '</div>'
                    };
                }
            });

            calendar.render();
        });
    </script>
@endsection
