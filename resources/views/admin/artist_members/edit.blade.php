@extends('layouts.admin')

@section('title')
    Admin Edit Artist Member | SCMS
@endsection

@section('styles')
    <link href="{{ asset('assets/cms/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/cms/vendors/bootstrap-toggle/css/bootstrap-toggle.min.css') }}" rel="stylesheet" />
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i class="fa fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route($_base_route . '.index') }}">{{ $_panel }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit {{ $_panel }} Member</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route($_base_route . '.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-12">
                        <div class="ibox">
                            <div class="ibox-body">
                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <label>Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" required>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label>Designation</label>
                                        <input type="text" name="designation" class="form-control" placeholder="E.g. CEO, Developer" value="{{ old('designation', $item->designation) }}">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="blog_id">Select Project</label>
                                    <select name="blog_id" id="blog_id" class="form-control select2">
                                        <option value="">-- Choose Project --</option>
                                        @foreach (\App\Models\Blog::orderBy('title')->get() as $blog)
                                            <option value="{{ $blog->id }}" {{ old('blog_id', $item->blog_id) == $blog->id ? 'selected' : '' }}>
                                                {{ $blog->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6 form-group">
                                        <label>Display Order</label>
                                        <input type="number" name="display_order" class="form-control" value="{{ old('display_order', $item->display_order) }}">
                                        <small class="text-muted">Higher numbers appear first</small>
                                    </div>
                                    <div class="col-sm-6 form-group">
                                        <label>Status</label><br>
                                        <input type="checkbox" name="status" value="1" {{ $item->status ? 'checked' : '' }} 
                                               data-toggle="toggle" data-on="Active" data-off="Inactive" data-onstyle="success" data-offstyle="danger">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Profile Image</label>
                                    <input type="file" name="image" class="form-control">
                                    @if ($item->image)
                                        <div class="mt-2">
                                            <img src="{{ asset($item->image) }}" alt="Profile" width="100">
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                                <label class="form-check-label text-danger" for="remove_image">
                                                    Remove current image
                                                </label>
                                            </div>
                                        </div>
                                    @endif
                                    <small class="text-muted">Recommended size: 400x400px</small>
                                </div>

                                <div class="form-group">
                                    <label>Bio/Description <span class="text-danger">*</span></label>
                                    <textarea name="short_description" class="form-control" rows="5" id="short_description" required>{{ old('short_description', $item->short_description) }}</textarea>
                                </div>

                                <div class="form-group text-right">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-save"></i> Update Member
                                    </button>
                                    <a href="{{ route($_base_route . '.index') }}" class="btn btn-secondary">
                                        <i class="fa fa-times"></i> Cancel
                                    </a>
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
    <script src="{{ asset('assets/cms/vendors/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/cms/vendors/bootstrap-toggle/js/bootstrap-toggle.min.js') }}"></script>
    <script src="//cdn.ckeditor.com/4.6.2/full/ckeditor.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();
            
            // CKEditor
            var options = {
                filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
                filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
                filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
                filebrowserUploadUrl: '/laravel-filemanager/upload?type=Files&_token='
            };
            CKEDITOR.replace('short_description', options);

            // Toggle button
            $('[data-toggle="toggle"]').bootstrapToggle();
        });
    </script>
@endsection