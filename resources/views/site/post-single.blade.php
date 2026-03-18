@extends('site.layouts.app')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css" />

    <style>
        p {
            margin-top: 0;
            margin-bottom: 1rem;
            color: #fff;
        }

        .lightbox-image-details img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .search-input {
            border-radius: 20px 0 0 20px !important;
            border: 1px solid #495057;
            padding: 10px 15px;
        }

        .search-btn {
            border-radius: 0 20px 20px 0 !important;
            border: 1px solid #495057;
            padding: 10px 15px;
        }

        .post {
            transition: all 0.3s ease;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .post:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .post img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }

        .no-posts-message {
            padding: 15px;
            text-align: center;
            font-style: italic;
        }
    </style>
@endsection

@section('content')
    <?php
    // Helper function to get multilingual title
    function getMultilingualTitle($titleData)
    {
        if (is_array($titleData)) {
            return $titleData[app()->getLocale()] ?? ($titleData['en'] ?? '');
        }
    
        $decoded = json_decode($titleData, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded[app()->getLocale()] ?? ($decoded['en'] ?? '');
        }
    
        return $titleData;
    }
    
    // Get the single post title
    $singlePostTitle = '';
    if (isset($data['single']->title)) {
        $singlePostTitle = getMultilingualTitle($data['single']->title);
    }
    
    // Get the single post description
    $singlePostDescription = '';
    if (isset($data['single']->short_description)) {
        $singlePostDescription = getMultilingualTitle($data['single']->short_description);
    }
    ?>
    <section class="news-blog d-flex align-items-center"
        style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.8),rgba(0, 0, 0, 0.8)),url('{{ asset($data['single']->thumbs) }}') no-repeat center center;background-size: cover;position: relative;height: 300px;">
        <div class="container">
            <div class="text-center text-white">
                <h2>
                    {{ $singlePostTitle }}
                </h2>
                <p class="text-center text-white" style="font:bold;color:#fff;">
                {!! mb_strimwidth($singlePostDescription, 0, 200) !!}
            </p>
            </div>
        </div>
    </section>

    <section style="background-color: #00021D;">
        <div class="container py-4">
            <div class="row">
                <div class="col-lg-8">
                    <div>
                        @if (isset($data['single']->thumbs))
                            <img class="w-100" src="{{ asset($data['single']->thumbs) }}">
                        @else
                            <p>Image Not Found !</p>
                        @endif
                    </div>

                    <div class="py-4 text-container-main text-white">
                        <p>{!! $singlePostDescription !!}</p>
                    </div>
                    <div class="row">
                        <!-- Gallery Loop -->
                        <?php
                        $model = new App\Models\Album();
                        $album_id = $model->where('post_id', $data['single']->id)->orderBy('id', 'asc')->first();
                        $photosModel = new App\Models\Photos();
                        if (isset($album_id->id)) {
                            $photos = $photosModel->where('album_id', $album_id->id)->get();
                        }
                        ?>

                        @if (isset($photos) && $photos->count() > 0)
                            @foreach ($photos as $row)
                                <div class="col-lg-4 col-md-6 py-2">
                                    @if ($row->type === 'youtube' && $row->youtube_url)
                                        <!-- YouTube Video Display -->
                                        <a href="#" class="youtube-video-link"
                                            data-youtube-id="{{ $row->youtube_url }}" data-fancybox="gallery"
                                            data-caption="{{ $row->title ?? 'YouTube Video' }}">
                                            <div class="namaste-image-details youtube-thumbnail-container">
                                                <img src="https://img.youtube.com/vi/{{ $row->youtube_url }}/hqdefault.jpg"
                                                    alt="{{ $row->title ?? 'YouTube Video' }}" class="youtube-thumbnail">
                                                <div class="youtube-play-overlay">
                                                    <i class="fab fa-youtube"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <div style="display: none;" id="youtube-embed-{{ $row->id }}">
                                            <iframe width="560" height="315"
                                                src="https://www.youtube.com/embed/{{ $row->youtube_url }}" frameborder="0"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen>
                                            </iframe>
                                        </div>
                                    @else
                                        <!-- Image Display -->
                                        <a href="{{ asset($row->image) }}" data-fancybox="gallery"
                                            data-caption="{{ $row->title ?? 'Gallery Image' }}">
                                            <div class="namaste-image-details">
                                                <img src="{{ asset($row->image) }}"
                                                    alt="{{ $row->title ?? 'Gallery Image' }}" loading="lazy">
                                            </div>
                                        </a>
                                    @endif

                                    @if ($row->title)
                                        <div class="gallery-caption mt-2">
                                            <p class="mb-0 text-center small">{{ $row->title }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        @else
                            <div class="col-12">
                                <p class="text-center text-muted">No media found in this gallery</p>
                            </div>
                        @endif
                    </div>

                    <!-- Add this CSS to your styles -->
                    <style>
                        .namaste-image-details {
                            position: relative;
                            overflow: hidden;
                            border-radius: 8px;
                            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                            transition: transform 0.3s, box-shadow 0.3s;
                            height: 250px;
                            /* Fixed height for consistency */
                        }

                        .namaste-image-details:hover {
                            transform: translateY(-5px);
                            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
                        }

                        .namaste-image-details img {
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                            transition: transform 0.3s;
                        }

                        .namaste-image-details:hover img {
                            transform: scale(1.05);
                        }

                        .youtube-thumbnail-container {
                            background: #000;
                            position: relative;
                        }

                        .youtube-play-overlay {
                            position: absolute;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                            background: rgba(255, 0, 0, 0.8);
                            width: 60px;
                            height: 60px;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            opacity: 0.9;
                            transition: all 0.3s;
                        }

                        .youtube-thumbnail-container:hover .youtube-play-overlay {
                            background: #ff0000;
                            transform: translate(-50%, -50%) scale(1.1);
                            opacity: 1;
                        }

                        .youtube-play-overlay i {
                            color: white;
                            font-size: 24px;
                            margin-left: 3px;
                            /* Center the play icon */
                        }

                        .gallery-caption {
                            padding: 5px 10px;
                            background: #f8f9fa;
                            border-radius: 4px;
                            margin-top: 5px;
                        }

                        .youtube-video-link {
                            text-decoration: none;
                            color: inherit;
                            display: block;
                        }
                    </style>

                    <!-- Add this JavaScript if using Fancybox for YouTube videos -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            // Handle YouTube video clicks
                            document.querySelectorAll('.youtube-video-link').forEach(function(link) {
                                link.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    const youtubeId = this.getAttribute('data-youtube-id');
                                    const videoId = this.closest('.col-lg-4').querySelector(
                                        '[id^="youtube-embed-"]').id;

                                    // Open fancybox with YouTube embed
                                    Fancybox.show([{
                                        src: `https://www.youtube.com/embed/${youtubeId}?autoplay=1`,
                                        type: 'iframe',
                                        caption: this.getAttribute('data-caption')
                                    }]);
                                });
                            });

                            // Lazy loading for images
                            const images = document.querySelectorAll('img[loading="lazy"]');
                            if ('IntersectionObserver' in window) {
                                const imageObserver = new IntersectionObserver((entries) => {
                                    entries.forEach(entry => {
                                        if (entry.isIntersecting) {
                                            const img = entry.target;
                                            img.src = img.src; // Trigger load
                                            imageObserver.unobserve(img);
                                        }
                                    });
                                });

                                images.forEach(img => imageObserver.observe(img));
                            }
                        });
                    </script>
                </div>

                <div class="col-lg-4 py-2">
                    <!-- Global Search Form -->
                    <form action="{{ url('/search') }}" method="GET" class="w-100" role="search" id="globalSearchForm">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control search-input"
                                placeholder="Type here to search posts..." aria-label="Search" autocomplete="off">
                            <button class="btn btn-dark search-btn" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>

                    <div class="post-container">
                        <h3 class="text-white">Posts</h3>
                        @if (isset($data['most_visited_links']))
                            @foreach ($data['most_visited_links'] as $row)
                                @if (Route::has('site.post.show'))
                                    <?php
                                    $postTitle = getMultilingualTitle($row->title);
                                    ?>
                                    <div class="post d-flex align-items-center">
                                        <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                            <img src="{{ asset($row->thumbs) }}" alt="{{ $postTitle }}">
                                        </a>
                                        <div class="text-white">
                                            <h6>{{ $postTitle }}</h6>
                                            <p>{{ date('F, Y, D', strtotime($row->created_at)) }}</p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p>No post found</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section style="background-color: #00021D">
        <div class="container py-5">
            <h2 class="text-white">Related Posts</h2>
            <div class="row">
                @if (isset($data['related_post']) && $data['related_post']->count() > 0)
                    @foreach ($data['related_post'] as $row)
                        <?php
                        $relatedPostTitle = getMultilingualTitle($row->title);
                        ?>
                        <div class="col-md-4 blog-card">
                            <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                <div class="blog1">
                                    <div class="blog2">
                                        <img src="{{ asset($row->thumbs) }}" alt="{{ $relatedPostTitle }}">
                                    </div>
                                    <div class="blog-card-body-a">
                                        {{ $relatedPostTitle }}
                                    </div>
                                </div>
                            </a>
                            <p class="date">{{ date('F, Y, D', strtotime($row->created_at)) }}</p>
                        </div>
                    @endforeach
                @else
                    <p>No related post found</p>
                @endif
            </div>
        </div>
    </section>
@endsection

@section('js')
    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Fancybox.bind("[data-fancybox='gallery']", {
                Toolbar: {
                    display: ["close", "fullscreen", "download"]
                },
                Thumbs: false
            });

            // Live search functionality for filtering posts
            $('.search-input').on('keyup', function() {
                let query = $(this).val().toLowerCase();

                $('.post-container .post').each(function() {
                    let postTitle = $(this).find('h6').text().toLowerCase();
                    let postDate = $(this).find('p').text().toLowerCase();

                    if (postTitle.includes(query) || postDate.includes(query)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });

                let visiblePosts = $('.post-container .post:visible').length;
                if (visiblePosts === 0 && query.length > 0) {
                    if (!$('.no-posts-message').length) {
                        $('.post-container').append(
                            '<p class="no-posts-message text-white">No posts found matching your search.</p>'
                        );
                    }
                } else {
                    $('.no-posts-message').remove();
                }
            });

            $('.search-input').on('search', function() {
                $('.post-container .post').show();
                $('.no-posts-message').remove();
            });
        });
    </script>
@endsection
