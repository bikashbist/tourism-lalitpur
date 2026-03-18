@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Add | SCMS
@endsection
@section('styles')
<link href="{{ asset('assets/cms/vendors/select2/dist/css/select2.min.css')}}" rel="stylesheet" />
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
                            <div class="row">
                                <!-- English Name -->
                                <div class="form-group col-md-6">
                                    <label for="name_en">Name (English) *</label>
                                    <input class="form-control" type="text" name="name[en]" 
                                           id="name_en" value="{{ old('name.en') }}" 
                                           placeholder="Name in English" required>
                                    @error('name.en')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Nepali Name -->
                                <div class="form-group col-md-6">
                                    <label for="name_np">Name (Nepali)</label>
                                    <input class="form-control" type="text" name="name[np]" 
                                           id="name_np" value="{{ old('name.np') }}" 
                                           placeholder="Name in Nepali">
                                    @error('name.np')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- English Position -->
                                <div class="form-group col-md-6">
                                    <label for="position_en">Position (English)</label>
                                    <input class="form-control" type="text" name="position[en]" 
                                           id="position_en" value="{{ old('position.en') }}" 
                                           placeholder="Position in English">
                                    @error('position.en')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Nepali Position -->
                                <div class="form-group col-md-6">
                                    <label for="position_np">Position (Nepali)</label>
                                    <input class="form-control" type="text" name="position[np]" 
                                           id="position_np" value="{{ old('position.np') }}" 
                                           placeholder="Position in Nepali">
                                    @error('position.np')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- English Description -->
                                <div class="form-group col-md-12">
                                    <label for="description_en">Description (English)</label>
                                    <textarea name="description[en]" id="my-editor-en" 
                                              cols="30" rows="5" class="form-control rounded" 
                                              placeholder="Description in English">{{ old('description.en') }}</textarea>
                                    @error('description.en')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Nepali Description -->
                                <div class="form-group col-md-12">
                                    <label for="description_np">Description (Nepali)</label>
                                    <textarea name="description[np]" id="my-editor-np" 
                                              cols="30" rows="5" class="form-control rounded" 
                                              placeholder="Description in Nepali">{{ old('description.np') }}</textarea>
                                    @error('description.np')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <div class="form-group col-md-12">
                                    <label for="image">Image *</label>
                                    <input class="form-control" type="file" name="image" 
                                           id="image" value="" 
                                           accept="image/png, image/gif, image/jpeg, image/webp">
                                    <small class="form-text text-muted">Max file size: 50MB. Formats: JPG, PNG, GIF, WEBP</small>
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <div id="image-preview" class="mt-2"></div>
                                </div>
                                
                             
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
<script src="{{ asset('assets/cms/vendors/select2/dist/js/select2.full.min.js')}}" type="text/javascript"></script>
<script src="//cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
<script>
$(document).ready(function() {
    // Initialize CKEditor
    var options = {
        filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
        filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
        filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
        filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token='
    };
    
    CKEDITOR.replace('my-editor-en', options);
    CKEDITOR.replace('my-editor-np', options);
    
    // Image preview
    $('#image').change(function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#image-preview').html('<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px;">');
            }
            reader.readAsDataURL(file);
        } else {
            $('#image-preview').html('');
        }
    });
});
</script>
@endsection