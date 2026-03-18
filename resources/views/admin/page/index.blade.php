@extends('layouts.admin')
@section('styles')
<link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css')}}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <a href="{{route( $_base_route.'.create' )}}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fa fa-plus fa-sm text-white-50"></i> New Page </a>
        <a href="{{ route($_base_route.'.deleted_item')}}" class="d-none d-sm-inline-block btn btn-sm btn-danger shadow-sm"><i class="fa fa-trash-o fa-sm text-white-50"></i> Recycle Bin </a>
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
                                <th>Drag & Drop </th>
                                <th>Title (English)</th>
                                <th>Title (Nepali)</th>
                                <th>Thumbnail</th>
                                <th>Created_at</th>
                                <th>Visit Count</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Featured</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="tablecontents">
                            @foreach( $data['rows'] as $key=> $row)
                            @php
                                // Decode JSON title for multilingual display
                                $titleArray = is_array($row->title) ? $row->title : json_decode($row->title, true);
                                $englishTitle = $titleArray['en'] ?? '';
                                $nepaliTitle = $titleArray['np'] ?? '';
                            @endphp
                            <tr class="row1" data-id="{{ $row->id }}">
                                <td>
                                    <div style="color:rgb(124,77,255); padding-left: 10px; float: left; font-size: 20px; cursor: pointer;" title="change display order">
                                        <i class="fa fa-ellipsis-v"></i>
                                        <i class="fa fa-ellipsis-v"></i>
                                    </div>
                                </td>
                                <td title="{{ $englishTitle }}">
                                    {{ mb_strimwidth($englishTitle, 0, 50, "...") }}
                                </td>
                                <td title="{{ $nepaliTitle }}">
                                    {{ mb_strimwidth($nepaliTitle, 0, 50, "...") }}
                                </td>
                                <td>
                                    @if($row->thumbs)
                                    <img src="{{$row->thumbs}}" class="img tmg-responsive img-thumnail" alt="" width="50px">
                                    @else
                                    <p>Image Not Found !</p>
                                    @endif
                                </td>
                                <td>{{ date('F d, Y', strtotime($row->created_at)) }}</td>
                                <td>{{ $row->visit_no }}</td>
                                <td>{{ $row->order }}</td>
                                <td>
                                    <span class="badge badge-{{ ($row->status == 1) ? 'success' : 'warning'}} badge-pill m-r-5 m-b-5">
                                        {{ ($row->status == 1) ? 'Published' : 'Unpublished'}}
                                    </span>
                                </td>
                                <td>
                                    @if($row->featured == 1)
                                    <span class="badge badge-success badge-pill m-r-5 m-b-5">Yes</span>
                                    @else
                                    <span class="badge badge-warning badge-pill m-r-5 m-b-5">No</span>
                                    @endif
                                </td>
                                <td>
                                    @if(Route::has($_base_route.'.edit'))
                                    @include('admin.section.buttons.button-edit-blog')
                                    @endif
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
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/dt/dt-1.10.12/datatables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script type="text/javascript">
    $(function() {
        $("#example-table").DataTable({
            "pageLength": 25,
            "order": [[5, "asc"]], // Order by 'Order' column by default
            "columnDefs": [
                { "orderable": true, "targets": 0 }, // Drag & Drop column
                { "orderable": true, "targets": 5 }, // Order column
                { "orderable": false, "targets": [1, 2, 3, 4, 6, 7, 8, 9] } // Other columns
            ]
        });
        
        $("#tablecontents").sortable({
            items: "tr",
            cursor: 'move',
            opacity: 0.6,
            update: function() {
                sendOrderToServer();
            }
        });

        function sendOrderToServer() {
            var order = [];
            var token = $('meta[name="csrf-token"]').attr('content');
            $('tr.row1').each(function(index, element) {
                order.push({
                    id: $(this).attr('data-id'),
                    position: index + 1
                });
            });
            var url = "{{route( $_base_route.'.ShortData' )}}";
            $.ajax({
                type: "POST",
                dataType: "json",
                url: url,
                data: {
                    order: order,
                    _token: token
                },
                success: function(response) {
                    if (response.status == "success") {
                        // Reload the page to show updated order
                        location.reload();
                    } else {
                        console.log(response)
                    }
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        }
    });
</script>
@endsection