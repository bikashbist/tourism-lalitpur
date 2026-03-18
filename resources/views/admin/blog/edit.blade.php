@extends('layouts.admin')
@section('title')
Admin Post Edit | SCMS
@endsection
@section('styles')
<!-- PLUGINS STYLES-->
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
                <li class="breadcrumb-item"><a href="{{ route('admin.index')}}"><i class="fa fa-home"></i> Home </a></li>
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
                <input name="type" type="hidden" value="post">
                <div class="col-md-8">
                    <div class="ibox">
                        <div class="ibox-head">
                            <div class="ibox-title">Select Category</div>
                            <div class="ibox-tools">
                                <a class="ibox-collapse"><i class="fa fa-minus"></i></a>
                                <a class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></a>
                            </div>
                        </div>
                        <div class="ibox-body">
                            <div class="row">
                                <div class="col-sm-12 col-md-12 form-group">
                                    <label>Post Category</label>
                                    <select name="category_id" class="form-control category_id select_category" id="category_id">
                                        <option value="">Select Category</option>
                                        @foreach($data['category'] as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ (old('category_id', $data['rows']->category_id) == $category->id) ? 'selected' : '' }}>
                                            {{ $category->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- English Title -->
                                <div class="col-sm-12 col-md-6 form-group">
                                    <label>Title (English) *</label>
                                    <input type="text" name="title[en]" id="title_en" 
                                           placeholder="Enter Title in English" 
                                           class="form form-control" 
                                           value="{{ old('title.en', $data['rows']->title['en'] ?? $data['rows']->title) }}" required>
                                </div>
                                
                                <!-- Nepali Title -->
                                <div class="col-sm-12 col-md-6 form-group">
                                    <label>Title (Nepali)</label>
                                    <input type="text" name="title[np]" id="title_np" 
                                           placeholder="Enter Title in Nepali" 
                                           class="form form-control" 
                                           value="{{ old('title.np', $data['rows']->title['np'] ?? '') }}">
                                </div>
                            </div>
                            
                            <!-- English Short Description -->
                            <div class="form-group">
                                <label>Short Description (English)</label>
                                <textarea name="short_description[en]" cols="30" rows="9" 
                                          id="my-editor-en" 
                                          class="form-control rounded short" 
                                          placeholder="Short description in English">{{ old('short_description.en', $data['rows']->short_description['en'] ?? $data['rows']->short_description) }}</textarea>
                            </div>
                            
                            <!-- Nepali Short Description -->
                            <div class="form-group">
                                <label>Short Description (Nepali)</label>
                                <textarea name="short_description[np]" cols="30" rows="9" 
                                          id="my-editor-np" 
                                          class="form-control rounded short" 
                                          placeholder="Short description in Nepali">{{ old('short_description.np', $data['rows']->short_description['np'] ?? '') }}</textarea>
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
                            <div class="panel-body">
                                <div class="form-group ">
                                    <label for="image" class="">Thumbnail Image</label>
                                    <input class=" form-control" type="file" id="image" name="image" value="" accept="">
                                </div>
                                @if($data['rows']->thumbs)
                                <div class="form-group">
                                    <img src="{{ asset($data['rows']->thumbs) }}" 
                                         class="img-thumbnail" 
                                         width="150" 
                                         alt="Current thumbnail">
                                </div>
                                @endif
                            </div>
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
                                    <label for="image" class="">Publish Date</label>
                                    <div class="input-group date">
                                        <span class="input-group-addon bg-white"><i class="fa fa-calendar"></i></span>
                                        <input class="form-control" type="text" 
                                               value="{{ old('publish_date', $data['rows']->publish_date) }}" 
                                               id="publish_date" name="publish_date">
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <label for="image" class="">Link</label>
                                    <input class=" form-control" type="url" name="url" 
                                           id="url" value="{{ old('url', $data['rows']->url) }}">
                                </div>
                                <div class="form-group ">
                                    <label for="image" class="">Thumbnail Logo</label>
                                    <input class=" form-control" type="file" name="thumbs_2" id="">
                                    @if($data['rows']->thumbs_2)
                                    <div class="mt-2">
                                        <img src="{{ asset($data['rows']->thumbs_2) }}" 
                                             class="img-thumbnail" 
                                             width="100" 
                                             alt="Current logo">
                                    </div>
                                    @endif
                                </div>
                                
                                <!-- Multiple Images -->
                                <div class="form-group ">
                                    <label for="images" class="">Additional Images</label>
                                    <input class=" form-control" type="file" name="images[]" 
                                           id="images" multiple accept="image/*">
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
                                                       {{ old('status', $data['rows']->status) ? 'checked' : '' }}>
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
                                                       {{ old('featured', $data['rows']->featured) ? 'checked' : '' }}>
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
        
        // Bootstrap datepicker
        $("#publish_date").datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true,
            format: "yyyy-mm-dd",
            todayHighlight: true,
            endDate: '+0d',
        });
        
        // Initialize select2
        $('.select_category').select2({
            placeholder: "Select Category",
            allowClear: true
        });
    });
</script>
@endsection