@extends('layouts.admin')
@section('styles')
<link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<style>
    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .photo-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        background: #fff;
    }
    .photo-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .media-preview {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .youtube-thumbnail {
        position: relative;
        overflow: hidden;
        background: #000;
    }
    .youtube-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.8;
        transition: opacity 0.3s;
    }
    .youtube-thumbnail:hover img {
        opacity: 0.6;
    }
    .youtube-play-btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 2;
    }
    .youtube-play-btn i {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        padding: 15px;
        font-size: 24px;
        color: #ff0000;
        transition: all 0.3s;
    }
    .youtube-thumbnail:hover .youtube-play-btn i {
        background: #ff0000;
        color: white;
        transform: scale(1.1);
    }
    .media-icon {
        font-size: 48px;
        color: #6c757d;
        opacity: 0.7;
    }
    .photo-actions {
        padding: 12px 15px;
        background: #f8f9fa;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .media-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .media-type {
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .type-image {
        background: #28a745;
        color: white;
    }
    .type-youtube {
        background: #ff0000;
        color: white;
    }
    .media-caption {
        font-size: 13px;
        color: #666;
        margin-top: 3px;
    }
    .no-media {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px 20px;
    }
    .no-media i {
        font-size: 64px;
        color: #dee2e6;
        margin-bottom: 15px;
    }
    .add-buttons {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-add {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .loading-spinner {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 150px;
    }
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .empty-state {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 40px 20px;
        text-align: center;
        margin: 20px 0;
    }
    .filter-buttons {
        margin-bottom: 20px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .filter-btn {
        padding: 6px 15px;
        border: 1px solid #dee2e6;
        background: white;
        border-radius: 20px;
        color: #495057;
        transition: all 0.3s;
    }
    .filter-btn:hover {
        background: #f8f9fa;
        border-color: #adb5bd;
    }
    .filter-btn.active {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gallery Content</h1>
        <div>
            <a href="{{ route('admin.photos.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fa fa-arrow-left"></i> Back to Albums
            </a>
        </div>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Album Content</h6>
            <div class="add-buttons">
                {{-- <a href="{{ route('admin.photos.create', $album_id) }}" class="btn btn-primary btn-add">
                    <i class="fa fa-image"></i> Add Photos
                </a> --}}
               
               
            </div>
        </div>
        <div class="card-body">
            <!-- Optional Filter Buttons -->
            <div class="filter-buttons">
                <button class="filter-btn active" data-type="all">All</button>
                <button class="filter-btn" data-type="image">Images</button>
                <button class="filter-btn" data-type="youtube">Videos</button>
            </div>
            
            @if(count($data['rows']) > 0)
            <div class="photo-gallery" id="photoGallery">
                @foreach($data['rows'] as $key => $row)
                <div class="photo-card" data-type="{{ $row->type ?? 'image' }}">
                    @if($row->type === 'youtube' && $row->youtube_url)
                        <!-- YouTube Video Display -->
                        <div class="media-preview youtube-thumbnail">
                            <img src="https://img.youtube.com/vi/{{ $row->youtube_url }}/hqdefault.jpg" 
                                 alt="YouTube Thumbnail"
                                 loading="lazy"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZmYwMDAwIi8+PHBhdGggZD0iTTgwIDY1TDU1IDg1VjQ1eiIgZmlsbD0iI2ZmZiIvPjwvc3ZnPg=='">
                            <div class="youtube-play-btn">
                                <i class="fab fa-youtube"></i>
                            </div>
                        </div>
                        <div class="photo-actions">
                            <div>
                                <div class="media-info">
                                    <span class="media-type type-youtube">YouTube</span>
                                    <small class="text-muted">{{ $key+1 }}</small>
                                </div>
                                @if($row->youtube_url)
                                <div class="media-caption">
                                    <small>ID: {{ Str::limit($row->youtube_url, 15) }}</small>
                                </div>
                                @endif
                            </div>
                            <div class="btn-group">
                                <a href="https://youtube.com/watch?v={{ $row->youtube_url }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-secondary" 
                                   title="View on YouTube">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="{{ route('admin.photos.edit', $row->id) }}" 
                                   class="btn btn-sm btn-primary" 
                                   title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-danger delete-btn" 
                                        data-id="{{ $row->id }}" 
                                        title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @else
                        <!-- Image Display -->
                        <div class="media-preview">
                            @if($row->image)
                            <img src="{{ asset($row->image) }}" 
                                 alt="Photo {{ $key+1 }}" 
                                 loading="lazy"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PC9zdmc+'"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                            <div class="d-flex flex-column align-items-center justify-content-center h-100">
                                <i class="fa fa-image media-icon"></i>
                                <small class="text-muted mt-2">No Image</small>
                            </div>
                            @endif
                        </div>
                        <div class="photo-actions">
                            <div>
                                <div class="media-info">
                                    <span class="media-type type-image">Image</span>
                                    <small class="text-muted">{{ $key+1 }}</small>
                                </div>
                                @if($row->caption)
                                <div class="media-caption">
                                    {{ Str::limit($row->caption, 25) }}
                                </div>
                                @endif
                            </div>
                            <div class="btn-group">
                                <a href="{{ route('admin.photos.edit', $row->id) }}" 
                                   class="btn btn-sm btn-primary" 
                                   title="Edit">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-danger delete-btn" 
                                        data-id="{{ $row->id }}" 
                                        title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa fa-photo-video fa-4x text-muted mb-4"></i>
                </div>
                <h4 class="text-muted mb-3">No content in this album yet</h4>
                <p class="text-muted mb-4">Start by adding photos or YouTube videos to your gallery</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('admin.photos.create', $album_id) }}" class="btn btn-primary">
                        <i class="fa fa-image"></i> Upload Photos
                    </a>
                    <a href="{{ route('admin.photos.create.youtube', $album_id) }}" class="btn btn-danger">
                        <i class="fab fa-youtube"></i> Add YouTube Videos
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this item? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal for YouTube -->
<div class="modal fade" id="youtubePreviewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">YouTube Video Preview</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="ratio ratio-16x9">
                    <iframe id="youtubePlayer" 
                            src="" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/cms/vendors/DataTables/datatables.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js"></script>

<script>
$(document).ready(function() {
    // Handle delete button click
    $('.delete-btn').on('click', function() {
        const photoId = $(this).data('id');
        const deleteUrl = "{{ route('admin.photos.destroy', ':id') }}".replace(':id', photoId);
        
        $('#deleteForm').attr('action', deleteUrl);
        $('#deleteModal').modal('show');
    });

    // YouTube preview on thumbnail click
    $('.youtube-thumbnail').on('click', function() {
        const youtubeId = $(this).closest('.photo-card').find('.media-caption small').text().replace('ID: ', '');
        if (youtubeId) {
            const embedUrl = `https://www.youtube.com/embed/${youtubeId}?autoplay=1`;
            $('#youtubePlayer').attr('src', embedUrl);
            $('#youtubePreviewModal').modal('show');
        }
    });

    // Clear YouTube player when modal is closed
    $('#youtubePreviewModal').on('hidden.bs.modal', function () {
        $('#youtubePlayer').attr('src', '');
    });

    // Filter by media type
    $('.filter-btn').on('click', function() {
        const type = $(this).data('type');
        
        // Update active button
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        // Show/hide cards
        if (type === 'all') {
            $('.photo-card').show();
        } else {
            $('.photo-card').hide();
            $(`.photo-card[data-type="${type}"]`).show();
        }
    });

    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const src = img.getAttribute('src');
                    
                    if (src && !img.classList.contains('loaded')) {
                        img.classList.add('loaded');
                        img.style.opacity = '1';
                        observer.unobserve(img);
                    }
                }
            });
        }, {
            rootMargin: '100px 0px',
            threshold: 0.01
        });

        // Observe all images
        document.querySelectorAll('.media-preview img').forEach(img => {
            img.style.opacity = '0';
            img.style.transition = 'opacity 0.3s ease-in';
            imageObserver.observe(img);
        });
    }

    // Initialize tooltips
    $('[title]').tooltip({
        trigger: 'hover',
        placement: 'top'
    });
});

// Error handling for broken images
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            if (this.closest('.youtube-thumbnail')) {
                // YouTube placeholder (red background with white play icon)
                this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZmYwMDAwIi8+PHBhdGggZD0iTTgwIDY1TDU1IDg1VjQ1eiIgZmlsbD0iI2ZmZiIvPjwvc3ZnPg==';
            } else {
                // Image placeholder (gray background)
                this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PC9zdmc+';
            }
        });
    });
});
</script>
@endsection