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
              data-target="#viewT14NotificationDeathDetailsModal{{$id.'-'.$uniqueID}}"
              data-toggle="modal"
              data-whatever="@mdo"
              onclick="view_incorporation_details_modal{{$id.'_'.$uniqueID}}()"
              title="View Application Details">
      <span class="fa fa-list" aria-hidden="true"> </span>
  </a>
  @if($applicationStatus)
   <!-- show response letter -->
  @endif

  @if($unhide)
    <a href="#" class="btn btn-primary btn-sm"
                  data-target="#sendT14NotificationDeathDetailsModal{{$id.'-'.$uniqueID}}"
                  data-toggle="modal"
                  data-whatever="@mdo"
                  onclick="send_incorporation_application_details_modal{{$id.'_'.$uniqueID}}()"
                  title="Send To">
           <span class="fa fa-paper-plane" aria-hidden="true"></span>
      </a>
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
         $('#viewT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");
         let request = $.post("{{ route('admin.t14_notification_death_detail.index')}}",{
                                                                   'id':'{{$id}}'
                                                                   ,'_token':'{{csrf_token()}}'
                                                                 });
            request.done(function (e) {
              $('#viewT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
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
                    $('#viewT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


    function approve_incorporation_details_modal{{$id.'_'.$uniqueID}}() {

         let request = $.post("{{ route('admin.t14_notification_death_action.approve')}}",{
                                                                   'id':'{{$id}}'
                                                                   ,'_token':'{{csrf_token()}}'
                                                                 });
            request.done(function (e) {
              if(!e.error){
                   toastr.success(e.messages[0]);
                   window.location = "{{ route('admin.t14_notification_death_progress.index') }}";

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
         $('#sendT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}').html("<div class='loader'>Loading...</div>");

            let request =  $.post("{{ route('admin.t14_notification_death_action.send_view')}}",{
                                                                      'id':'{{$id}}'
                                                                      ,'_token':'{{csrf_token()}}'
                                                                    });
            request.done(function (e) {
              $('#sendT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}').html(e);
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
                    $('#sendT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


</script>

<div class="modal fade" id="viewT14NotificationDeathDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="viewT14NotificationDeathDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Details of {{ $name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="viewT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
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


<div class="modal fade" id="sendT14NotificationDeathDetailsModal{{$id.'-'.$uniqueID}}" tabindex="-1" role="dialog" aria-labelledby="sendT14NotificationDeathDetailsModal{{$id.'-'.$uniqueID}}Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="sendT14NotificationDeathDetailsModalTitle{{$id.'-'.$uniqueID}}Label">Actions</h4>
        <span style="text-align:left;" id="viewLoadingStatus{{$id}}"></span>
        <button type="button" id="update_t17_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t17_details_index{{$id.'_'.$uniqueID}}()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="sendT14NotificationDeathDetailsModalBody{{$id.'-'.$uniqueID}}"></div>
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
    