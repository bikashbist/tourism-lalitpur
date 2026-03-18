@extends('layouts.admin')
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Photo</h1>
        <a href="{{ route('admin.photos.index', $data['row']->album_id) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fa fa-arrow-left"></i> Back to Photos
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Photo Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.photos.update', $data['row']->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                       
                        
                        <div class="form-group">
                            <label for="image">Photo (Leave empty to keep current)</label>
                            <input type="file" name="image" id="image" class="form-control-file" accept="image/*">
                            <small class="form-text text-muted">Accepted formats: jpg, jpeg, png, gif (Max: 5MB)</small>
                        </div>
                        
                       
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Current Photo</label>
                            <div class="text-center">
                                <img src="{{ asset($data['row']->image) }}" alt="Current Photo" 
                                     class="img-fluid rounded" style="max-height: 250px;">
                                <p class="mt-2 small text-muted">Current photo</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Update Photo</button>
                    <a href="{{ route('admin.photos.index', $data['row']->album_id) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection