@extends('layouts.admin')

@section('content')
    <div class="container">
        <h3 class="mb-4">Edit Mission</h3>
        <form action="{{ route('admin.mission.update', $mission->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Mission Title</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $mission->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Mission Icon</label>
                <input type="file" name="image" id="image" class="form-control">
                @if($mission->image)
                    <div class="mt-2">
                        <img src="{{ asset($mission->image) }}" alt="Current Image" width="100">
                        <p class="text-muted">Current Image</p>
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="imagth" class="form-label">Thumbnail Image</label>
                <input type="file" name="imagth" id="imagth" class="form-control">
                @if($mission->imagth)
                    <div class="mt-2">
                        <img src="{{ asset($mission->imagth) }}" alt="Current Thumbnail" width="100">
                        <p class="text-muted">Current Thumbnail</p>
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="short_description" class="form-label">Short Description</label>
                <textarea name="short_description" id="my-editor-1" class="form-control" rows="5">{{ old('short_description', $mission->short_description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('admin.mission.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection

@section('scripts')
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