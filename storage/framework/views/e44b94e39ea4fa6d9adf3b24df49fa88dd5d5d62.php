<?php
   $uniqueID = sha1(time().uniqid());
?>
<br>
<br>
<div class="row justify-content-center">
<div class="col-md-12">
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
                <th>Application ID</th>
                <th>TrustName</th>
                <th>Form T1.5</th>
                <th>Returns Fee</th>
                <th>Penalty Fee</th>
                <th>Total Bill</th>
                <th>Paid Amount</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Control Number</th>
                <th>Receipt</th>
                <th>Payment Status</th>


              </tr>
          </thead>

        </table>
      <?php endif; ?>
      </div>
       <!-- end card body-->
  </div>
  <!-- col -->
</div>
<!-- row -->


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
    "searching": true,
    "ordering": true,
    "info": true,
    "autoWidth": true,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],

    ajax: {
      url:"<?php echo route('admin.t15_application_progress.all.data'); ?>",
    },
    columns: [
      {data: 'application_id', name: 'application_id'},
      {data: 'title', name: 'title'},
      {data: 'formt15_attachment', name: 'formt15_attachment'},
      {data: 'fee', name: 'fee'},
      {data: 'penalty', name: 'penalty'},
      {data: 'total_bill_amt', name: 'total_bill_amt'},
      {data: 'paid_amount', name: 'paid_amount'},
      {data: 'start_date', name: 'start_date'},
      {data: 'end_date', name: 'end_date'},
      {data: 'control_number', name: 'control_number'},
      {data: 'payment_receipt', name: 'payment_receipt'},
      {data: 'payment_status', name: 'payment_status'}
    ]
});
</script>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/t15_applications/application_progress/partials/all.blade.php ENDPATH**/ ?>