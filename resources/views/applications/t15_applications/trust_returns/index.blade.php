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
  <div class="card card-default">
   <!-- card-header -->
    <div class="card-header">
        <div class="d-flex align-items-center">
        <h4><i class="fas fa-info-circle blue"></i> &nbsp;Applications for Trust Returns</h4>
            <div class="ml-auto">
                <a href="{{ route('t15application.step1.edit') }}" class="btn btn-success btn-sm pull-right"  title="Apply Now" style="text-decoration: none">Apply</a>
            </div>
        </div>
    </div>
     <!-- end card-header -->

<!-- card body-->
<div class="card-body">
  @if($trustReturns == 0)
          <div class="panel-body text-center">
              <h4>No Application Available</h4>
          </div>
  @else
  <table id="datatable{{$uniqueID}}" class="table table-striped table-bordered" style="width:100%">
          <thead>
              <tr>
                  <th>Application ID</th>
                  <th>Total Bill</th>
                  <th>From Date</th>
                  <th>To Date</th>
                  <th>Payment Status</th>
                  <th>control Number</th>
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
      url:"{!! route('t15application.application.data') !!}",
    },
    columns: [
        {data: 'application_id', name: 'application_id'},
        // {data: 'formt15_attachment', name: 'formt15_attachment'},
        // {data: 'fee', name: 'fee'},
        // {data: 'penalty', name: 'penalty'},
        {data: 'total_bill_amt', name:'total_bill_amt'},
        {data: 'start_date', name: 'start_date'},
        {data: 'end_date', name: 'end_date'},
        {data: 'payment_status', name: 'payment_status'},
        {data: 'control_number', name: 'control_number'},
        // {data: 'path', name: 'path'},
        {data: 'action', orderable: false, searchable: false}
    ]
});
</script>
@endsection
@endsection
