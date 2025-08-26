@extends('layouts.master')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
      <h4 class="m-0 text-dark"></h4>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')
<?php
   $uniqueID = sha1(time().uniqid());
?>
<script>
function add_land_Details_Modal{{$uniqueID}}() {
     $('#addLandDetailsModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
     let request = $.post("{{ route('consent_land_application.step2.create') }}",{
                                                        'consentApplicationID':'{{$consentApplicationID}}'
                                                        ,_token:"{{csrf_token()}}"
                                                      });
      request.done(function (e) {
        $('#addLandDetailsModalBody{{$uniqueID}}').html(e);

    })
    request.fail(function(jqXHR, exception){
      var msg = '';
      if (jqXHR.status === 0) {
          msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
      }else if (jqXHR.status == 401) {
          msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
      }else if (jqXHR.status == 403) {
          msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
      } else if (jqXHR.status == 404) {
          msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
      } else if (jqXHR.status == 500) {
          msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
      } else if (exception === 'parsererror') {
          msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
      } else if (exception === 'timeout') {
          msg = '<span style="color:red;"><b>Time out error.</b></span>';
      } else if (exception === 'abort') {
          msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
      } else {
          msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
      }
      $('#adLandDetailsModalBody{{$uniqueID}}').html(msg);
    });//fail

    request.always(function(jqXHR){
      //always do something on fail or success
    });
}
</script>


<div class="modal fade" id="addLandDetailsModal{{$uniqueID}}" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="addLandDetailsModalTitle{{$uniqueID}}Label"><i class="fas fa-info-circle blue"></i>&nbsp;Add New Land Detail</h4>
              <span style="text-align:left;" id="viewLoadingStatus"></span>
              <button type="button" class="close"  id="create_land_inc_app_close_modal_btn" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
            <div id="addLandDetailsModalBody{{$uniqueID}}"></div>
          </div>
          <div class="modal-footer justify-content-between">
             <strong>Copyright &copy; {{ date('Y')}} - {{ date('Y') + 1 }} <a href="#">RITA Information System</a>.</strong> All rights reserved.
          </div>
      </div>
    <!-- /.modal-content -->
   </div>
 <!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<div class="row">
  <div class="col-md-2 tab-registration-menu hidden-xs">
    @include('applications.consent_land_applications.partials.left_navbar',[
        'steps' => $steps
        ])
  </div>
    <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
      <div class="callout callout-info">
            <h4><i class="fas fa-info"></i>&nbsp;A single consent letter shall be provided for plots on the same block and location</h4>
            <p> Note:Payment for Consent to acquire Land Per Plot(fee 100,000/= Tsh)</p>
            <p> Once the control number is requested you will not able to add any other land details</p>
       </div>

     <div class="card card-default">
          <div class="card-header">
           <div class="d-flex align-items-center">
              <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Land Details</h4>
                  <div class="ml-auto">
                     <div class="btn-group btn-group-sm float-right" role="group">
                        <a href="#"
                           class="btn btn-success"
                             data-target="#addLandDetailsModal{{$uniqueID}}"
                             data-toggle="modal"
                             data-whatever="@mdo"
                             onclick="add_land_Details_Modal{{$uniqueID}}()"
                             title="Create"
                             style="text-decoration: none">
                              Add Land Details
                          </a>
                    </div>
                </div>
            </div>
      </div>

     <div class="card-body">
       @if($landDetails == 0)
             <div class="panel-body text-center">
                 <h4>No Land Details available</h4>
             </div>
       @else
          <div class="table-responsive">
              <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
              <thead>
                  <tr>
                    <th>Description</th>
                    <th>Property Type</th>
                    <th></th>
                  </tr>
              </thead>
              </table>
          </div>

       <div class="card-footer">
           <div class="row">
             <div class="col-md-4">
                <a  href="{{ route('consent_land_application.step1.edit',['applicationID'=> $applicationID]) }}" class="btn btn-block btn-default">|<i class="fa fa-angle-double-left"></i>|Go Back </a>
             </div>
             <div class="col-md-4"></div>
             <div class="col-md-4">
                 <a  href="{{  route('consent_land_application.step2.continue',['applicationID'=> $applicationID]) }}" class="btn btn-block btn-primary">Continue|<i class="fa fa-angle-double-right"></i> </a>
             </div>
           </div>
       </div>
       @endif
     </div>
  </div>
 </div>
</div>
@endsection


@section('js')
<!-- DataTables -->
<script src="{{ asset('admin-lte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

<script>
var _datatable = $('#datatable{{$uniqueID}}').DataTable({
    "paging": true,
    "lengthChange": true,
    "searching": true,
    "ordering": true,
    "info": true,
    "autoWidth": true,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],
    ajax: {
      url:'{{ route('consent_land_application.step2.data',$consentApplicationID) }}'
    },
    columns: [
        {data: 'description', name: 'description'},
        {data: 'property_type', name: 'property_type'},
        {data: 'action', orderable: false, searchable: false}
    ]
});
</script>

@endsection
