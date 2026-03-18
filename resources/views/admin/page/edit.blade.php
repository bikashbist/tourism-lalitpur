@extends('layouts.admin')
@section('title')
Admin Page Edit | SCMS
@endsection
@section('styles')
<link href="{{ asset('assets/cms/vendors/select2/dist/css/select2.min.css')}}" rel="stylesheet" />
<link href="{{ asset('assets/cms/vendors/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css')}}" rel="stylesheet" />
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
        <form action="{{ route($_base_route.'.update', $data['rows']->post_unique_id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <input name="type" type="hidden" value="page">
                <div class="col-md-8">
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Edit Page</div>
                            <div class="ibox-tools">
                                <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                            </div>
                        </div>
                        <div class="ibox-body">
                            @php
                                // Decode the JSON fields if they exist
                                $title = json_decode($data['rows']->title ?? '{}', true);
                                $short_description = json_decode($data['rows']->short_description ?? '{}', true);
                                
                                // Access the language-specific values with fallbacks
                                $englishTitle = old('title.en', $title['en'] ?? '');
                                $nepaliTitle = old('title.np', $title['np'] ?? '');
                                $englishShortDesc = old('short_description.en', $short_description['en'] ?? '');
                                $nepaliShortDesc = old('short_description.np', $short_description['np'] ?? '');
                            @endphp
                            
                            <div class="row">
                                <!-- English Title -->
                                <div class="col-sm-12 col-md-6 form-group">
                                    <label>Title (English) *</label>
                                    <input type="text" name="title[en]" id="title_en" 
                                           placeholder="Enter Title in English" 
                                           class="form form-control" 
                                           value="{{ $englishTitle }}" required>
                                </div>
                                
                                <!-- Nepali Title -->
                                <div class="col-sm-12 col-md-6 form-group">
                                    <label>Title (Nepali)</label>
                                    <input type="text" name="title[np]" id="title_np" 
                                           placeholder="Enter Title in Nepali" 
                                           class="form form-control" 
                                           value="{{ $nepaliTitle }}">
                                </div>
                            </div>
                            
                            <!-- English Short Description -->
                            <div class="form-group">
                                <label>Short Description (English)</label>
                                <textarea name="short_description[en]" cols="30" rows="9" 
                                          id="my-editor-en" 
                                          class="form-control rounded short" 
                                          placeholder="Short description in English">{{ $englishShortDesc }}</textarea>
                            </div>
                            
                            <!-- Nepali Short Description -->
                            <div class="form-group">
                                <label>Short Description (Nepali)</label>
                                <textarea name="short_description[np]" cols="30" rows="9" 
                                          id="my-editor-np" 
                                          class="form-control rounded short" 
                                          placeholder="Short description in Nepali">{{ $nepaliShortDesc }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Thumbnail</div>
                            <div class="ibox-tools">
                                <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                            </div>
                        </div>
                        <div class="ibox-body">
                            @if($data['rows']->thumbs)
                            <div class="form-group">
                                <label>Current Thumbnail</label>
                                <div>
                                    <img src="{{ $data['rows']->thumbs }}" alt="Thumbnail" style="max-width: 100%; height: auto;">
                                </div>
                            </div>
                            @endif
                            <div class="panel-body">
                                <div class="form-group ">
                                    <label for="image" class="">Change Thumbnail Image</label>
                                    <input class=" form-control" type="file" id="image" name="image" value="" accept="image/png, image/gif, image/jpeg, image/webp">
                                </div>
                            </div>
                            
                            @if($data['rows']->thumbs_2)
                            <div class="form-group">
                                <label>Current Thumbnail Logo</label>
                                <div>
                                    <img src="{{ $data['rows']->thumbs_2 }}" alt="Thumbnail Logo" style="max-width: 100%; height: auto;">
                                </div>
                            </div>
                            @endif
                            <div class="form-group ">
                                <label for="image" class="">Change Thumbnail Logo</label>
                                <input class=" form-control" type="file" name="thumbs_2" id="">
                            </div>
                            
                            <div class="panel-body">
                                <div class="form-group ">
                                    <label for="image" class="">Add More Images</label>
                                    <input class="form-control" type="file" name="images[]" multiple id="title" value="" placeholder="Product Url" accept="image/png, image/gif, image/jpeg">
                                </div>
                            </div>
                            
                            <!-- Display existing images -->
                            @if(count($data['file']) > 0)
                            <div class="form-group">
                                <label>Existing Images</label>
                                <div class="row">
                                    @foreach($data['file'] as $file)
                                    <div class="col-md-6 mb-2">
                                        <img src="{{ $file->file }}" alt="Image" style="max-width: 100%; height: auto;">
                                        <a href="{{ route('admin.blog.destroyFile', $file->id) }}" 
                                           class="btn btn-danger btn-sm mt-1" 
                                           onclick="return confirm('Are you sure you want to delete this image?')">
                                            Remove
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Optional</div>
                            <div class="ibox-tools">
                                <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                            </div>
                        </div>
                        <div class="ibox-body">
                            <div class="panel-body">
                                <div class="form-group ">
                                    <label for="image" class="">Brochure File</label>
                                    <input class=" form-control" type="file" name="brochure" id="brochure" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Status</div>
                            <div class="ibox-tools">
                                <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                <a class="fullscreen-link"><i class="fa fa-expand"></i></a>
                            </div>
                        </div>
                        <div class="ibox-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Published</label>
                                        <div class="form-group">
                                            <label class="ui-checkbox">
                                                <input type="hidden" name="status" value=0>
                                                <span class="input-span"></span>
                                                <input type="checkbox" name="status" value=1 
                                                    {{ (old('status', $data['rows']->status) == 1) ? 'checked' : '' }}>
                                                <span class="input-span"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Featured</label>
                                        <div class="form-group">
                                            <label class="ui-checkbox">
                                                <input type="hidden" name="featured" value=0>
                                                <span class="input-span"></span>
                                                <input type="checkbox" name="featured" value=1 
                                                    {{ (old('featured', $data['rows']->featured) == 1) ? 'checked' : '' }}>
                                                <span class="input-span"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <!-- Begin Progress Bar Buttons-->
                        <button class="btn btn-success btn-sm" type="submit" style="cursor:pointer;"> 
                            <i class="fa fa-paper-plane"></i> Update 
                        </button>
                        <a href="{{ route($_base_route.'.index')}}" class="btn btn-warning btn-sm ">
                            <i class="fa fa-undo"></i> Back
                        </a>
                        <!-- End Progress Bar Buttons-->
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
<script src="{{ asset('assets/cms/vendors/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js')}}"></script>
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
        
        // Initialize select2 if needed
        $('.select_category').select2({
            placeholder: "Select Category",
            allowClear: true
        });
    });
</script>
@endsection