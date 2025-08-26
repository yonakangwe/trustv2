<?php
  $uniqueID = sha1(time().uniqid());
?>
<?php if($editable): ?>
<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="<?php echo e(route('t14application.step1.index')); ?>" class="btn btn-info btn-sm"
                    title="Edit Application">
            <span class="fas fa-edit" aria-hidden="true"> </span>
        </a>
</div>
<?php endif; ?>

<?php if($paymentStatus && $approvalStatus): ?>
<form  action="<?php echo e(route('admin.response_letter.request_response_letter')); ?>" method="post">
  <input type="hidden" name="serviceTypeID" value="4">
  <input type="hidden" name="applicationID" value="<?php echo e($applicationID); ?>">
  <?php echo csrf_field(); ?>
  <input type="hidden" name="id" value="<?php echo e($id); ?>">
  <button class="btn btn-secondary btn-sm" title="Download Response Letter" type="submit">
      Reponse Letter
  </button>
</form>
<?php endif; ?>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_t14_application_progress.blade.php ENDPATH**/ ?>