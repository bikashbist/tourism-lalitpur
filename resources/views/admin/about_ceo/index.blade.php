@extends('layouts.admin')
@section('title')
Admin About CEO | SCMS
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.about-ceo.index')}}"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About CEO</li>
            </ol>
        </nav>
    </div>
</div>

@include('admin.section.flash_message_error')

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">About CEO List</h6>
        <a href="{{ route('admin.about-ceo.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add New
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>S.N</th>
                        <th>Title (English)</th>
                        <th>Title (Nepali)</th>
                        <th>Image</th>
                        <th>Description (English)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aboutCeos as $key => $aboutCeo)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $aboutCeo->title['en'] ?? '' }}</td>
                        <td>{{ $aboutCeo->title['np'] ?? '' }}</td>
                        <td>
                            @if($aboutCeo->image)
                            <img src="{{ asset($aboutCeo->image) }}" alt="{{ $aboutCeo->title['en'] ?? '' }}" width="100">
                            @endif
                        </td>
                        <td>{!! Str::limit(strip_tags($aboutCeo->short_description['en'] ?? ''), 100) !!}</td>
                        <td>
                            @if($aboutCeo->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.about-ceo.edit', $aboutCeo->id) }}" class="btn btn-primary btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('admin.about-ceo.destroy', $aboutCeo->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?');">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection