<?php
$uniqueID = sha1(time().uniqid());
?>

<div class="btn-group btn-group-xs pull-right" role="group">
     <a href="#" class="btn btn-warning btn-sm"
            data-target="#viewCommentsModal{{$id.'-'.$uniqueID}}"
            data-toggle="modal"
            data-whatever="@mdo"
            onclick="comment_incorporation_details_modal{{$id.'_'.$uniqueID}}()"
            title="View Comment Details"><span>Comments </span>
        </a>

        <a href="#" class="btn btn-info btn-sm"
                    data-target="#viewIncorporationDetailsModal{{$id.'-'.$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="view_incorporation_details_modal{{$id.'_'.$uniqueID}}()"
                    title="View Incorporation Details">
            <span class="fa fa-list" aria-hidden="true"> </span>
        </a>

    @if($applicationStatus)
     <!-- show response letter -->
    @endif

    @if($unhide)
        <a href="#" class="btn btn-primary btn-sm"
                    data-target="#sendIncorporationDetailsModal{{$id.'-'.$uniqueID}}"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="send_incorporation_application_details_modal{{$id.'_'.$uniqueID}}()"
                    title="Send To">
             <span class="fa fa-paper-plane" aria-hidden="true"></span>
        </a>
        @hasanyrole('Officer')
                <a href="#" class="btn btn-danger btn-sm"
                            data-target="#addReturnsModal{{$id.'-'.$uniqueID}}"
                            data-toggle="modal"
                            data-whatever="@mdo"
                            onclick="add_returns_modal{{$id.'_'.$uniqueID}}()"
                            title="Returns">Returns</a>
        @endhasanyrole
        @hasanyrole('Manager|Director')
              <a href="#" class="btn btn-success btn-sm"
                          onclick="approve_incorporation_details_modal{{$id.'_'.$uniqueID}}()"
                          title="Approve Application">
                  <span class="fas fa-check" aria-hidden="true"> </span>
              </a>
         @endhasanyrole
    @endif
</div>


<script>
 function comment_incorporation_details_modal{{$id.'_'.$uniqueID}}() {
         $('#viewCommentsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");
         let request = $.post("{{ route('admin.application.comment')}}",{
                                                                   'service_id':'{{ $serviceID }}',
                                                                   'service_type_id':'{{ $serviceTypeID }}',
                                                                   '_token':'{{csrf_token()}}'
                                                                 });
            request.done(function (e) {
              $('#viewCommentsModalBody{{$id.'-'.$uniqueID}}').html(e);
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
                    $('#viewCommentsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }

    function view_incorporation_details_modal{{$id.'_'.$uniqueID}}() {
         $('#viewIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");
         let request = $.post("{{ route('admin.t11_application_detail.index')}}",{
                                                                   'id':'{{$id}}'
                                                                   ,'_token':'{{csrf_token()}}'
                                                                 });
            request.done(function (e) {
              $('#viewIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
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
                    $('#viewIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


    function approve_incorporation_details_modal{{$id.'_'.$uniqueID}}() {

         let request = $.post("{{ route('admin.t11_application_action.approve')}}",{
                                                                   'id':'{{$id}}'
                                                                   ,'_token':'{{csrf_token()}}'
                                                                 });
            request.done(function (e) {
              if(!e.error){
                   toastr.success(e.messages[0]);
                   window.location = "{{ route('admin.t11_application_progress.index') }}";

              }else{
                  for(var i = 0; i < (e.messages).length; i++){
                    toastr.error(e.messages[i]);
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
                      toastr.error(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


    function send_incorporation_application_details_modal{{$id.'_'.$uniqueID}}() {
         $('#sendIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");

            let request =  $.post("{{ route('admin.t11_application_action.send_view')}}",{
                                                                      'id':'{{$id}}'
                                                                      ,'_token':'{{csrf_token()}}'
                                                                    });
            request.done(function (e) {
              $('#sendIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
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
                    $('#sendIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
            }

        function add_returns_modal{{$id.'_'.$uniqueID}}() {
             $('#addReturnsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");

                let request =  $.post("{{ route('admin.t11_application_return.get_returns_view')}}",{
                                                                          'id':'{{$id}}'
                                                                          ,'_token':'{{csrf_token()}}'
                                                                        });
                request.done(function (e) {
                  $('#addReturnsModalBody{{$id.'-'.$uniqueID}}').html(e);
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
                        $('#addReturnsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                      });//fail

                        request.always(function(jqXHR){
                          //always do something on fail or success
                      });
                }


        $('#sendIncorporationDetailsModal{{$id.'-'.$uniqueID}}').on('hidden.bs.modal', function () {
            view_t11_details_index{{$id.'_'.$uniqueID}}();
        });


</script>

<div class="modal fade" id="viewIncorporationDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="viewIncorporationDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Details of {{ $name }} Incorporation</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="viewIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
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


<div class="modal fade"  id="deleteIncorporationDetailsModal{{$id.'-'.$uniqueID}}">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="deleteIncorporationDetailsModalTitle{{$id.'-'.$uniqueID}}">Are you sure you want delete?</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t11_details_index{{$id.'_'.$uniqueID}}()">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              {{ $name }}&nbsp;
              <div id="deleteIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" id="close-btn-{{$id.'-'.$uniqueID}}" data-dismiss="modal" onclick="view_t11_details_index{{$id.'_'.$uniqueID}}()">Close</button>
              <button type="button" class="btn btn-danger" id="delete-btn-{{$id.'-'.$uniqueID}}" onclick="delete_t11_details_modal{{$id.'_'.$uniqueID}}()">Delete</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
<!-- /.modal -->


<div class="modal fade" id="sendIncorporationDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="sendIncorporationDetailsModal{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="sendIncorporationDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Actions</h4>
        <span style="text-align:left;" id="viewLoadingStatus{{$id}}"></span>
        <button type="button" id="update_t11_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t11_details_index{{$id.'_'.$uniqueID}}()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="sendIncorporationDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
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


<div class="modal fade" id="addReturnsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="addReturnsModal{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="addReturnsModalTitle{{$id.'-'.$uniqueID}}Label">Trust Returns Due</h4>
        <span style="text-align:left;" id="viewLoadingStatus{{$id}}"></span>
        <button type="button" id="update_t11_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t11_details_index{{$id.'_'.$uniqueID}}()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="addReturnsModalBody{{$id.'-'.$uniqueID}}"></div>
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


<div class="modal fade" id="viewCommentsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails{{$id.'-'.$uniqueID}}Label">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="viewCommentsModalBodyTitle{{$id.'-'.$uniqueID}}Label">Comments: Please note that the highlighted green row indicates the current active location.</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
        <div id="viewCommentsModalBody{{$id.'-'.$uniqueID}}"></div>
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
    