<?php
  $uniqueID = sha1(time().uniqid());
?>


<?php $__env->startSection('breadcrumb'); ?>
    <div class="row mb-2">
        <div class="col-sm-6">
        <h1 class="m-0 text-dark">  </h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Application Progress</a></li>
        </ol>
        </div><!-- /.col -->
    </div><!-- /.row -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="callout callout-info">
    <h4><i class="fas fa-info"></i> TI.7 Notification of Change of Trust </h4>
  </div>
  
<div class="row justify-content-center">
<div class="col-md-12">
    <div class="card card-default">
        <!-- card-header -->
        <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Notification for change of Trusts</h4>
        </div>
        <div class="card-body">
          <nav>
               <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <a class="nav-item nav-link active text-dark" id="nav-view-pending-application-requests-tab<?php echo e($uniqueID); ?>" data-toggle="tab" href="#nav-view-pending-application-requests<?php echo e($uniqueID); ?>" role="tab" aria-controls="nav-view-pending-application-requests<?php echo e($uniqueID); ?>" aria-selected="true"><span class="tab-title">Pending Application Requests  &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-on-going-application-requests<?php echo e($uniqueID); ?>-tab" data-toggle="tab" href="#nav-view-on-going-application-requests<?php echo e($uniqueID); ?>" role="tab" aria-controls="nav-view-on-going-application-requests<?php echo e($uniqueID); ?>" aria-selected="false" ><span>In Progress Application Requests &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-completed-application-requests<?php echo e($uniqueID); ?>-tab" data-toggle="tab" href="#nav-view-completed-application-requests<?php echo e($uniqueID); ?>" role="tab" aria-controls="nav-view-completed-application-requests<?php echo e($uniqueID); ?>" aria-selected="false" ><span>Completed Application Requests &nbsp;<i class="fas fa-angle-right"></i></span></a>

              </div>
           </nav>

           <div class="tab-content" id="nav-tabContent">
               <div  class="tab-pane fade show active" id="nav-view-pending-application-requests<?php echo e($uniqueID); ?>" role="tabpanel" aria-labelledby="nav-view-all-pending-application-requests-tab<?php echo e($uniqueID); ?>">
                   <div id="viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>"></div>
               </div>
               <div class="tab-pane fade show" id="nav-view-on-going-application-requests<?php echo e($uniqueID); ?>" role="tabpanel" aria-labelledby="nav-view-on-going-application-requests<?php echo e($uniqueID); ?>-tab">
                  <div id="viewAllIncorporationOngoingApplicationRequestsTab<?php echo e($uniqueID); ?>"></div>
               </div>
               <div class="tab-pane fade show" id="nav-view-completed-application-requests<?php echo e($uniqueID); ?>" role="tabpanel" aria-labelledby="nav-view-completed-application-requests<?php echo e($uniqueID); ?>-tab">
                  <div id="viewAllIncorporationCompletedApplicationRequestsTab<?php echo e($uniqueID); ?>"></div>
               </div>


           </div>
        </div>
    </div>
   </div>
   <!-- col -->
</div>
<!-- row -->

<?php $__env->startSection('js'); ?>
<script>
  (function() {
      $('#viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
      let request =$.get("<?php echo e(route('admin.t17_application_progress.pending.index')); ?>");

      request.done(function (e) {
          $('#viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>').html(e);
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
           $('#viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  })();

  $('#nav-tab a[href="#nav-view-pending-application-requests<?php echo e($uniqueID); ?>').on('click', function (e) {
      e.preventDefault();
      $('#viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
      let request = $.get("<?php echo e(route('admin.t17_application_progress.pending.index')); ?>");
      request.done(function (e) {
          $('#viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>').html(e);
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
           $('#viewAllApplicationPendingApplicationRequestTab<?php echo e($uniqueID); ?>').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  });

  $('#nav-tab a[href="#nav-view-on-going-application-requests<?php echo e($uniqueID); ?>').on('click', function (e) {
             e.preventDefault();
                $('#viewAllIncorporationOngoingApplicationRequestsTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
                let request = $.get("<?php echo e(route('admin.t17_application_progress.onprogress.index')); ?>");

                request.done(function (e) {
                    $('#viewAllIncorporationOngoingApplicationRequestsTab<?php echo e($uniqueID); ?>').html(e);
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
                       $('#viewAllIncorporationOngoingApplicationRequestsTab<?php echo e($uniqueID); ?>').html(msg);

                });//fail

                request.always(function(jqXHR){
                    //always do something on fail or success
                });
             });


       $('#nav-tab a[href="#nav-view-completed-application-requests<?php echo e($uniqueID); ?>').on('click', function (e) {
                  e.preventDefault();
                     $('#viewAllIncorporationCompletedApplicationRequestsTab<?php echo e($uniqueID); ?>').html('<div class="loader"></div>');
                     let request = $.get("<?php echo e(route('admin.t17_application_progress.completed.index')); ?>");

                     request.done(function (e) {
                         $('#viewAllIncorporationCompletedApplicationRequestsTab<?php echo e($uniqueID); ?>').html(e);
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
                            $('#viewAllIncorporationCompletedApplicationRequestsTab<?php echo e($uniqueID); ?>').html(msg);

                     });//fail

                     request.always(function(jqXHR){
                         //always do something on fail or success
                     });
                  });


</script>

<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t17_applications/application_progress/index.blade.php ENDPATH**/ ?>