@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Mission List</h3>
            <a href="{{ route('admin.mission.create') }}" class="btn btn-success">Create New Mission</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                 <th>Icon</th>
                                <th>Image</th>
                                <th>Short Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($missions as $mission)
                                <tr>
                                    <td>{{ $mission->id }}</td>
                                    <td>{{ $mission->title }}</td>
                                      <td>
                                        @if($mission->imagth)
                                            <img src="{{ asset($mission->image) }}" alt="Thumbnail" width="50">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>
                                        @if($mission->imagth)
                                            <img src="{{ asset($mission->imagth) }}" alt="Thumbnail" width="50">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($mission->short_description, 50) }}</td>
                                    <td>
                                        <a href="{{ route('admin.mission.edit', $mission->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('admin.mission.destroy', $mission->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this mission?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection