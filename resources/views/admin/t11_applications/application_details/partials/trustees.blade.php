
<?php
   $uniqueID = sha1(time().uniqid());
?>
<br>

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
                <th>Photo</th>
                <th>{{ trans('trustees.first_name') }}</th>
                <th>{{ trans('trustees.last_name') }}</th>
                <th>ID</th>
                <th>CV</th>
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
    "ordering": true,
    "info": true,
    "autoWidth": false,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [[15,25,30, 50, 100, 200, -1], [15,25,30, 50, 100, 200, "All"]],
    ajax: {
      url:'{{ route('admin.t11_application_detail.trustee.data',$trustIncorporationID) }}'
    },
    columns: [
        {data: 'photo', name: 'photo'},
        {data: 'first_name', name: 'first_name'},
        {data: 'last_name', name: 'last_name'},
        {data: 'copy_identity', name: 'copy_identity'},
        {data: 'cv', name: 'cv'}
    ]
});
</script>
