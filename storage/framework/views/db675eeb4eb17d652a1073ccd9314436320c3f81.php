 

 <?php $__env->startSection('breadcrumb'); ?>
 <div class="row mb-2">
   <div class="col-sm-6">
     <h1 class="m-0 text-dark"> </h1>
   </div><!-- /.col -->
   <div class="col-sm-6">
     <ol class="breadcrumb float-sm-right">
       <li class="breadcrumb-item"><a href="#"></a></li>
     </ol>
   </div><!-- /.col -->
 </div><!-- /.row -->
 <?php $__env->stopSection(); ?>

 <?php $__env->startSection('content'); ?>
 <?php
  $uniqueID = sha1(time() . uniqid());
  ?>

  <div class="callout callout-info">
   <h4><i class="fas fa-info"></i> TI.4 Notification of Death of Trustee </h4>
    <p>Note : Please provide valid notification details of death.</p>
  </div>
  

  
 <div class="row">
   <div class="col-md-2 tab-registration-menu hidden-xs">
     <?php echo $__env->make('applications.t14_notification_death.partials.left_navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
   </div>
   <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
     <div class="card card-default">
       <div class="card-header">
         <h4 class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Declaration</h4>
       </div>
       <div class="card-body">
         <h6><input type="checkbox" style="width: 25px;height: 25px;" checked> &nbsp;I declare and verify that all information given above are correct and true to the best of my knowledge and anything that will be discovered to be contrary, I be subjected to the Legal Consequences according to the Laws of the Land.</h6><br>
         <form id="declaration_form<?php echo e($uniqueID); ?>">
           <input type="hidden" name="t14_notification_death_id" value="<?php echo e($t14NotificationDeathID); ?>">
       </div>
       <div class="card-footer">
         <div class="row">
           <div class="col-md-4">
             <a href="<?php echo e(route('t14notification_death.step2.index',['applicationID' => $applicationID])); ?>" class="btn btn-block btn-default"><i class="fa fa-angle-double-left"></i>Go Back|</a>
           </div>
           <div class="col-md-4"></div>
           <div class="col-md-4">
             <button type="submit" class="btn btn-block btn-primary">Submit Application|<i class="fa fa-angle-double-right"></i> </button>
           </div>
           </form>
         </div>
       </div>
     </div>
   </div>
 </div>

 <?php $__env->stopSection(); ?>

 <?php $__env->startSection('js'); ?>
 <script>
   if ($("#declaration_form<?php echo e($uniqueID); ?>").length > 0) {
     $("#declaration_form<?php echo e($uniqueID); ?>").validate({
       submitHandler: function(form) {
         $.ajax({
           url: "<?php echo e(route('t14notification_death.step3.update')); ?>",
           type: "POST",
           data: new FormData(document.getElementById('declaration_form<?php echo e($uniqueID); ?>')),
           dataType: 'JSON',
           contentType: false,
           cache: false,
           processData: false,
           success: function(response) {
             var msgs = "";
             if (!response.error) {
               toastr.success(response.messages[0]);
               window.location.href = "<?php echo e(route('t14notification_death.application.index')); ?>";
             } else {
               for (var i = 0; i < (response.messages).length; i++) {
                 toastr.error(response.messages[i]);
               }
             }
           }
         });
       }
     })
   }
 </script>
 <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t14_notification_death/step3/edit.blade.php ENDPATH**/ ?>