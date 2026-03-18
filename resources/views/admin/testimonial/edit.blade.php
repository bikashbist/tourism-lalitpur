@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Edit | SCMS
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
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <!--breadcrumbs end -->
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.update', $data['rows']->id)}}" method="POST" enctype="multipart/form-data">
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
                            <div class="row">
                                <!-- English Name -->
                                <div class="form-group col-md-6">
                                    <label for="name_en">Name (English) *</label>
                                    <input class="form-control" type="text" name="name[en]" 
                                           id="name_en" value="{{ old('name.en', $data['nameData']['en'] ?? '') }}" 
                                           placeholder="Name in English" required>
                                    @error('name.en')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Nepali Name -->
                                <div class="form-group col-md-6">
                                    <label for="name_np">Name (Nepali)</label>
                                    <input class="form-control" type="text" name="name[np]" 
                                           id="name_np" value="{{ old('name.np', $data['nameData']['np'] ?? '') }}" 
                                           placeholder="Name in Nepali">
                                    @error('name.np')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- English Position -->
                                <div class="form-group col-md-6">
                                    <label for="position_en">Position (English)</label>
                                    <input class="form-control" type="text" name="position[en]" 
                                           id="position_en" value="{{ old('position.en', $data['positionData']['en'] ?? '') }}" 
                                           placeholder="Position in English">
                                    @error('position.en')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Nepali Position -->
                                <div class="form-group col-md-6">
                                    <label for="position_np">Position (Nepali)</label>
                                    <input class="form-control" type="text" name="position[np]" 
                                           id="position_np" value="{{ old('position.np', $data['positionData']['np'] ?? '') }}" 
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
                                              placeholder="Description in English">{{ old('description.en', $data['descriptionData']['en'] ?? '') }}</textarea>
                                    @error('description.en')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Nepali Description -->
                                <div class="form-group col-md-12">
                                    <label for="description_np">Description (Nepali)</label>
                                    <textarea name="description[np]" id="my-editor-np" 
                                              cols="30" rows="5" class="form-control rounded" 
                                              placeholder="Description in Nepali">{{ old('description.np', $data['descriptionData']['np'] ?? '') }}</textarea>
                                    @error('description.np')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <!-- Current Image Preview -->
                                <div class="form-group col-md-12">
                                    <label>Current Image</label>
                                    <div>
                                        @if($data['rows']->image)
                                            <img src="{{ asset($data['rows']->image) }}" 
                                                 alt="{{ $data['rows']->alt_text }}" 
                                                 style="max-width: 200px; max-height: 200px; border: 1px solid #ddd; padding: 5px;">
                                            <div class="mt-2">
                                                <span class="text-muted">Current image</span>
                                            </div>
                                        @else
                                            <span class="text-muted">No image uploaded</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- New Image Upload -->
                                <div class="form-group col-md-12">
                                    <label for="image">Change Image (Leave empty to keep current)</label>
                                    <input class="form-control" type="file" name="image" 
                                           id="image" 
                                           accept="image/png, image/gif, image/jpeg, image/webp">
                                    <small class="form-text text-muted">Accepted formats: PNG, JPG, GIF, WEBP. Max size: 50MB</small>
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                    <div id="image-preview" class="mt-2"></div>
                                </div>
                                
                                <!-- Status -->
                                <div class="form-group col-md-12">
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
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-group">
                                <a href="{{ route($_base_route.'.index')}}" class="btn btn-warning btn-sm">
                                    <i class="fa fa-undo"></i> Back
                                </a>
                                <button class="btn btn-success btn-sm" type="submit" style="cursor:pointer;">
                                    <i class="fa fa-save"></i> Update
                                </button>
                                <button type="reset" class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i> Reset
                                </button>
                            </div>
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