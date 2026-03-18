@extends('layouts.admin')
@section('title')
Admin {{ $_panel }} Edit | SCMS
@endsection
@section('styles')
<!-- PLUGINS STYLES-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" integrity="sha512-xmGTNt20S0t62wHLmQec2DauG9T+owP9e6VU8GigI0anN7OXLip9i7IwEhelasml2osdxX71XcYm6BQunTQeQg==" crossorigin="anonymous" />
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
            <div class="row">
                @csrf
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
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title_en">Banner Name (English) *</label>
                                        <input class="form-control rounded" type="text" name="title[en]" id="title_en" value="{{ $data['rows']->title['en'] ?? old('title.en') }}" placeholder="Banner Name in English" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title_np">Banner Name (Nepali)</label>
                                        <input class="form-control rounded" type="text" name="title[np]" id="title_np" value="{{ $data['rows']->title['np'] ?? old('title.np') }}" placeholder="Banner Name in Nepali">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title_second_en">Banner Second Name (English)</label>
                                        <input class="form-control rounded" type="text" name="title_second[en]" id="title_second_en" value="{{ $data['rows']->title_second['en'] ?? old('title_second.en') }}" placeholder="Banner Second Name in English">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title_second_np">Banner Second Name (Nepali)</label>
                                        <input class="form-control rounded" type="text" name="title_second[np]" id="title_second_np" value="{{ $data['rows']->title_second['np'] ?? old('title_second.np') }}" placeholder="Banner Second Name in Nepali">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="description_en">Banner Description (English)</label>
                                        <textarea name="description[en]" cols="2" rows="2" id="my-editor-en" class="form-control rounded" placeholder="Description in English">{{ $data['rows']->description['en'] ?? old('description.en') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="description_np">Banner Description (Nepali)</label>
                                        <textarea name="description[np]" cols="2" rows="2" id="my-editor-np" class="form-control rounded" placeholder="Description in Nepali">{{ $data['rows']->description['np'] ?? old('description.np') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="url">Banner Url</label>
                                <input class="form-control rounded" type="url" name="url" id="url" value="{{ $data['rows']->url ?? old('url') }}" placeholder="Banner url">
                            </div>
                            
                            <div class="form-group">
                                <label for="title">Image</label>
                                <input class="form-control" type="file" name="image" id="title" value="" placeholder="Product Url" accept="image/png, image/gif, image/jpeg">
                            </div>
                            
                            <div class="form-group">
                                <img src="{{ $data['rows']->image }}" class="img img-thumbnail img-responsive" width="200px" alt="">
                            </div>
                            
                            <div class="form-group">
                                <label>Published</label>
                                <div class="form-group">
                                    <label class="ui-checkbox">
                                        <input type="hidden" name="status" value=0><span class="input-span"></span>
                                        <input type="checkbox" name="status" value=1 @if($data['rows']->status){{ "checked" }} @endif ><span class="input-span"></span>
                                    </label>
                                </div>
                            </div>
                            <!-- Begin Progress Bar Buttons-->
                            <a href="{{ route($_base_route.'.index')}}" class="btn btn-warning btn-sm"><i class="fa fa-undo"></i> Back</a>
                            <button class="btn btn-success btn-sm" type="submit" style="cursor:pointer;"> <i class="fa fa-paper-plane"></i> Submit </button>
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
<script src="{{ asset('assets/cms/js/scripts/form-plugins.js')}}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.js" integrity="sha512-VvWznBcyBJK71YKEKDMpZ0pCVxjNuKwApp4zLF3ul+CiflQi6aIJR+aZCP/qWsoFBA28avL5T5HA+RE+zrGQYg==" crossorigin="anonymous"></script>
<script src="//cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
<script>
    $(document).ready(function() {
        CKEDITOR.replace('my-editor-en');
        CKEDITOR.replace('my-editor-np');
    });
</script>
@endsection