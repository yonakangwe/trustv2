<!-- card body-->
<div class="card-body">
<?php if($all_admin_users_with_all_their_roles == 0): ?>
      <div class="panel-body text-center">
          <h4><?php echo e(trans('users.none_available')); ?></h4>
      </div>
<?php endif; ?>
    <form method="POST" id="search-form-admn" class="form-horizontal" role="form">
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
              <label for="name">Name of Trustees</label>
              <input type="text" class="form-control" name="aname" placeholder="">
          </div>
        </div>
        <div class="col-md-3">
          <div class="form-group">
              <label for="email">Email</label>
              <input type="text" class="form-control" name="aemail"  placeholder="">
          </div>
        </div>

        <div class="col-md-3">
          <div class="form-group">
              <label for="created_at">Created Date</label>
              <input type="date" class="form-control" name="acreated_at"  placeholder="">
          </div>
        </div>
        <div class="col-md-3">
            <label for="">&nbsp;</label>
           <button type="submit" class="form-control btn btn-primary">Search</button>
        </div>
      </div>

    </form>
     <br>
     <table id="datatable-admn"  class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name of Trustees</th>
                <th>Phone Number</th>
                <th><?php echo e(trans('users.email')); ?></th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
     </table>

    </div>
  <!-- card body-->
  </div>
  <!-- card -->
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
var _datatable_admn = $('#datatable-admn').DataTable({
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
    dom: 'Blfrtip',
        buttons: [{
                extend: 'pdf',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            },{
                extend: 'copy',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            }
            ,{
                extend: 'excel',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            }
            ,{
                extend: 'print',
                exportOptions: {
                    columns: [ 0,1, 2]
                }
            }
        ],
    ajax: {

      url:'<?php echo route('admin.user.administration_user_data'); ?>',

      data: function (data) {
                data.name = $('input[name=aname]').val();
                data.email = $('input[name=aemail]').val();
                data.created_at = $('input[name=acreated_at]').val();
            }
    },
    columns: [
        {data: 'name', name: 'name'},
        {data: 'phone_number', name: 'phone_number'},
        {data: 'email', name: 'email'},
        {data:'role', orderable: false, searchable: false},
        {data: 'action', orderable: false, searchable: false}
    ]
});

$('#search-form-admn').on('submit', function(e) {
    _datatable_admn.draw();
        e.preventDefault();
    });
</script>
<?php /**PATH /Users/kangwe/github/trustv2/resources/views/admin/users/partials/system_admin_view.blade.php ENDPATH**/ ?>