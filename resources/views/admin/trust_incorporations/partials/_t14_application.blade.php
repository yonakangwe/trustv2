<?php
$uniqueID = sha1(time() . uniqid());
?>
<br>
<br>
<div class="row justify-content-center">
  <div class="col-md-12">
    <!-- card body-->
    <div class="card-body">
      @if($trustApplicationProgress == 0)
      <div class="panel-body text-center">
        <h4>No Application Available</h4>
      </div>
      @else
      <table id="datatable{{$uniqueID}}" class="table table-striped table-bordered" style="width:100%">
        <thead>
          <tr>
            <th>Application ID</th>
            <th>Title</th>
            <th>Payment Status</th>
            <th>Sender</th>
            <th>Receiver</th>
            <th>Receiver Role</th>
            <th>Payment Reciept</th>
            <th>Paid</th>
            <th>Date of Change</th>
            <th>Submitted Date</th>
            <th>Verification</th>
            <th>Application Status</th>
            <!-- <th>Comments</th> -->
            <th>Action</th>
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

<!-- Export Buttons -->
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/buttons.flash.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/pdfmake/vfs_fonts.js') }}"></script>

<script>
  var _datatable = $('#datatable{{$uniqueID}}').DataTable({
    "paging": true,
    "lengthChange": true,
    "searching": true,
    "ordering": true,
    "info": true,
    "autoWidth": true,
    "responsive": true,
    "serverSide": true,
    "processing": true,
    "lengthMenu": [
      [15, 25, 30, 50, 100, 200, -1],
      [15, 25, 30, 50, 100, 200, "All"]
    ],

    ajax: {
      url: "{!! route('admin.trust_incorporation.t14_data') !!}",
      type: "POST", // Change the request type to POST
      data: function (d) {
           d.id = "{{$id}}"; // Pass the ID dynamically
       }
    },
    columns: [{
        data: 'application_id',
        name: 'application_id'
      },
      {
        data: 'title',
        name: 'title'
      },
      {
        data: 'payment_status',
        name: 'payment_status'
      },
      {data: 'sender', name: 'sender'},
      {data: 'receiver', name: 'receiver'},
      {data: 'rolename', name: 'rolename'},
      {
        data: 'payment_receipt',
        name: 'payment_receipt'
      },
      {
        data: 'paid_amount',
        name: 'paid_amount'
      },
      {
        data: 'date_minute',
        name: 'date_minute'
      },
      {
        data: 'submitted_date',
        name: 'submitted_date'
      },
      {
        data: 'status',
        name: 'status'
      },
      {
        data: 'application_request_status',
        name: 'application_request_status'
      },
      // {
      //   data: 'comments',
      //   name: 'comments'
      // },
      {
        data: 'action',
        orderable: false,
        searchable: false
      }
    ]
  });
</script>
