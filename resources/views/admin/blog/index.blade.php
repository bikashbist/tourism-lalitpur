@extends('layouts.admin')
@section('styles')
<link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <a href="{{route( $_base_route.'.create' )}}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fa fa-plus fa-sm text-white-50"></i> New Post 
        </a>
        <a href="{{ route($_base_route.'.deleted_item')}}" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm">
            <i class="fa fa-trash-o fa-sm text-white-50"></i> Recycle Bin 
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
                                <th>Category</th>
                                <th>Thumbnail</th>
                                <th>Publish Date</th>
                                <th>Languages</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach( $data['rows'] as $key=> $row)
                            @php
                                // Get title data
                                $titleData = is_array($row->title) ? $row->title : json_decode($row->title, true);
                                $titleEn = $titleData['en'] ?? $row->title ?? 'No Title';
                                $titleNp = $titleData['np'] ?? '';
                                
                                // Check if has Nepali content
                                $hasNepali = !empty($titleNp);
                            @endphp
                            <tr>
                                <td>{{ $key+1 }}.</td>
                                <td>
                                    <div class="fw-bold">{{ $titleEn }}</div>
                                    @if($hasNepali)
                                    <div class="text-muted small mt-1">
                                        <i class="fa fa-language text-success"></i> 
                                        {{ $titleNp }}
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    @if(isset($row->postCategory))
                                        {{ $row->postCategory->title }}
                                    @endif
                                </td>
                                <td>
                                    @if($row->thumbs)
                                        <img src="{{ $row->thumbs }}" 
                                             class="img img-responsive img-thumbnail" 
                                             alt="{{ $titleEn }}" 
                                             width="50px">
                                    @endif
                                </td>
                                <td>
                                    {{ date('F d, Y', strtotime($row->publish_date)) }}
                                </td>
                                <td>
                                    <span class="badge bg-primary">EN</span>
                                    @if($hasNepali)
                                        <span class="badge bg-success">NP</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ ($row->status == 1) ? 'success' : 'warning' }} badge-pill m-r-5 m-b-5">
                                        {{ ($row->status == 1) ? 'Published' : 'Unpublished' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        @if(Route::has($_base_route.'.edit'))
                                            @include('admin.section.buttons.button-edit-blog')
                                        @endif
                                        @include('admin.section.buttons.button-delete')
                                    </div>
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
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#example-table').DataTable({
            pageLength: 10,
            responsive: true
        });
    });
</script>
@endsection