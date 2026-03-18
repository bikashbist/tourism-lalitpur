@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Edit | SCMS
@endsection
@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endsection
@section('content')
@include('admin.section.flash_message_error')
<div class="row">
    <div class="col-lg-12">
        <!--breadcrumbs start -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.index')}}"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route($_base_route.'.index')}}">{{ $_panel }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <!--breadcrumbs end --> 
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.update', $data['rows']->id )}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Edit {{ $_panel }}</div>
                            <div class="ibox-tools">
                                <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                            </div>
                        </div>
                        <div class="ibox-body">
                            <!-- English Title -->
                            <div class="form-group">
                                <label for="title_en">Service Name (English) *</label>
                                <input class="form-control rounded" type="text" name="title[en]" 
                                       id="title_en" value="{{ old('title.en', $data['titleData']['en'] ?? '') }}" 
                                       placeholder="Service Name in English" required>
                                @error('title.en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Nepali Title -->
                            <div class="form-group">
                                <label for="title_np">Service Name (Nepali)</label>
                                <input class="form-control rounded" type="text" name="title[np]" 
                                       id="title_np" value="{{ old('title.np', $data['titleData']['np'] ?? '') }}" 
                                       placeholder="Service Name in Nepali">
                                @error('title.np')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- English Description with CKEditor -->
                            <div class="form-group">
                                <label for="description_en">Service Description (English) *</label>
                                <textarea name="description[en]" id="my-editor-en" 
                                          cols="30" rows="5" class="form-control rounded">{{ old('description.en', $data['descriptionData']['en'] ?? '') }}</textarea>
                                @error('description.en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Nepali Description with CKEditor -->
                            <div class="form-group">
                                <label for="description_np">Service Description (Nepali)</label>
                                <textarea name="description[np]" id="my-editor-np" 
                                          cols="30" rows="5" class="form-control rounded">{{ old('description.np', $data['descriptionData']['np'] ?? '') }}</textarea>
                                @error('description.np')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Current Thumbnail -->
                            <div class="form-group">
                                <label for="image">Thumbnail</label>
                                <input class="form-control" type="file" name="image" 
                                       id="image" 
                                       accept="image/png, image/gif, image/jpeg, image/webp">
                                <small class="form-text text-muted">Leave empty to keep current image</small>
                                @if($data['rows']->image)
                                <div class="mt-2">
                                    <p>Current Image:</p>
                                    <img src="{{ asset($data['rows']->image) }}" 
                                         class="img img-thumbnail" 
                                         width="150px" 
                                         alt="{{ $data['rows']->current_title }}"
                                         title="{{ $data['rows']->current_title }}">
                                </div>
                                @endif
                                <div id="thumbnail-preview" class="mt-2"></div>
                            </div>
                            
                            <!-- Multiple Images -->
                            <div class="form-group">
                                <label for="images">Add More Images</label>
                                <input class="form-control" type="file" name="images[]" 
                                       multiple id="images" 
                                       accept="image/png, image/gif, image/jpeg, image/webp">
                                <small class="form-text text-muted">You can select multiple images</small>
                                <div id="multiple-images-preview" class="mt-2 row"></div>
                            </div>
                            
                            <!-- Existing Multiple Images -->
                            @if(isset($data['file']) && $data['file']->count() > 0)
                            <div class="form-group">
                                <label>Existing Images</label>
                                <div class="row form-group">
                                    @foreach($data['file'] as $row)
                                    <div class="col-2 mb-3">
                                        <img src="{{ asset($row->file) }}" 
                                             alt="" 
                                             class="img img-fluid img-thumbnail" 
                                             style="height: 100px;width:100px;object-fit: cover;">
                                        <div class="mt-1 text-center">
                                            <button type="button" 
                                                    data-id="{{ $row->id }}" 
                                                    class="btn btn-danger btn-sm delete-file-btn" 
                                                    data-toggle="tooltip" 
                                                    title="Delete Image">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            
                            <div class="form-group">
                                <label>Published</label>
                                <div class="form-group">
                                    <label class="ui-checkbox">
                                        <input type="hidden" name="status" value="0">
                                        <span class="input-span"></span>
                                        <input type="checkbox" name="status" value="1" 
                                               {{ old('status', $data['rows']->status) == 1 ? 'checked' : '' }}>
                                        <span class="input-span"></span>
                                    </label>
                                </div>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Begin Progress Bar Buttons-->
                            <a href="{{ route($_base_route.'.index')}}" class="btn btn-warning btn-sm">
                                <i class="fa fa-undo"></i> Back
                            </a>
                            <button class="btn btn-success btn-sm" type="submit" style="cursor:pointer;">
                                <i class="fa fa-save"></i> Update
                            </button>
                            <!-- End Progress Bar Buttons-->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="//cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize CKEditor for both English and Nepali
    var options = {
        filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
        filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token='
    };
    
    CKEDITOR.replace('my-editor-en', options);
    CKEDITOR.replace('my-editor-np', options);
    
    // Thumbnail image preview
    $('#image').change(function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#thumbnail-preview').html(
                    '<p>New Image Preview:</p>' +
                    '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px;">'
                );
            }
            reader.readAsDataURL(file);
        } else {
            $('#thumbnail-preview').html('');
        }
    });
    
    // Multiple images preview
    $('#images').change(function() {
        var preview = $('#multiple-images-preview');
        preview.html('');
        
        if (this.files) {
            [].forEach.call(this.files, function(file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = $('<div class="col-3 mb-2">' +
                                '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">' +
                                '</div>');
                    preview.append(img);
                }
                reader.readAsDataURL(file);
            });
        }
    });
    
    // Delete file confirmation
    $(document).on('click', '.delete-file-btn', function(e) {
        e.preventDefault();
        var fileId = $(this).data('id');
        var button = $(this);
        
        $.confirm({
            title: 'Confirm Delete!',
            content: 'Are you sure you want to delete this image?',
            type: 'red',
            buttons: {
                confirm: {
                    text: 'Delete',
                    btnClass: 'btn-red',
                    action: function() {
                        $.ajax({
                            url: "{{ route($_base_route.'.destroyFile', '') }}/" + fileId,
                            type: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                button.closest('.col-2').fadeOut(300, function() {
                                    $(this).remove();
                                });
                                $.alert('Image deleted successfully!');
                            },
                            error: function(xhr) {
                                $.alert('Error deleting image!');
                            }
                        });
                    }
                },
                cancel: {
                    text: 'Cancel',
                    btnClass: 'btn-default'
                }
            }
        });
    });
});
</script>
@endsection