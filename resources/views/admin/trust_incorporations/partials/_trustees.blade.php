<?php
   $uniqueID = sha1(time().uniqid());
?>
<hr>
<h4><span class="badge rounded-pill bg-success">ALL TRUSTEES</span></h4>
<div class="row justify-content-center">
<div class="col-md-12">
<!-- card body-->
<div class="card-body">
      @if($trustees == 0)
          <div class="panel-body text-center">
              <h4>No trustees Available</h4>
          </div>
      @else
        <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
            <thead>
              <tr>
                <th>Profile Picture</th>
                <th>{{ trans('trustees.first_name') }}</th>
                <th>{{ trans('trustees.last_name') }}</th>
                <th>Batch no</th>
                <th>{{ trans('trustees.phone_number') }}</th>
                <th>Copy Of ID</th>
                <th>CV</th>
                <th>status</th>
                <th>Active</th>


              </tr>
            </thead>

        </table>
      @endif
      </div>
       <!-- end card body-->
  </div>
  <!-- col -->
</div>
<!-- row -->

<!-- DataTables -->
<script src="{{ asset('admin-lte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

<script>
var _datatable = $('#datatable{{$uniqueID}}').DataTable({
    "paging": true,
    "lengthChange": true,
    "searching": true,
    "ordering": false,
    "info": true,
    "autoWidth": false,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],
    "order": [[0, "asc"]],
    ajax: {
      url:'{{ route('admin.t11_application_detail.trustee.data',$trustIncorporationID) }}'
    },
    columns: [
        {data: 'photo', name: 'photo'},
        {data: 'first_name', name: 'first_name'},
        {data: 'last_name', name: 'last_name'},
        {data: 'batch_no', name: 'batch_no'},
        {data: 'phone_number', name: 'phone_number'},
        {data: 'copy_identity', name: 'copy_identity'},
        {data: 'cv', name: 'cv'},
        {data: 'status', name: 'status'},
        {data: 'active', name: 'active'},
        // {data: 'action', orderable: false, searchable: false}
    ]
});
</script>
