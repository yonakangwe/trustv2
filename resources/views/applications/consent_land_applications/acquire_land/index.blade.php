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
    <div class="callout callout-info">
        <h4><i class="fas fa-info"></i> Note : Click "Add New Application" To Add Application for Consent to Aquire Land </h4>
        <p><span> 
           Click  &nbsp; &nbsp;  <a href="" class="btn btn-primary btn-sm" title="Complete Application"> Edit </a>  &nbsp; &nbsp;  Icon in the below list to Complete Application 
        </span></p>

    </div>
  <div class="card card-default">
   <!-- card-header -->
    <div class="card-header">
        <div class="d-flex align-items-center">
        <h3><i class="fas fa-info-circle blue"></i> &nbsp;Application for Consent to Aquire Land</h3>
            <div class="ml-auto">
                <a href="{{ route('consent_land_application.create') }}" class="btn btn-success btn-sm pull-right"  title="Apply Now" style="text-decoration: none">Add New Application</a>
            </div>
        </div>
    </div>
    <!-- end card-header -->

<!-- card body-->
<div class="card-body">
  @if($trustApplicationProgress == 0)
          <div class="panel-body text-center">
              <h4>No Application Available</h4>
          </div>
  @else
  <table id="datatable{{$uniqueID}}" class="table table-striped table-bordered" style="width:100%">
          <thead>
              <tr>
                  <th>Application ID</th>
                  <th>Payment Status</th>
                  <th>Current Progress</th>
                  <th>Submitted Date</th>
                  <th>Verification</th>
                  <th>Application Status</th>
                  <th>Comments</th>
                  <!-- <th>Response Letter</th> -->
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

<!-- Export Buttons -->
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/buttons.flash.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/pdfmake/vfs_fonts.js') }}"></script>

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
      url:"{!! route('consent_land_application.application.data') !!}",
    },
    columns: [
        {data: 'application_id', name: 'application_id'},
        {data: 'payment_status', name: 'payment_status'},
        {data: 'progress', name: 'progress'},
        {data: 'submitted_date', name: 'submitted_date'},
        {data: 'status', name: 'status'},
        {data: 'application_request_status', name: 'application_request_status'},
        {data: 'comments', name: 'comments'},
        // {data: 'path', name: 'path'},
        {data: 'action', orderable: false, searchable: false}

    ]
});
</script>
@endsection
@endsection
