<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('formt15_attachment') ? 'has-error' : ''); ?>">
        <label for="formt15_attachment" class="control-label col-md-6">Form T1.5</label>
        <div class="col-md-6">
            <input class="form-control" name="formt15_attachment" type="file" id="formt15_attachment"required="true" >
            <input type="hidden" name="fee" value="<?php echo e($calcData['fee']); ?>">
            <input type="hidden" name="penalty" value="<?php echo e($calcData['penalty']); ?>">
            <input type="hidden" name="last_due" value="<?php echo e($calcData['dept']); ?>">
            <input type="hidden" name="total_bill_amt" value="<?php echo e($calcData['total_bill']); ?>">
            <input type="hidden" name="start_date" value="<?php echo e(substr($calcData['start_date'],0,10)); ?>">
            <input type="hidden" name="end_date" value="<?php echo e($calcData['end_date']); ?>">
            <input type="hidden" name="trust_incorporation_id" value="<?php echo e($trustIncorporation->id); ?>">
        </div>
    </div>
  </div>
</div>

<!-- <div class="row">
  <div class="col-md-12 ">
    <div class="form-group <?php echo e($errors->has('date_of_minute') ? 'has-error' : ''); ?>">
        <label for="date_of_minute" class="control-label col-md-6">Date of Minutes approving the change<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="date_of_minute" type="date" id="date_of_minute" value="" required="true" placeholder="">
            <?php echo $errors->first('date_of_minute', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div> -->
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t15_applications/step1/form.blade.php ENDPATH**/ ?>