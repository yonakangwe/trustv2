<?php
$uniqueID = sha1(time().uniqid());
?>
<!-- <?php if($payment_status): ?>
<div class="btn-group btn-group-xs pull-right" role="group">
      <form  action="<?php echo e(route('admin.response_letter.request_response_letter')); ?>" method="post">
        <input type="hidden" name="serviceTypeID" value="<?php echo e($serviceTypeID); ?>">
        <input type="hidden" name="applicationID" value="<?php echo e($applicationID); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <button class="btn btn-primary btn-sm" title="Download Response Letter" type="submit">
            Reponse Letter
        </button>
      </form>
  </div>
<?php endif; ?> -->


<?php if($payment_status): ?>
<div class="btn-group btn-group-xs pull-right" role="group">
      <form  action="<?php echo e(route('admin.response_letter.request_response_letter')); ?>" method="post">
        <input type="hidden" name="serviceTypeID" value="51">
        <input type="hidden" name="applicationID" value="<?php echo e($applicationID); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <button class="btn btn-primary btn-sm" title="Download Receipt" type="submit">
            Receipt
        </button>
      </form>

      <form  action="<?php echo e(route('admin.response_letter.request_response_letter')); ?>" method="post">
        <input type="hidden" name="serviceTypeID" value="5">
        <input type="hidden" name="applicationID" value="<?php echo e($applicationID); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <button class="btn btn-secondary btn-sm" title="Download Response Letter" type="submit">
            Reponse Letter
        </button>
      </form>
  </div>
<?php endif; ?>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_t15_application_progress.blade.php ENDPATH**/ ?>