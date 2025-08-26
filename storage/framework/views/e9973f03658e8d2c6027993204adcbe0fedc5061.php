<div class="list-group">

  <?php if($steps['step1']): ?>
   <a href="<?php echo e(route('t14notification_death.step1.edit',['applicationID' => $applicationID])); ?>" class="list-group-item <?php echo e(active('t14notification_death.step1.edit')); ?>">
       <i class="fas fa-check" style="color:#247FB7"></i>  Death Details
   </a>
   <?php else: ?>
   <a href="#" class="list-group-item" style="color:#000000;">
      Death Details
   </a>
   <?php endif; ?>


    <?php if($steps['step2']): ?>
     <a href="<?php echo e(route('t14notification_death.step2.index',['applicationID' => $applicationID])); ?>" class="list-group-item <?php echo e(active('t14notification_death.step2.index')); ?>">
         <i class="fas fa-check" style="color:#247FB7"></i>  Payments
     </a>
     <?php else: ?>
     <a href="#" class="list-group-item" style="color:#000000;">
      Payments
     </a>
     <?php endif; ?>



    <?php if($steps['step3']): ?>
     <a href="<?php echo e(route('t14notification_death.step3.edit',['applicationID' => $applicationID])); ?>" class="list-group-item <?php echo e(active('t14notification_death.step3.edit')); ?>">
         <i class="fas fa-check" style="color:#247FB7"></i>  Declarations
     </a>
     <?php else: ?>
     <a href="#" class="list-group-item" style="color:#000000;">
      Declarations
     </a>
     <?php endif; ?>

</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t14_notification_death/partials/left_navbar.blade.php ENDPATH**/ ?>