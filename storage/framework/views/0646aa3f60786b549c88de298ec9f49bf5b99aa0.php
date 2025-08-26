<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <dt><?php echo e(trans('t17_applications.application_id')); ?></dt>
          <dd><?php echo e($t17Application->application_id); ?></dd>

          <dt><?php echo e(trans('t17_applications.form_change')); ?></dt>
          <dd><?php echo e($t17Application->form_change); ?></dd>

          <dt><?php echo e(trans('t17_applications.effect_change')); ?></dt>
          <dd><?php echo e($t17Application->effect_change); ?></dd>



          <dt><?php echo e(trans('t17_applications.date_change')); ?></dt>
          <dd><?php echo e($t17Application->date_change); ?></dd>

          <dt><?php echo e(trans('t17_applications.formt17_attachment')); ?></dt>
          <dd><a href="<?php echo e(asset($t17Application->formt17_attachment)); ?>">Download Form T1.7</a> </dd>
          <dt><?php echo e(trans('t17_applications.letter_attachment')); ?></dt>
          <dd><a href="<?php echo e(asset($t17Application->letter_attachment)); ?>">Download Letter Attachment</a> </dd>
          <?php if(isset($t17Application->constitution_attachment)): ?>
          <dt>Constitution attachment</dt>
          <dd><a href="<?php echo e(asset($t17Application->constitution_attachment)); ?>">Download Constitution</a> </dd>
          <?php endif; ?>



        </dl>
    </div>
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t17_applications/application_details/partials/t17_application.blade.php ENDPATH**/ ?>