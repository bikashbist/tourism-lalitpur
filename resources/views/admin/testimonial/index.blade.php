@extends('layouts.admin')
@section('styles')
<link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endsection
@section('content')
<div class="container-fluid">
    <h1 class="h4 text-primary"> {{ $_panel }} List</h1>
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <a href="{{ route($_base_route.'.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fa fa-plus fa-sm text-white-50"></i> Add {{ $_panel }}
        </a>
    </div>
    <div class="ibox">
        <div class="ibox-head">
            <div class="ibox-title">{{ $_panel }}</div>
        </div>
        <div class="ibox-body">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="newrequest">
                    <table class="table table-striped table-bordered table-hover" id="example-table" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>S.N</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data['rows'] as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}.</td>
                                <td>
                                    <strong>{{ $row->current_name }}</strong>
                                    @if($row->name && is_string($row->name))
                                        @php
                                            $nameData = json_decode($row->name, true);
                                        @endphp
                                        <br>
                                        <small class="text-muted">
                                            @if(isset($nameData['en']))
                                                <span class="badge badge-info">EN: {{ $nameData['en'] }}</span>
                                            @endif
                                            @if(isset($nameData['np']))
                                                <span class="badge badge-secondary ml-1">NP: {{ $nameData['np'] }}</span>
                                            @endif
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    {{ $row->current_position }}
                                    @if($row->position && is_string($row->position))
                                        @php
                                            $positionData = json_decode($row->position, true);
                                        @endphp
                                        <br>
                                        <small class="text-muted">
                                            @if(isset($positionData['en']))
                                                <span class="badge badge-info">EN: {{ $positionData['en'] }}</span>
                                            @endif
                                            @if(isset($positionData['np']))
                                                <span class="badge badge-secondary ml-1">NP: {{ $positionData['np'] }}</span>
                                            @endif
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($row->image)
                                    <img src="{{ asset($row->image) }}" class="img img-responsive img-thumbnail" 
                                         alt="{{ $row->current_name }}" title="{{ $row->current_name }}" 
                                         width="60px" height="60px" style="object-fit: cover;">
                                    @else
                                    <span class="badge badge-warning">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ ($row->status == 1) ? 'success' : 'warning'}} badge-pill">
                                        {{ ($row->status == 1) ? 'Published' : 'Unpublished'}}
                                    </span>
                                </td>
                                <td>
                                    @include('admin.section.buttons.button-edit')
                                    @include('admin.section.buttons.button-delete')
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('assets/cms/vendors/DataTables/datatables.min.js')}}"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#example-table').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, 'asc']]
    });

    // Delete confirmation
    $(document).on('click', '.delete-item', function(e) {
        e.preventDefault();
        var deleteUrl = $(this).attr('href');
        
        $.confirm({
        title: 'Confirm Delete!',
            content: 'Are you sure you want to delete this testimonial?',
            type: 'red',
            buttons: {
                confirm: {
                    text: 'Delete',
                    btnClass: 'btn-red',
                    action: function() {
                        window.location.href = deleteUrl;
                    }
                },
                cancel: {
                    text: 'Cancel',
                    btnClass: 'btn-default'
                }
            }
        });
    });
});
</script>
@endsection