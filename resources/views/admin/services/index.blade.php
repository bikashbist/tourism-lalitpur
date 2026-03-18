@extends('layouts.admin')
@section('styles')
<link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endsection
@section('content')
<div class="container-fluid">
    <h1 class="h4 text-primary"> {{ $_panel }} List</h1>
    <div class="d-sm-flex mb-4">
        <a href="{{ route($_base_route.'.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fa fa-plus fa-sm text-white-50"></i> Add {{ $_panel }}
        </a> &nbsp;
        <a href="{{ route('admin.servicescover.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm">
            <i class="fa fa-refresh fa-sm text-white-50"></i> {{ $_panel }} Cover Slider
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
                                <th>Title</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($data['rows']) && $data['rows']->count() > 0)
                            @foreach($data['rows'] as $key => $row)
                            <tr>
                                <td>{{ $key + 1 }}.</td>
                                <td>
                                    <strong>{{ $row->current_title }}</strong>
                                    @if($row->title && is_string($row->title))
                                        @php
                                            $titleData = json_decode($row->title, true);
                                        @endphp
                                        <br>
                                        <small class="text-muted">
                                            @if(isset($titleData['en']))
                                                <span class="badge badge-info">EN: {{ $titleData['en'] }}</span>
                                            @endif
                                            @if(isset($titleData['np']))
                                                <span class="badge badge-secondary ml-1">NP: {{ $titleData['np'] }}</span>
                                            @endif
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    @if($row->description && is_string($row->description))
                                        @php
                                            $descData = json_decode($row->description, true);
                                            $shortDescEn = isset($descData['en']) ? substr(strip_tags($descData['en']), 0, 100) . '...' : '';
                                            $shortDescNp = isset($descData['np']) ? substr(strip_tags($descData['np']), 0, 100) . '...' : '';
                                        @endphp
                                        <div class="description-preview">
                                            @if($shortDescEn)
                                                <p class="mb-1">
                                                    <span class="badge badge-info">EN:</span>
                                                    {{ $shortDescEn }}
                                                </p>
                                            @endif
                                            @if($shortDescNp)
                                                <p class="mb-0">
                                                    <span class="badge badge-secondary">NP:</span>
                                                    {{ $shortDescNp }}
                                                </p>
                                            @endif
                                        </div>
                                    @else
                                        {{ substr(strip_tags($row->current_description), 0, 100) }}...
                                    @endif
                                </td>
                                <td>
                                    @if($row->image)
                                    <img src="{{ asset($row->image) }}" class="img img-responsive img-thumbnail" 
                                         width="60px" height="60px" style="object-fit: cover;"
                                         alt="{{ $row->current_title }}" 
                                         title="{{ $row->current_title }}">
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
                            @else
                            <tr>
                                <td colspan="6" class="text-danger text-center">No data found</td>
                            </tr>
                            @endif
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

<script type="text/javascript">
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
                content: 'Are you sure you want to delete this service?<br>This will also delete all associated images.',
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