<?php $__env->startSection('breadcrumb'); ?>
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">  </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#"></a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
<?php $__env->stopSection(); ?>
<?php
   $uniqueID = sha1(time().uniqid());
?>
<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-md-12">


  <div class="callout callout-info">
    <h4><i class="fas fa-info"></i>&nbsp; Note: Upon completion and approval of TI.2, proceed to complete the application by submitting TI.3.</h4>
  </div>

  <div class="card card-default">
   <!-- card-header -->
    <div class="card-header">
        <div class="d-flex align-items-center">
        <h3><i class="fas fa-info-circle blue"></i> &nbsp;Applications for Approval for Change of Body Name</h3>
            <div class="ml-auto">
                <a href="<?php echo e(route('t12application.step1.edit')); ?>" class="btn btn-success btn-sm pull-right"  title="Apply Now" style="text-decoration: none">Apply</a>
            </div>
        </div>
    </div>
     <!-- end card-header -->

<!-- card body-->
<div class="card-body">
  <?php if($trustApplicationProgress == 0): ?>
          <div class="panel-body text-center">
              <h4>No Application Available</h4>
          </div>
  <?php else: ?>
  <table id="datatable<?php echo e($uniqueID); ?>" class="table table-striped table-bordered" style="width:100%">
          <thead>
              <tr>
                  <th>Applicaton ID</th>
                  <th>New Proposed Title</th>
                  <th>Payment Status</th>
                  <th>Current Progress</th>
                  <th>Submitted Date</th>
                  <th>Verification</th>
                  <th>Application Status</th>
                  <th>Comments</th>
                  <th>Action</th>
              </tr>
          </thead>

        </table>
      <?php endif; ?>
      </div>
       <!-- end card body-->
    </div>
  <!-- card -->
  </div>
  <!-- col -->
</div>
<!-- row -->
<?php $__env->startSection('js'); ?>

<!-- DataTables -->
<script src="<?php echo e(asset('admin-lte/plugins/datatables/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')); ?>"></script>

<!-- Export Buttons -->
<script src="<?php echo e(asset('admin-lte/plugins/datatables-buttons/js/dataTables.buttons.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/datatables-buttons/js/buttons.flash.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/datatables-buttons/js/buttons.html5.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/datatables-buttons/js/buttons.print.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/jszip/jszip.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/pdfmake/pdfmake.min.js')); ?>"></script>
<script src="<?php echo e(asset('admin-lte/plugins/pdfmake/vfs_fonts.js')); ?>"></script>

<script>
var _datatable = $('#datatable<?php echo e($uniqueID); ?>').DataTable({
    "paging": true,
    "lengthChange": true,
    "searching": false,
    "ordering": true,
    "info": true,
    "autoWidth": true,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],

    ajax: {
      url:"<?php echo route('t12application.application.data'); ?>",
    },
    columns: [
        {data: 'application_id', name: 'application_id'},
        {data: 'proposed_title', name: 'proposed_title'},
        {data: 'payment_status', name: 'payment_status'},
        {data: 'progress', name: 'progress'},
        {data: 'submitted_date', name: 'submitted_date'},
        {data: 'status', name: 'status'},
        {data: 'application_request_status', name: 'application_request_status'},
        {data: 'comments', name: 'comments'},
        {data: 'action', orderable: false, searchable: false}
    ]
});
</script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/kangwe/github/trustv2/resources/views/applications/t12_applications/approval_change_name/index.blade.php ENDPATH**/ ?>