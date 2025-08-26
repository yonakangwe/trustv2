<?php $__env->startSection('breadcrumb'); ?>
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">  </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#"><?php echo e(Breadcrumbs::render('t11application.step1.edit')); ?></a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php
   $uniqueID = sha1(time().uniqid());
?>

<div class="row">
    <div class="col-md-2 tab-registration-menu hidden-xs">
       <?php echo $__env->make('applications.t15_applications.partials.left_navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
    <div class="card card-default">
          <div class="card-header">
            <h4 class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>
            &nbsp;Trust Returns

          </h4>
          </div>
        <div class="card-body">
          <?php if($calcData['dept']): ?>
            <p>Previous Due: <b><?php echo e(number_format($calcData['dept'])); ?>/=</b> </p>
          <?php endif; ?>

          <p>Payment Of Returns From :<b><?php echo e(substr($calcData['start_date'],0,10)); ?></b>  To  :<b><?php echo e($calcData['end_date']); ?></b></p>
          <p>Total Fee : <b><?php echo e(number_format($calcData['fee'])); ?>/=</b> </p>
          <br>
          <p>Current Payment Date : <b><?php echo e(date('Y-m-d')); ?></b> </p>
          <p>Total Number of Trustees : <b><?php echo e(count($trustIncorporation->trustees->whereNotIn('status',['REMOVED','RESIGNED']))); ?></b> </p>
       
          <p>Number of Exceeded Months: <b><?php echo e($calcData['total_months_penalty']); ?></b> </p>
          <p>Penalty : <b><?php echo e(number_format($calcData['penalty'])); ?>/=</b></p>
          <?php if($calcData['dept']): ?>
            <h4>Total Bill(Total Fee + Penalty + Previous Due) = <b><?php echo e(number_format($calcData['total_bill'])); ?>/=</b> </h4>
          <?php else: ?>
             <h4>Total Bill(Total Fee + Penalty) = <b><?php echo e(number_format($calcData['total_bill'])); ?>/=</b> </h4>
          <?php endif; ?>

          <p>(Please download the below FormT1.5, Sign them and upload)</p>
          <p>Form T1.5 <a href="<?php echo e(route('t15application.step1.get_form_t15',$trustIncorporation->id)); ?>" target="_blank"> Download Here</a></p>

         <form id="t15_application_form<?php echo e($uniqueID); ?>" method="POST" action="<?php echo e(route('t15application.step1.store')); ?>" enctype="multipart/form-data">
           <?php echo csrf_field(); ?>
           <?php echo $__env->make('applications.t15_applications.step1.form',[
                                      'trustIncorporation' =>$trustIncorporation,
                                      'calcData' => $calcData
                               ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="card-footer">
         <div class="row">
             <div class="col-md-4">
                <a href ="<?php echo e(route('t15application.application.index')); ?>" class="btn btn-block btn-default"><i class="fa fa-angle-double-left"></i>|Go Back</a>
             </div>
           <div class="col-md-4"></div>
           <div class="col-md-4">
               <button type="submit" class="btn btn-block btn-primary">Save & Request Control Number<i class="fa fa-angle-double-right"></i> </button>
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

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t15_applications/step1/edit.blade.php ENDPATH**/ ?>