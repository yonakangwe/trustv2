@extends('layouts.master')

@section('content')

@section('breadcrumb')
  <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark">  </h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('admin.trust_incorporation.index') }}</a></li>
        </ol>
      </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row justify-content-center">
<div class="col-md-12">
    <div class="card card-default">
        <!-- card-header -->
        <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;{{ trans('trust_incorporations.model_plural') }}</h4>
            <div class="btn-group btn-group-sm float-right" role="group">
            </div>
        </div>

        @if($trustIncorporations == 0)
            <div class="card-body text-center">
                <h4>{{ trans('trust_incorporations.none_available') }}</h4>
            </div>
        @else
        <div class="card-body">
            <div class="table-responsive">


              <form method="POST" id="search-form-trust-inc" class="form-horizontal" role="form">
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                        <label for="name">Name of Trust</label>
                        <input type="text" class="form-control" name="title" placeholder="">
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="form-group">
                        <label for="approved_date">Approved Date</label>
                        <input type="date" class="form-control" name="approved_date"  placeholder="">
                    </div>
                  </div>
                  <div class="col-md-4">
                      <label for="">&nbsp;</label>
                     <button type="submit" class="form-control btn btn-primary">Search</button>
                  </div>
                </div>

              </form>
               <br>


                <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
                <thead>
                    <tr>
                        <th>{{ trans('trust_incorporations.application_request_id') }}</th>
                        <th>{{ trans('trust_proposed_titles.title') }}</th>
                        <th>{{ trans('trust_incorporations.trust_category_name') }}</th>
                        <th>{{ trans('trust_incorporations.incorporation_status') }}</th>
                        <th>{{ trans('trust_incorporations.approved_date') }}</th>
                        <th>Action</th>
                    </tr>
                </thead>
                </table>
            </div>
         </div>
        <div class="card-footer">
       </div>
      @endif
    </div>
  </div>
   <!-- col -->
</div>
<!-- row -->

@section('js')

<!-- DataTables -->
<script src="{{ asset('admin-lte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>


<script>
var _datatable_trust_inc = $('#datatable{{$uniqueID}}').DataTable({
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
    dom: 'Blfrtip',
        buttons: [{
                extend: 'pdf',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            },{
                extend: 'copy',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            }
            ,{
                extend: 'excel',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            }
            ,{
                extend: 'print',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            }
        ],
    ajax: {
      url:'{!! route('admin.trust_incorporation.data') !!}',
      data: function (data) {
                data.title = $('input[name=title]').val();
                data.approved_date = $('input[name=approved_date]').val();
            }
    },
    columns: [
        {data: 'application_request_id', name: 'application_request_id'},
        {data: 'title', name: 'title'},
        {data: 'trust_category_id', name: 'trust_category_id'},
        {data: 'incorporation_status', name: 'incorporation_status'},
        {data: 'approved_date', name: 'approved_date'},
        {data: 'action', orderable: false, searchable: false}
    ]
});

$('#search-form-trust-inc').on('submit', function(e) {
    _datatable_trust_inc.draw();
        e.preventDefault();
    });


</script>
@endsection

@endsection
