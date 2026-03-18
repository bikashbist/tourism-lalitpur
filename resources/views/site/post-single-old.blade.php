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
<section class="news-blog d-flex align-items-center"
    style="background: linear-gradient(to bottom, rgba(0, 0, 0, 0.8),rgba(0, 0, 0, 0.8)),url('{{ asset($data['single']->thumbs) }}') no-repeat center center;background-size: cover;position: relative;height: 300px;">
    <div class="container">
        <div class="text-center text-white">
            <h2>
                @if (isset($data['single']->title))
                    {{ $data['single']->title }}
                @endif
            </h2>
            {{-- <p class="text-center text-white" style="font:bold;color:#fff;">
                {!! mb_strimwidth($data['single']->short_description, 0, 300) !!}
            </p> --}}
        </div>
    </div>
</section>

<section style="background-color: #00021D;">
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-8">
                <div>
                    @if (isset($data['single']->thumbs))
                        <img class="w-100" src="{{ $data['single']->thumbs }}">
                    @else
                        <p>Image Not Found !</p>
                    @endif
                </div>

                <div class="py-4 text-container-main text-white">
                    <p>{!! $data['single']->short_description !!}</p>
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
                                <a href="{{ $row->image }}" data-fancybox="gallery" data-caption="{{ $row->title }}">
                                    <div class="namaste-image-details">
                                        <img src="{{ $row->image }}" alt="{{ $row->title ?? 'Gallery Image' }}">
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @else
                        <p>No photo found</p>
                    @endif
                </div>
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
                                <div class="post d-flex align-items-center">
                                    <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                                        <img src="{{ asset($row->thumbs) }}" alt="{{ $row->title }}">
                                    </a>
                                    <div class="text-white">
                                        <h6>{{ $row->title }}</h6>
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
                    <div class="col-md-4 blog-card">
                        <a href="{{ route('site.post.show', ['id' => $row->post_unique_id]) }}">
                            <div class="blog1">
                                <div class="blog2">
                                    <img src="{{ asset($row->thumbs) }}" alt="Blog 1">
                                </div>
                                <div class="blog-card-body-a">
                                    {{ $row->title }}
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
    document.addEventListener("DOMContentLoaded", function () {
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
