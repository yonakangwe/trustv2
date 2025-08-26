<?php
  $uniqueID = sha1(time().uniqid());
?>
<?php if($editable): ?>
<div class="btn-group btn-group-xs pull-right" role="group">
        <a href="<?php echo e(route('t12application.step1.edit')); ?>" class="btn btn-info btn-sm"
                    title="Edit Application">
            <span class="fas fa-edit" aria-hidden="true"> </span>
        </a>
</div>
<?php endif; ?>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/includes/partials/_rita/actions_t12_application_progress.blade.php ENDPATH**/ ?>