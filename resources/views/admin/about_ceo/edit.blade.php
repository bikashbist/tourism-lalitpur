@extends('layouts.admin')
@section('title')
Admin About CEO Edit | SCMS
@endsection
@section('styles')
<link href="{{ asset('assets/cms/vendors/select2/dist/css/select2.min.css')}}" rel="stylesheet" />
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.about-ceo.index')}}"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit About CEO</li>
            </ol>
        </nav>
    </div>
</div>

@include('admin.section.flash_message_error')

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin.about-ceo.update', $aboutCeo->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-12">
                    <div class="ibox">
                        <div class="ibox-body">
                            <!-- Title Fields - English and Nepali -->
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Title (English) *</label>
                                    <input type="text" name="title[en]" class="form-control @error('title.en') is-invalid @enderror" 
                                           value="{{ old('title.en', $aboutCeo->title['en'] ?? '') }}" required>
                                    @error('title.en')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Title (Nepali)</label>
                                    <input type="text" name="title[np]" class="form-control @error('title.np') is-invalid @enderror" 
                                           value="{{ old('title.np', $aboutCeo->title['np'] ?? '') }}">
                                    @error('title.np')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Image Field -->
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" 
                                       accept="image/jpeg,image/png,image/gif">
                                @error('image')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                                <small class="text-muted">Leave empty to keep current image. Max: 2MB</small>
                                @if($aboutCeo->image)
                                <div class="mt-2">
                                    <img src="{{ asset($aboutCeo->image) }}" width="150">
                                </div>
                                @endif
                            </div>

                            <!-- Short Description Fields - English and Nepali -->
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Short Description (English) *</label>
                                    <textarea name="short_description[en]" id="short_description_en" 
                                              class="form-control @error('short_description.en') is-invalid @enderror" 
                                              rows="5">{{ old('short_description.en', $aboutCeo->short_description['en'] ?? '') }}</textarea>
                                    @error('short_description.en')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Short Description (Nepali)</label>
                                    <textarea name="short_description[np]" id="short_description_np" 
                                              class="form-control @error('short_description.np') is-invalid @enderror" 
                                              rows="5">{{ old('short_description.np', $aboutCeo->short_description['np'] ?? '') }}</textarea>
                                    @error('short_description.np')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status Field -->
                            <div class="form-group">
                                <label>Status</label>
                                <div>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="status" value="1" {{ $aboutCeo->status ? 'checked' : '' }}> Active
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <button type="submit" class="btn btn-success">Update</button>
                            <a href="{{ route('admin.about-ceo.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/cms/vendors/select2/dist/js/select2.full.min.js')}}"></script>
<script src="//cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
<script>
    $(document).ready(function() {
        var options = {
            filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
            filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token='
        };
        
        CKEDITOR.replace('short_description_en', options);
        CKEDITOR.replace('short_description_np', options);
    });
</script>
@endsection