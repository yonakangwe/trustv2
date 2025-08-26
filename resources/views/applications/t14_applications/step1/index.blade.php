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

@section('content')
<?php
   $uniqueID = sha1(time().uniqid());
?>
<script>
function add_trustee_Details_Modal{{$uniqueID}}() {
     $('#addtrusteeDetailsModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
     let request = $.post("{{ route('t14application.step1.trustee_create') }}",{
                                                        't14ApplicationID':'{{$t14ApplicationID}}'
                                                        ,_token:"{{csrf_token()}}"
                                                       });
      request.done(function (e) {
        $('#addtrusteeDetailsModalBody{{$uniqueID}}').html(e);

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
      $('#adtrusteeDetailsModalBody{{$uniqueID}}').html(msg);
    });//fail

    request.always(function(jqXHR){
      //always do something on fail or success
    });
  }
</script>


<div class="modal fade" id="addtrusteeDetailsModal{{$uniqueID}}" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h4 class="modal-title" id="addtrusteeDetailsModalTitle{{$uniqueID}}Label"><i class="fas fa-info-circle blue"></i>&nbsp;Add New Trustee</h4>
              <span style="text-align:left;" id="viewLoadingStatus"></span>
              <button type="button" class="close"  id="create_trustee_inc_app_close_modal_btn" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
            <div id="addtrusteeDetailsModalBody{{$uniqueID}}"></div>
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



<div class="callout callout-info">
    <h4><i class="fas fa-info"></i> TI.4 Notification of Change of or Concerning of Trustees </h4>
</div>

<div class="row">
  <div class="col-md-2 tab-registration-menu hidden-xs">
      @include('applications.t14_applications.partials.left_navbar')
  </div>
    <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
     <div class="card card-default">
          <div class="card-header">
           <div class="d-flex align-items-center">
              <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Specify change of trustees </h4>
                  <div class="ml-auto">
                     <div class="btn-group btn-group-sm float-right" role="group">
                        <div class="ml-auto">
                            <div class="btn-group btn-group-sm float-right" role="group">
                               <a href="#"
                                  class="btn btn-success"
                                    data-target="#addtrusteeDetailsModal{{$uniqueID}}"
                                    data-toggle="modal"
                                    data-whatever="@mdo"
                                    onclick="add_trustee_Details_Modal{{$uniqueID}}()"
                                    title="{{ trans('trustees.create') }}"
                                    style="text-decoration: none">
                                     Add New Trustee
                                 </a>
                           </div>
                       </div>
                    </div>
                </div>
            </div>
      </div>

     <div class="card-body">
          <div class="table-responsive">
              <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
              <thead>
                  <tr>
                    <th>{{ trans('trustees.first_name') }}</th>
                    <th>{{ trans('trustees.last_name') }}</th>
                    <th>Status</th>
                    <th>The following are present Trustees</th>
                    <th>Attachment</th>
                    <th></th>
                  </tr>
              </thead>
              </table>
          </div>

      </div>
       <div class="card-footer">
           <div class="row">
             <div class="col-md-4">
                <a  href="{{ route('t14application.application.index') }}" class="btn btn-block btn-default">|<i class="fa fa-angle-double-left"></i>|Go Back </a>
             </div>
             <div class="col-md-4"></div>
             <div class="col-md-4">
                 <a  href="" class="btn btn-block btn-primary" id="continue-step2{{$uniqueID}}">Continue|<i class="fa fa-angle-double-right"></i> </a>
             </div>
           </div>
       </div>
    </div>
  </div>
</div>
@endsection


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
    "searching": true,
    "ordering": true,
    "info": true,
    "autoWidth": true,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],
    ajax: {
      url:'{{ route('t14application.step1.data',$t14ApplicationID) }}'
    },
    columns: [
        {data: 'first_name', name: 'first_name'},
        {data: 'last_name', name: 'last_name'},
        {data: 'status', name: 'status'},
        {data: 'present_trustees', name: 'present_trustees'},
        {data: 'attachment', name: 'attachment'},
        {data: 'action', orderable: false, searchable: false}
    ]
});

$('#continue-step2{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      let request = $.post("{{ route('t14application.step1.continue')}}",{
                                                                't14_application_id':'{{$t14ApplicationID}}',
                                                                'trust_incorporation_id':'{{$trustIncorporationID}}'
                                                                ,'_token':'{{csrf_token()}}'
                                                              });
      request.done(function (response) {
          var msgs ="";
          if(!response.error){
              toastr.success(response.messages[0]);
              // TODO: sleep time required here
              window.location.href = "{{ route('t14application.step2.edit') }}";
          }else{
              toastr.error(response.messages[0]);
             }
         });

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
               toastr.error(msg);
            });//fail

            request.always(function(jqXHR){
                //always do something on fail or success
            });
});

</script>

@endsection
