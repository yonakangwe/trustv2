<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <dt><?php echo e(trans('t14_applications.application_id')); ?> Reuqest ID</dt>
          <dd><?php echo e($t14Application->application_id); ?></dd>

          <dt>Form TI.4 </dt>
          <dd><a href="<?php echo e(asset($t14Application->formt14_attachment)); ?>">Download Form T1.4</a> </dd>
          <dt>Minutes of the meeting approving the change</dt>
          <dd><a href="<?php echo e(asset($t14Application->minute_attachment)); ?>">Download Minute</a> </dd>
        </dl>
    </div>
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t14_applications/application_details/partials/t14_application.blade.php ENDPATH**/ ?>