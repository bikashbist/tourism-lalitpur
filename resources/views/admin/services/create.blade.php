@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Add | SCMS
@endsection
@section('styles')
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
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>
        <!--breadcrumbs end -->
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Add {{ $_panel }}</div>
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
                                       id="title_en" value="{{ old('title.en') }}" 
                                       placeholder="Service Name in English" required>
                                @error('title.en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Nepali Title -->
                            <div class="form-group">
                                <label for="title_np">Service Name (Nepali)</label>
                                <input class="form-control rounded" type="text" name="title[np]" 
                                       id="title_np" value="{{ old('title.np') }}" 
                                       placeholder="Service Name in Nepali">
                                @error('title.np')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- English Description with CKEditor -->
                            <div class="form-group">
                                <label for="description_en">Service Description (English) *</label>
                                <textarea name="description[en]" id="my-editor-en" 
                                          cols="30" rows="5" class="form-control rounded" 
                                          placeholder="Service Description in English">{{ old('description.en') }}</textarea>
                                @error('description.en')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <!-- Nepali Description with CKEditor -->
                            <div class="form-group">
                                <label for="description_np">Service Description (Nepali)</label>
                                <textarea name="description[np]" id="my-editor-np" 
                                          cols="30" rows="5" class="form-control rounded" 
                                          placeholder="Service Description in Nepali">{{ old('description.np') }}</textarea>
                                @error('description.np')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            
                            <div class="form-group">
                                <label for="image">Thumbnail *</label>
                                <input class="form-control" type="file" name="image" 
                                       id="image" value="" 
                                       accept="image/png, image/gif, image/jpeg, image/webp">
                                <small class="form-text text-muted">Max file size: 50MB. Formats: JPG, PNG, GIF, WEBP</small>
                                @error('image')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <div id="thumbnail-preview" class="mt-2"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="images">Multiple Images</label>
                                <input class="form-control" type="file" name="images[]" 
                                       multiple id="images" 
                                       accept="image/png, image/gif, image/jpeg, image/webp">
                                <small class="form-text text-muted">You can select multiple images</small>
                                <div id="multiple-images-preview" class="mt-2 row"></div>
                            </div>
                            
                            <div class="form-group">
                                <label>Published</label>
                                <div class="form-group">
                                    <label class="ui-checkbox">
                                        <input type="hidden" name="status" value="0">
                                        <span class="input-span"></span>
                                        <input type="checkbox" name="status" value="1" checked>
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
                                <i class="fa fa-paper-plane"></i> Submit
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
});
</script>
@endsection