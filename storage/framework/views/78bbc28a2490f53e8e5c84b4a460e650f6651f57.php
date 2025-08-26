<?php if(isset($trustReturnData)): ?>
<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('due') ? 'has-error' : ''); ?>">
        <label for="total returns" class="control-label col-md-6">Total Returns</label>
        <div class="col-md-12">
           <input type="hidden" name="id" value="<?php echo e($trustIncorporationID); ?>">
            <input class="form-control" name="due" type="number" id="due" value="<?php echo e($trustReturnData->due); ?>" required>
            <?php echo $errors->first('due', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('last_payment_date') ? 'has-error' : ''); ?>">
        <label for="lastPaymentDate" class="control-label col-md-6">Last Payment Date</label>
        <div class="col-md-12">
            <input class="form-control" name="last_payment_date" type="date" id="last_payment_date"  value="<?php echo e($trustReturnData->last_payment_date); ?>" required>
            <?php echo $errors->first('last_payment_date', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('description') ? 'has-error' : ''); ?>">
        <label for="lastPaymentDate" class="control-label col-md-6">Description</label>
        <div class="col-md-12">
            <input class="form-control" name="description" type="text" id="description" value="<?php echo e($trustReturnData->description); ?>" required>
            <?php echo $errors->first('description', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div>

<?php else: ?>

<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('due') ? 'has-error' : ''); ?>">
        <label for="total returns" class="control-label col-md-6">Total Returns</label>
        <div class="col-md-12">
           <input type="hidden" name="id" value="<?php echo e($trustIncorporationID); ?>">
            <input class="form-control" name="due" type="number" id="due" required>
            <?php echo $errors->first('due', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('last_payment_date') ? 'has-error' : ''); ?>">
        <label for="lastPaymentDate" class="control-label col-md-6">Last Payment Date</label>
        <div class="col-md-12">
            <input class="form-control" name="last_payment_date" type="date" id="last_payment_date" required>
            <?php echo $errors->first('last_payment_date', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="form-group <?php echo e($errors->has('description') ? 'has-error' : ''); ?>">
        <label for="lastPaymentDate" class="control-label col-md-6">Description</label>
        <div class="col-md-12">
            <input class="form-control" name="description" type="text" id="description" required>
            <?php echo $errors->first('description', '<p class="help-block">:message</p>'); ?>

        </div>
    </div>
  </div>
</div>



<?php endif; ?>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t11_applications/application_returns/form.blade.php ENDPATH**/ ?>