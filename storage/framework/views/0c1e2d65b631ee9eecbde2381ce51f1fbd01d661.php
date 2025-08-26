<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <h4><?php echo e(trans('consent_land_applications.application_id')); ?> Request ID</h4>
          <dd><?php echo e($consentApplication->application_id); ?></dd>

           <h5><b>Payment Receipt</b> : <?php echo e($invoice->payment_receipt); ?></h5>
           <h5><b>Bill Amount</b> : <?php echo e(number_format($invoice->bill_amount)); ?>/=</h5>
           <h5><b>Paid Amount</b> : <?php echo e(number_format($invoice->paid_amount)); ?>/=</h5>
           <h5><b>Payment Date</b> : <?php echo e($invoice->payment_date); ?> </h5>
           <h5><b>Phone Number</b>: <?php echo e($invoice->pay_phone); ?></h5>
          <h5> <b>Download <?php echo e(trans('consent_land_applications.attachment')); ?></b> :  <a href="<?php echo e(asset($consentApplication->attachment)); ?>">Download Letter Attachment</a></h5>

          <br>
          <h4><b>Land Details</b></h4>
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="datatable">
                <thead>
                    <tr>   
                      <th>Property Type</th>
                      <th>Description</th>
                      <th></th>
                    </tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $consentApplication->landDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $landDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td><?php echo e($landDetail->property_type); ?></td>
                    <td><?php echo e($landDetail->description); ?></td>
                    <td></td>
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>



        </dl>
    </div>
</div>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/consent_land_applications/application_details/partials/consent_land_application.blade.php ENDPATH**/ ?>