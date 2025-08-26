<?php $__env->startSection('breadcrumb'); ?>
<div class="row mb-2">
    <div class="col-sm-6">
      <h4 class="m-0 text-dark"></h4>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
   $uniqueID = sha1(time().uniqid());
?>

<div class="callout callout-info">
  <h4><i class="fas fa-info"></i> TI.4 Notification of Death of Trustee </h4>
  <p>Note : Please provide valid notification details of death.</p>
</div>



<script>
function requestControlNumber<?php echo e($uniqueID); ?>() {
     $('#request-control-number<?php echo e($uniqueID); ?>').html("<div class='loader'>Loading...</div>");
     let request = $.post("<?php echo e(route('t14notification_death.step2.request_control_number')); ?>",{
                                                        't14NotificationDeathID':'<?php echo e($t14NotificationDeathID); ?>'
                                                        ,_token:"<?php echo e(csrf_token()); ?>"
                                                      });
      request.done(function (e) {
        $('#request-control-number<?php echo e($uniqueID); ?>').html(e);

    })
    request.fail(function(jqXHR, exception){
      var msg = '';
      if (jqXHR.status === 0) {
          msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
      }else if (jqXHR.status == 401) {
          msg = '<span style="color:red;"><b>Unauthorized.[401] Refresh page</b></span>';
      }else if (jqXHR.status == 403) {
          msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)] Refresh page</b></span>';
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
      $('#request-control-number<?php echo e($uniqueID); ?>').html(msg);
    });//fail

    request.always(function(jqXHR){
      //always do something on fail or success
    });
}
</script>

<div class="row">
  <div class="col-md-2 tab-registration-menu hidden-xs">
      <?php echo $__env->make('applications.t14_notification_death.partials.left_navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
    <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
      <?php if(Session::has('success_message')): ?>

       <?php endif; ?>

       <?php if($errors->any()): ?>
             <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
             <div class="alert alert-danger">
                 <i class=" fas fa-fw fa-times" aria-hidden="true"></i>
                 <?php echo $error; ?>

                 <button type="button" class="close" data-dismiss="alert" aria-label="close">
                     <span aria-hidden="true">&times;</span>
                 </button>

             </div>
             <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
       <?php endif; ?>
      <div class="callout callout-info">
           <h4><i class="fas fa-info"></i> Note:Payment for Notification of Death (fee 50,000/= Tsh) + Penalty if applicable</h4>
           <p>Please request control number by clicking the button below, &nbsp;<span style="color:red;">Control Number expires within 7 days</span></p>
           <p>Once you have paid refresh the page,then complete the appication,for further assistance contact RITA office.</p>

       </div>
     <div class="card card-default">
          <div class="card-header">
           <div class="d-flex align-items-center">

              <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Request Control Number</h4>
                <?php if(count($invoices) != 0): ?>

                <?php else: ?>
                <div class="ml-auto">
                   <div class="btn-group btn-group-sm float-right" role="group">
                      <a href="#"
                         class="btn btn-success"
                           onclick="requestControlNumber<?php echo e($uniqueID); ?>()"
                           title="Control Number"
                           style="text-decoration: none">
                            Request Control Number
                        </a>
                  </div>
                </div>
                <?php endif; ?>


            </div>
      </div>

     <div class="card-body">
       <div id="request-control-number<?php echo e($uniqueID); ?>">
       <?php if(count($invoices) == 0): ?>
             <div class="panel-body text-center">
                 <h4>No request available</h4>
             </div>
       <?php else: ?>
          <div class="table-responsive">
              <table class="table table-bordered table-striped" id="datatable<?php echo e($uniqueID); ?>">
              <thead>
                <tr>
                  <th>s/no</th>
                  <th>Bill ID</th>
                  <th>Control Number</th>
                  <th>Bill Amount</th>
                  <th>Paid Amount</th>
                  <th>Receipt Number</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                  <th><?php echo e(++$index); ?></th>
                  <th><?php echo e($invoice->bill_id); ?> </th>
                  <th><?php echo e($invoice->control_number); ?></th>
                  <th><?php echo e($invoice->bill_amount); ?> </th>
                  <th><?php echo e($invoice->paid_amount); ?> </th>
                  <th><?php echo e($invoice->payment_receipt); ?></th>
                  <th>
                    <?php if($invoice->payment_status): ?>
                       <span class="badge bg-success">PAID</span>
                    <?php else: ?>
                       <span class="badge bg-danger">NOT PAID</span>
                    <?php endif; ?>

                  </th>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </tbody>
              </table>
          </div>
        </div>

       <div class="card-footer"></div>
           <div class="row">
             <div class="col-md-4">
                <a  href="<?php echo e(route('t14notification_death.step1.edit',['applicationID' => $applicationID])); ?>" class="btn btn-block btn-default">|<i class="fa fa-angle-double-left"></i>|Go Back </a>
             </div>
             <div class="col-md-4"></div>

             <div class="col-md-4">
                <a  href="<?php echo e(route('t14notification_death.step3.edit',['applicationID' => $applicationID])); ?>" class="btn btn-block btn-default">|<i class="fa fa-angle-double-right"></i>|Continue </a>
             </div>

           </div>

       <?php endif; ?>
     </div>
  </div>
 </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t14_notification_death/step2/index.blade.php ENDPATH**/ ?>