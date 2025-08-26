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
   
   </script>
   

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
    <?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_comment.blade.php ENDPATH**/ ?>