@extends('layouts.admin')
@section('styles')
<link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<style>
    .photo-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }
    .photo-card {
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
        transition: transform 0.3s;
    }
    .photo-card:hover {
        transform: translateY(-5px);
    }
    .photo-image {
        width: 100%;
        height: 150px;
        object-fit: cover;
        background-color: #f0f0f0;
    }
    .photo-actions {
        padding: 10px;
        background: #f8f9fa;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .loading-spinner {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 150px;
    }
    .blur-load {
        background-size: cover;
        background-position: center;
    }
</style>
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Photos in Album</h1>
        <div>
            <a href="{{ route($_base_route.'.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fa fa-arrow-left"></i> Back to Albums
            </a>
        </div>
    </div>
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Photos List</h6>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            
            <div class="photo-gallery" id="photoGallery">
                @forelse($data['rows'] as $key => $row)
                <div class="photo-card">
                    <!-- Option 1: Native Lazy Loading -->
                    <img src="{{ asset($row->image) }}" 
                         alt="Photo {{ $key+1 }}" 
                         class="photo-image" 
                         loading="lazy" 
                         data-src="{{ asset($row->image) }}">
                    
                    <!-- Option 2: Placeholder with blur effect -->
                    <!--
                    <div class="photo-image blur-load" 
                         style="background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjE1MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjBmMGYwIi8+PC9zdmc+')" 
                         data-src="{{ asset($row->image) }}">
                    </div>
                    -->
                    
                    <div class="photo-actions">
                        <div>
                            @if($row->caption)
                            <p class="mb-0 small">{{ Str::limit($row->caption, 20) }}</p>
                            @endif
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('admin.photos.edit', $row->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $row->id }}" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fa fa-image fa-4x text-muted mb-3"></i>
                    <h5>No photos found in this album</h5>
                    <p>Click "Add New Photo" to upload photos</p>
                </div>
                @endforelse
            </div>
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
                Are you sure you want to delete this photo?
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

    // Option 1: Progressive image loading
    const images = document.querySelectorAll('.photo-image');
    
    images.forEach(img => {
        // Preload small placeholder first
        const smallSrc = img.getAttribute('data-src');
        if (!smallSrc) return;
        
        // Create a new image to preload
        const tempImg = new Image();
        tempImg.src = smallSrc;
        
        tempImg.onload = () => {
            // When loaded, set the actual src
            img.src = smallSrc;
            img.style.opacity = 0;
            
            // Fade in effect
            setTimeout(() => {
                img.style.transition = 'opacity 0.3s ease-in';
                img.style.opacity = 1;
            }, 100);
        };
        
        tempImg.onerror = () => {
            console.error('Failed to load image:', smallSrc);
        };
    });

    // Option 2: Intersection Observer for lazy loading
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const src = img.getAttribute('data-src');
                    
                    if (src) {
                        img.src = src;
                        img.classList.add('loaded');
                    }
                    
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px',
            threshold: 0.1
        });

        // Observe all images with data-src attribute
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
});
</script>
@endsection