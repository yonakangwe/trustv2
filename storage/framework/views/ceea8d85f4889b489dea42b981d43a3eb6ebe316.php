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
                    data-target="#viewIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="view_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>()"
                    title="View Incorporation Details">
            <span class="fa fa-list" aria-hidden="true"> </span>
        </a>

    <?php if($applicationStatus): ?>
     <!-- show response letter -->
    <?php endif; ?>

    <?php if($unhide): ?>
        <a href="#" class="btn btn-primary btn-sm"
                    data-target="#sendIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>"
                    data-toggle="modal"
                    data-whatever="@mdo"
                    onclick="send_incorporation_application_details_modal<?php echo e($id.'_'.$uniqueID); ?>()"
                    title="Send To">
             <span class="fa fa-paper-plane" aria-hidden="true"></span>
        </a>
        <?php if(auth()->check() && auth()->user()->hasAnyRole('Officer')): ?>
                <a href="#" class="btn btn-danger btn-sm"
                            data-target="#addReturnsModal<?php echo e($id.'-'.$uniqueID); ?>"
                            data-toggle="modal"
                            data-whatever="@mdo"
                            onclick="add_returns_modal<?php echo e($id.'_'.$uniqueID); ?>()"
                            title="Returns">Returns</a>
        <?php endif; ?>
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
         $('#viewIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html("<div class='loader'>Loading...</div>");
         let request = $.post("<?php echo e(route('admin.t11_application_detail.index')); ?>",{
                                                                   'id':'<?php echo e($id); ?>'
                                                                   ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                 });
            request.done(function (e) {
              $('#viewIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(e);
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
                    $('#viewIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
    }


    function approve_incorporation_details_modal<?php echo e($id.'_'.$uniqueID); ?>() {

         let request = $.post("<?php echo e(route('admin.t11_application_action.approve')); ?>",{
                                                                   'id':'<?php echo e($id); ?>'
                                                                   ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                 });
            request.done(function (e) {
              if(!e.error){
                   toastr.success(e.messages[0]);
                   window.location = "<?php echo e(route('admin.t11_application_progress.index')); ?>";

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
         $('#sendIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html("<div class='loader'>Loading...</div>");

            let request =  $.post("<?php echo e(route('admin.t11_application_action.send_view')); ?>",{
                                                                      'id':'<?php echo e($id); ?>'
                                                                      ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                    });
            request.done(function (e) {
              $('#sendIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(e);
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
                    $('#sendIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(msg);
                  });//fail

                    request.always(function(jqXHR){
                      //always do something on fail or success
                  });
            }

        function add_returns_modal<?php echo e($id.'_'.$uniqueID); ?>() {
             $('#addReturnsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html("<div class='loader'>Loading...</div>");

                let request =  $.post("<?php echo e(route('admin.t11_application_return.get_returns_view')); ?>",{
                                                                          'id':'<?php echo e($id); ?>'
                                                                          ,'_token':'<?php echo e(csrf_token()); ?>'
                                                                        });
                request.done(function (e) {
                  $('#addReturnsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(e);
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
                        $('#addReturnsModalBody<?php echo e($id.'-'.$uniqueID); ?>').html(msg);
                      });//fail

                        request.always(function(jqXHR){
                          //always do something on fail or success
                      });
                }


        $('#sendIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>').on('hidden.bs.modal', function () {
            view_t11_details_index<?php echo e($id.'_'.$uniqueID); ?>();
        });


</script>

<div class="modal fade" id="viewIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>" tabindex="-1" role="dialog" aria-labelledby="viewModelForPermissionDetails<?php echo e($id.'-'.$uniqueID); ?>Label">
<div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="viewIncorporationDetailsModalTitle<?php echo e($id.'-'.$uniqueID); ?>Label">Details of <?php echo e($name); ?> Incorporation</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="viewIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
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


<div class="modal fade"  id="deleteIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title" id="deleteIncorporationDetailsModalTitle<?php echo e($id.'-'.$uniqueID); ?>">Are you sure you want delete?</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t11_details_index<?php echo e($id.'_'.$uniqueID); ?>()">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <?php echo e($name); ?>&nbsp;
              <div id="deleteIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" id="close-btn-<?php echo e($id.'-'.$uniqueID); ?>" data-dismiss="modal" onclick="view_t11_details_index<?php echo e($id.'_'.$uniqueID); ?>()">Close</button>
              <button type="button" class="btn btn-danger" id="delete-btn-<?php echo e($id.'-'.$uniqueID); ?>" onclick="delete_t11_details_modal<?php echo e($id.'_'.$uniqueID); ?>()">Delete</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
<!-- /.modal -->


<div class="modal fade" id="sendIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>" tabindex="-1" role="dialog" aria-labelledby="sendIncorporationDetailsModal<?php echo e($id.'-'.$uniqueID); ?>Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="sendIncorporationDetailsModalTitle<?php echo e($id.'-'.$uniqueID); ?>Label">Actions</h4>
        <span style="text-align:left;" id="viewLoadingStatus<?php echo e($id); ?>"></span>
        <button type="button" id="update_t11_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t11_details_index<?php echo e($id.'_'.$uniqueID); ?>()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="sendIncorporationDetailsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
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


<div class="modal fade" id="addReturnsModal<?php echo e($id.'-'.$uniqueID); ?>" tabindex="-1" role="dialog" aria-labelledby="addReturnsModal<?php echo e($id.'-'.$uniqueID); ?>Label">
<div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title" id="addReturnsModalTitle<?php echo e($id.'-'.$uniqueID); ?>Label">Trust Returns Due</h4>
        <span style="text-align:left;" id="viewLoadingStatus<?php echo e($id); ?>"></span>
        <button type="button" id="update_t11_close_modal_btn" class="close" data-dismiss="modal" aria-label="Close" data-dismiss="modal" onclick="view_t11_details_index<?php echo e($id.'_'.$uniqueID); ?>()">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
    <div id="addReturnsModalBody<?php echo e($id.'-'.$uniqueID); ?>"></div>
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
    <?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_admin_t11_application_progress.blade.php ENDPATH**/ ?>