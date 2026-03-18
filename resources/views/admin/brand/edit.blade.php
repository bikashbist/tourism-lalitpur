@extends('layouts.admin')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Brand</h3>
    <form action="{{ route('brand.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Brand Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $brand->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Brand Image</label><br>
            @if($brand->image)
                <img src="{{ asset($brand->image) }}" alt="Brand Image" width="100" class="mb-2 d-block">
            @endif
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Brand</button>
    </form>
</div>
@endsection
