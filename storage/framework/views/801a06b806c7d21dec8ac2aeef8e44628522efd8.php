<form action="<?php echo e(route('admin.t11_application_return.update')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo $__env->make('admin.t11_applications.application_returns.form',[
                               'trustReturnData' => $trustReturnData,
                               'trustIncorporationID' => $trustIncorporationID
                        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
       <button type="submit" class="btn btn-block btn-primary">Update<i class="fa fa-angle-double-right"></i> </button>

</form>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t11_applications/application_returns/edit.blade.php ENDPATH**/ ?>