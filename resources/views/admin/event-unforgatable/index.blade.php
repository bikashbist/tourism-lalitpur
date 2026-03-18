@extends('layouts.admin')
@section('title')
Admin Why Choose | SCMS
@endsection
@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
<div class="row">
    <div class="col-lg-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.index')}}"><i class="fa fa-home"></i> Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Event Unforgatable</li>
            </ol>
        </nav>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Event Unforgatable List</h6>
        <a href="{{ route('admin.event-unforgatable.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Add New
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>S.N</th>
                        <th>Title</th>
                        <th>Icon</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                        @foreach($EventUnforgatables as $key => $EventUnforgatable)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $EventUnforgatable->title }}</td>
                            <td>
                                @if($EventUnforgatable->image)
                                <img src="{{ asset($EventUnforgatable->image) }}" alt="{{ $EventUnforgatable->title }}" width="100">
                                @endif
                            </td>
                            <td>{!! Str::limit($EventUnforgatable->short_description, 100) !!}</td>
                            <td>
                                <a href="{{ route($_base_route.'.edit', $EventUnforgatable->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form action="{{ route($_base_route.'.destroy', $EventUnforgatable->id) }}" method="POST" style="display: inline-block;">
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