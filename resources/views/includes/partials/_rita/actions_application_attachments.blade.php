<?php
 $uniqueID = sha1(time().uniqid());
?>
<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="#" class="btn btn-info btn-sm"
                    data-target="#viewTrustApplicationAttachmentModal{{$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="view_trust_application_attachment_modal{{$uniqueID}}()"
                    title="{{ trans('trust_application_attachments.show') }}">
            <span class="fa fa-eye" aria-hidden="true"> </span>
        </a>
        <a href="#" class="btn btn-primary btn-sm"
                    data-target="#updateTrustApplicationAttachmentModal{{$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="update_trust_application_attachment_modal{{$uniqueID}}()"
                    title="{{ trans('trust_application_attachments.edit') }}">
             <span class="fa fa-edit" aria-hidden="true"></span>
        </a>
        <a href="#" class="btn btn-danger btn-sm"
                    data-target="#deleteTrustApplicationAttachmentModal{{$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    title="{{ trans('trust_application_attachments.delete') }}">
            <span class="fa fa-trash" aria-hidden="true"> </span>
        </a>

    </div>

<script>
function view_trust_application_attachment_modal{{$uniqueID}}() {
     $('#viewTrustApplicationAttachmentModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
        let request = $.post("{{ route('t11application.step3.show')}}",{
                                                                  'id':'{{$id}}'
                                                                  ,'_token':'{{csrf_token()}}'
                                                                });
        request.done(function (e) {
            $('#viewTrustApplicationAttachmentModalBody{{$uniqueID}}').html(e);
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
                 $('#viewTrustApplicationAttachmentModalBody{{$uniqueID}}').html(msg);
              });//fail

              request.always(function(jqXHR){
                  //always do something on fail or success
              });
    }
     function update_trust_application_attachment_modal{{$uniqueID}}() {
          $('#updateTrustApplicationAttachmentModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
          let request = $.post("{{ route('t11application.step3.edit') }}",{ 'id':'{{$id}}'
                                                          ,'_token':'{{csrf_token()}}'
                                                            });
          request.done(function (e) {
              $('#updateTrustApplicationAttachmentModalBody{{$uniqueID}}').html(e);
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
                  $('#updateTrustApplicationAttachmentModalBody{{$uniqueID}}').html(msg);
                });//fail

                request.always(function(jqXHR){
                    //always do something on fail or success
                });
    }

    function delete_trust_application_attachment_modal{{$uniqueID}}() {
         $('#deleteTrustApplicationAttachmentModalBody{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
         $('#delete-btn-{{$uniqueID}}').hide();
            let request = $.post("{{ route('t11application.step3.delete')}}",{
                                                           'id':'{{$id}}'
                                                          ,'_token':'{{csrf_token()}}'
                                                        });
            request.done(function (e) {
                if(!e.error){
                        for(var i = 0; i < (e.messages).length; i++){
                          $('#deleteTrustApplicationAttachmentModalBody{{$uniqueID}}').html("<medium><i class='fa fa-check-circle text-success'></i>"+e.messages[i]+"</medium>");
                            toastr.success(e.messages[i]);
                            $("#delete_trustee_inc_app_close_modal_btn").trigger("click");
                              location.reload();
                              return;
                          }
                    }else{
                        for(var i = 0; i < (e.messages).length; i++){
                          $('#deleteTrustApplicationAttachmentModalBody{{$uniqueID}}').html("<medium><i class='fa fa-info-circle text-danger'></i>"+e.messages[i]+"</medium>");
                          toastr.error(e.messages[i]);
                        return ;
                    }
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
                $('#deleteTrustApplicationAttachmentModalBody{{$uniqueID}}').html(msg);

              });//fail

                request.always(function(jqXHR){
                      //always do something on fail or success
                });
    }

</script>
<!-- ###################### DELETE  MODAL ########################## -->
<div class="modal fade"  id="deleteTrustApplicationAttachmentModal{{$uniqueID}}">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="deleteTrustApplicationAttachmentModalTitle{{$uniqueID}}">Are you sure you want delete?</h4>
            <button type="button" class="close" data-dismiss="modal" id="delete_trustee_inc_app_close_modal_btn" aria-label="Close" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            {{ $name }}&nbsp;
            <div id="deleteTrustApplicationAttachmentModalBody{{$uniqueID}}"></div>
        </div>
        <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" id="close-btn-{{$uniqueID}}" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-danger" id="delete-btn-{{$uniqueID}}" onclick="delete_trust_application_attachment_modal{{$uniqueID}}()">Delete</button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<!-- ###################### UPDATE  MODAL ########################## -->
<div class="modal fade" id="updateTrustApplicationAttachmentModal{{$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="updateTrustApplicationAttachmentModal{{$uniqueID}}Label">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="updateTrustApplicationAttachmentModalTitle{{$uniqueID}}Label">{{ trans('trustees.update') }} - {{ $name}}</h4>
            <span style="text-align:left;" id="viewLoadingStatus"></span>
            <button type="button" id="edit_trustee_inc_app_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div id="updateTrustApplicationAttachmentModalBody{{$uniqueID}}"></div>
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
