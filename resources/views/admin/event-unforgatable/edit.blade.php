@extends('layouts.admin')
@section('title')
Admin Why Choose Edit | SCMS
@endsection
@section('styles')
<link href="{{ asset('assets/cms/vendors/select2/dist/css/select2.min.css')}}" rel="stylesheet" />
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.index')}}"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route($_base_route.'.index')}}">{{ $_panel }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit event-unforgatable</li>
            </ol>
        </nav>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route($_base_route.'.update', $EventUnforgatable->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-12">
                    <div class="ibox">
                        <div class="ibox-body">
                            <div class="row">
                                <div class="col-sm-12 form-group">
                                    <label>Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $EventUnforgatable->title }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Icon</label>
                                <input type="file" name="image" class="form-control">
                                @if($EventUnforgatable->image)
                                <div class="mt-2">
                                    <img src="{{ asset($EventUnforgatable->image) }}" width="150">
                                </div>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Short Description</label>
                                <textarea name="short_description" id="my-editor-1" class="form-control" rows="5">{{ $EventUnforgatable->short_description }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Update</button>
                            <a href="{{ route($_base_route.'.index') }}" class="btn btn-secondary">Cancel</a>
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
        CKEDITOR.replace('my-editor-1', options);
    });
</script>
@endsection