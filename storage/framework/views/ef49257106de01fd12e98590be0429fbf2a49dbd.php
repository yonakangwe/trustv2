<div class="row">
  <div class="col-md-8">
    <div class="form-group <?php echo e($errors->has('trustee_id') ? 'has-error' : ''); ?>">
        <label for="trustee_id" class="control-label">Select Trustee<span style="color:red;">***</span></label>
            <select class="form-control select2bs4" id="trustee_id" name="trustee_id">
            	    <option value="" style="display: none;" <?php echo e(old('trustee_id', optional($t14NotificationDeath)->trustee_id ?: '') == '' ? 'selected' : ''); ?> disabled selected>Choose trustee</option>
            	<?php $__currentLoopData = $trustees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $trustee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    			    <option value="<?php echo e($trustee->id); ?>" <?php echo e(old('trustee_id', optional($t14NotificationDeath)->trustee_id) == $trustee->id ? 'selected' : ''); ?>>
    			    	<?php echo e($trustee->first_name); ?> &nbsp; <?php echo e($trustee->last_name); ?>

    			    </option>
    			    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php echo $errors->first('trustee_id', '<p class="help-block">:message</p>'); ?>

    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="form-group <?php echo e($errors->has('date_of_death') ? 'has-error' : ''); ?>">
        <label for="date_of_death" class="control-label">Date of Death<span style="color:red;">***</span></label>
            <input class="form-control" name="date_of_death" type="date" id="date_of_death" value="<?php echo e(old('date_of_death', optional($t14NotificationDeath)->date_of_death)); ?>"  required="true" placeholder="">
            <?php echo $errors->first('date_of_death', '<p class="help-block">:message</p>'); ?>

    </div>
  </div>
</div>

<?php if(optional($t14NotificationDeath)->death_attachment): ?>
  <div class="row">
    <div class="col-md-8">
      <div class="form-group <?php echo e($errors->has('death_attachment') ? 'has-error' : ''); ?>">
          <label for="death_attachment" class="control-label">Please attach certificate of death/burial permit<span style="color:red;">***</span></label>
              <input class="form-control" name="death_attachment" type="file" id="death_attachment" value="<?php echo e(old('death_attachment', optional($t14NotificationDeath)->death_attachment)); ?>" placeholder="<?php echo e(trans('consent_land_applications.death_attachment__placeholder')); ?>">
              <?php echo $errors->first('death_attachment', '<p class="help-block">:message</p>'); ?>

              <label for="death_attachments" class="col-sm-6 col-form-label"> <a
                      href="/<?php echo e(optional($t14NotificationDeath)->death_attachment); ?>">Preview/Download attached document</a> </label>
            
      </div>
    </div>
  </div>
<?php else: ?>
  <div class="row">
    <div class="col-md-8">
      <div class="form-group <?php echo e($errors->has('death_attachment') ? 'has-error' : ''); ?>">
          <label for="death_attachment" class="control-label">Please attach certificate of death/burial permit<span style="color:red;">***(pdf)</span></label>
              <input class="form-control" name="death_attachment" type="file" id="death_attachment" value="<?php echo e(old('death_attachment', optional($t14NotificationDeath)->death_attachment)); ?>"  required="true" placeholder="<?php echo e(trans('consent_land_applications.death_attachment__placeholder')); ?>">
              <?php echo $errors->first('death_attachment', '<p class="help-block">:message</p>'); ?>

            <label for="death_attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No file</span> </label>

      </div>
    </div>
  </div>
<?php endif; ?>


<?php $__env->startPush('script'); ?>
<script src="<?php echo e(asset('admin-lte/plugins/select2/js/select2.full.min.js')); ?>"></script>
<script>
$(function () {
    //Initialize Select2 Elements
    $('.select2bs4').select2({
    theme: 'bootstrap4'
    })
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t14_notification_death/step1/form.blade.php ENDPATH**/ ?>