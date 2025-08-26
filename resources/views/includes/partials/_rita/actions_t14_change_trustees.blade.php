<?php
 $uniqueID = sha1(time().uniqid());
?>
<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="#" class="btn btn-info btn-sm"
                    data-target="#viewTrusteeIncAppDetailsModal{{$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="view_trust_inc_app_details_modal{{$uniqueID}}()"
                    title="{{ trans('trustees.show') }}">
            <span class="fa fa-eye" aria-hidden="true"> </span>
        </a>

    </div>

<script>
function view_trust_inc_app_details_modal{{$uniqueID}}() {
     $('#viewTrusteeIncAppDetailsModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
        let request = $.post("{{ route('t11application.step2.show')}}",{
                                                                  'id':'{{$id}}'
                                                                  ,'_token':'{{csrf_token()}}'
                                                                });
        request.done(function (e) {
            $('#viewTrusteeIncAppDetailsModalBody{{$uniqueID}}').html(e);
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
                 $('#viewTrusteeIncAppDetailsModalBody{{$uniqueID}}').html(msg);
              });//fail

              request.always(function(jqXHR){
                  //always do something on fail or success
              });
    }
     function update_trust_inc_app_details_modal{{$uniqueID}}() {
          $('#updateTrusteeIncAppDetailsModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
          let request = $.post("{{ route('t14application.step1.trustee_edit') }}",{ 'id':'{{$id}}'
                                                          ,'_token':'{{csrf_token()}}'
                                                            });
          request.done(function (e) {
              $('#updateTrusteeIncAppDetailsModalBody{{$uniqueID}}').html(e);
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
                  $('#updateTrusteeIncAppDetailsModalBody{{$uniqueID}}').html(msg);
                });//fail

                request.always(function(jqXHR){
                    //always do something on fail or success
                });
    }

</script>
<!-- ###################### VIEW  MODAL ########################## -->
<div class="modal fade" id="viewTrusteeIncAppDetailsModal{{$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails{{$uniqueID}}Label">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="viewTrusteeIncAppDetailsModalTitle{{$uniqueID}}Label">Details of {{ $name }}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
          <div id="viewTrusteeIncAppDetailsModalBody{{$uniqueID}}"></div>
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
<!-- ###################### UPDATE  MODAL ########################## -->
<div class="modal fade" id="updateTrusteeIncAppDetailsModal{{$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="updateTrusteeIncAppDetailsModal{{$uniqueID}}Label">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="updateTrusteeIncAppDetailsModalTitle{{$uniqueID}}Label">{{ trans('trustees.update') }} - {{ $name}}</h4>
            <span style="text-align:left;" id="viewLoadingStatus"></span>
            <button type="button" id="edit_trustee_inc_app_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div id="updateTrusteeIncAppDetailsModalBody{{$uniqueID}}"></div>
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
