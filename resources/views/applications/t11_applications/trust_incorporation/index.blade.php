@extends('layouts.master')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">  </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#"></a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection
<?php
   $uniqueID = sha1(time().uniqid());
?>
@section('content')

<div class="row justify-content-center">
<div class="col-md-12">
  @if(Session::has('success_message'))
    <div class="alert alert-success">
        <i class=" fas fa-fw fa-check" aria-hidden="true"></i>
        {!! session('success_message') !!}

        <button type="button" class="close" data-dismiss="alert" aria-label="close">
            <span aria-hidden="true">&times;</span>
        </button>

    </div>
   @endif

<div class="card card-default">
 <!-- card-header -->
  <div class="card-header">
      <div class="d-flex align-items-center">
      <h3><i class="fas fa-info-circle blue"></i> &nbsp;Trust Incorporation Application</h3>
          <div class="ml-auto">
             @if($trustApplicationProgress == 0) 
              <a href="{{ route('t11application.step1.edit') }}" class="btn btn-success btn-sm pull-right"  title="Apply Now" style="text-decoration: none">Register Trust Incorporation</a>
             @endif 
          </div>
      </div>
  </div>
   <!-- end card-header -->

<!-- card body-->
<div class="card-body">
  @if($trustApplicationProgress == 0)
      <div class="panel-body text-center">
          <h4>No Registered Trust Available</h4>
      </div>
  @else
  <table id="datatable{{$uniqueID}}" class="table table-striped table-bordered" style="width:100%">
          <thead>
              <tr>
                 <th>Application ID</th>
                  <th>Proposed Title</th>
                  <th>Payment Status</th>
                  <th>Current Progress</th>
                  <th>Submitted Date</th>
                  <th>Verification</th>
                  <th>Application Status</th>
                  <th>Comments</th>
                  <th>Action</th>
              </tr>
          </thead>

        </table>
      @endif
      </div>
       <!-- end card body-->
    </div>
  <!-- card -->
  </div>
  <!-- col -->
</div>
<!-- row -->
@section('js')

<!-- DataTables -->
<script src="{{ asset('admin-lte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>


<script>
var _datatable = $('#datatable{{$uniqueID}}').DataTable({
    "paging": true,
    "lengthChange": true,
    "searching": false,
    "ordering": true,
    "info": true,
    "autoWidth": true,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],

    ajax: {
      url:"{!! route('t11application.application.data') !!}",
    },
    columns: [
        {data: 'application_request_id', name: 'application_request_id'},
        {data: 'title', name: 'title'},
        {data: 'application_payment_status', name: 'application_payment_status'},
        {data: 'progress', name: 'progress'},
        {data: 'submitted_date', name: 'submitted_date'},
        {data: 'status', name: 'status'},
        {data: 'application_request_status', name: 'application_request_status'},
        {data: 'comments', name: 'comments'},
        {data: 'action', orderable: false, searchable: false}
    ]
});
</script>
@endsection
@endsection
