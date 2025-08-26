<?php
  $uniqueID = sha1(time().uniqid());
?>

<?php if($editable): ?>
<div class="btn-group btn-group-xs pull-right" role="group">
  <a href="<?php echo e(route('t14notification_death.step1.edit',['applicationID' => $applicationID])); ?>" class="btn btn-info btn-sm"
              title="Edit Application">
      <span class="fas fa-edit" aria-hidden="true"> </span>
  </a>
<?php endif; ?>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_t14_notification_death.blade.php ENDPATH**/ ?>