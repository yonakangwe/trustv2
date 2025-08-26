<?php
$uniqueID = sha1(time().uniqid());
?>

<div class="btn-group btn-group-xs pull-right" role="group">
 
    <a href="#" class="btn btn-warning btn-sm"
        data-target="#viewCommentsModal<?php echo e($id.'-'.$uniqueID); ?>"
        data-toggle="modal"
        data-whatever="@mdo"
        onclick="comment_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>()"
        title="View Comment Details"><span>Comments </span>
    </a>

  <a href="#" class="btn btn-info btn-sm"
              data-target="#viewT14NotificationDeathDetailsModal<?php echo e($id.'-'.$uniqueID); ?>"
              data-toggle="modal"
              data-whatever="@mdo"
              onclick="view_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>()"
              title="View Application Details">
      <span class="fa fa-list" aria-hidden="true"> </span>
  </a>
  <?php if($applicationStatus): ?>
   <!-- show response letter -->
  <?php endif; ?>

  <?php if($unhide): ?>
    <a href="#" class="btn btn-primary btn-sm"
                  data-target="#sendT14NotificationDeathDetailsModal<?php echo e($id.'-'.$uniqueID); ?>"
                  data-toggle="modal"
                  data-whatever="@mdo"
                  onclick="send_incorporation_application_details_modal<?php echo e($id.'_'.$uniqueID); ?>()"
                  title="Send To">
           <span class="fa fa-paper-plane" aria-hidden="true"></span>
      </a>
    <?php if(auth()->check() && auth()->user()->hasAnyRole('Manager|Director')): ?>
      <a href="#" class="btn btn-success btn-sm"
                  onclick="approve_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>()"
                  title="Approve Application">
          <span class="fas fa-check" aria-hidden="true"> </span>
      </a>
    <?php endif; ?>
  <?php endif; ?>
</div>


<script>

function comment_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>() {
         $('#viewCommentsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html("<div class='loader'>Loading...</div>");
         let request = $.post("<?php echo e(route('admin.application.comment')); ?>",{
                                                                   'service_id':'<?php echo e($serviceID); ?>',
                                                                   'service_type_id':'<?php echo e($serviceTypeID); ?>',
                                                                   '_token':'<?php echo e(csrf_token()); ?>'
                                                                 });
            request.done(function (e) {
              $('#viewCommentsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(e);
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
                    $('#viewCommentsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }

    function view_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>() {
         $('#viewT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html("<div class='loader'>Loading...</div>");
         let request = $.post("<?php echo e(route('admin.t14_notification_death_detail.index')); ?>",{
                                                                   'id':'<?php echo e($id); ?>'
                                                                   ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                 });
            request.done(function (e) {
              $('#viewT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(e);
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
                    $('#viewT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


    function approve_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>() {

         let request = $.post("<?php echo e(route('admin.t14_notification_death_action.approve')); ?>",{
                                                                   'id':'<?php echo e($id); ?>'
                                                                   ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                 });
            request.done(function (e) {
              if(!e.error){
                   toastr.success(e.messages[0]);
                   window.location = "<?php echo e(route('admin.t14_notification_death_progress.index')); ?>";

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


    function send_incorporation_application_details_modal<?php echo e($id.'_'.$uniqueID); ?>() {
         $('#sendT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html("<div class='loader'>Loading...</div>");

            let request =  $.post("<?php echo e(route('admin.t14_notification_death_action.send_view')); ?>",{
                                                                      'id':'<?php echo e($id); ?>'
                                                                      ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                    });
            request.done(function (e) {
              $('#sendT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(e);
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
                    $('#sendT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


</script>

<div class="modal fade" id="viewT14NotificationDeathDetailsModal<?php echo e($id.'-'.$uniqueID); ?>" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails<?php echo e($id.'-'.$uniqueID); ?>Label">
<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="viewT14NotificationDeathDetailsModalTitle<?php echo e($id.'-'.$uniqueID); ?>Label">Details of <?php echo e($name); ?> </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="viewT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
    </div>
    <div class="modal-footer justify-content-between">
         <strong>Copyright &copy; <?php echo e(date('Y')); ?> - <?php echo e(date('Y') + 1); ?> <a href="#">RITA Information System</a>.</strong> All rights reserved.
    </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<div class="modal fade" id="sendT14NotificationDeathDetailsModal<?php echo e($id.'-'.$uniqueID); ?>" tabindex="-1" role="dialog" aria-labelledby="sendT14NotificationDeathDetailsModal<?php echo e($id.'-'.$uniqueID); ?>Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="sendT14NotificationDeathDetailsModalTitle<?php echo e($id.'-'.$uniqueID); ?>Label">Actions</h4>
        <span style="text-align:left;" id="viewLoadingStatus<?php echo e($id); ?>"></span>
        <button type="button" id="update_t17_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t17_details_index<?php echo e($id.'_'.$uniqueID); ?>()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="sendT14NotificationDeathDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
    </div>
    <div class="modal-footer justify-content-between">
         <strong>Copyright &copy; <?php echo e(date('Y')); ?> - <?php echo e(date('Y') + 1); ?> <a href="#">RITA Information System</a>.</strong> All rights reserved.
    </div>
    </div>
    <!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<div class="modal fade" id="viewCommentsModal<?php echo e($id.'-'.$uniqueID); ?>" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails<?php echo e($id.'-'.$uniqueID); ?>Label">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="viewCommentsModalBodyTitle<?php echo e($id.'-'.$uniqueID); ?>Label">Comments: Please note that the highlighted green row indicates the current active location.</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
        <div id="viewCommentsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
        </div>
        <div class="modal-footer justify-content-between">
             <strong>Copyright &copy; <?php echo e(date('Y')); ?> - <?php echo e(date('Y') + 1); ?> <a href="#">RITA Information System</a>.</strong> All rights reserved.
        </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
    <?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_admin_t14_notification_death_progress.blade.php ENDPATH**/ ?>