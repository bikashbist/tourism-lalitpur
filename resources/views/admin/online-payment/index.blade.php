@extends('layouts.admin')

@php use Illuminate\Support\Str; @endphp

@section('styles')
    <link href="{{ asset('assets/cms/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
@endsection

@section('content')
    <div class="container-fluid">
        <h1 class="h4 text-primary">{{ $_panel ?? 'Online Payment' }}</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="eventsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Address</th>
                                <th>Phone</th>
                                <th>Amount</th>
                                <th>Screenshot</th>
                                <th>Remarks</th>
                                {{-- <th>Status</th> --}}
                                <th>Created At</th>
                             
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($online as $payment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $payment->full_name ?? 'N/A' }}</td>
                                    <td>{{ $payment->email ?? 'N/A' }}</td>
                                    <td>{{ $payment->address ?? 'N/A' }}</td>
                                    <td>{{ $payment->phone ?? 'N/A' }}</td>
                                    <td>{{ $payment->amount ?? 'N/A' }}</td>
                                    <td>
                                           @if($payment->screenshot)
                                <img src="{{ asset($payment->screenshot) }}" width="50" height="50" class="img img-responsive" alt="{{ $payment->full_name }}">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                                    </td>
                                    <td>{{ $payment->remarks ?? 'N/A' }}</td>
                                    {{-- <td>{{ $payment->status ?? 'N/A' }}</td> --}}
                                    
                                        <td>{{ optional($payment->created_at)->format('M d, Y') ?? 'N/A' }}</td>
                                    
                                  
     



                                   
                                   
                                 
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/cms/vendors/DataTables/datatables.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#eventsTable').DataTable();
        });
    </script>
@endsection
