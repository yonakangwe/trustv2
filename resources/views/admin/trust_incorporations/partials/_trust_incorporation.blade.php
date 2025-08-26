<?php
   $uniqueID = sha1(time().uniqid());
?>
<br>
<h4><span class="badge rounded-pill bg-secondary">Trust Information</span></h4>
<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          @if($trustIncorporation->existing_status)
            <h6><span class="badge badge-success">Existing</span> &nbsp; Already Registered Trust Incorporation</h6>
            <h6>Certificate Number: {{ $trustIncorporation->certificate_number }}</h6>
            <h6>Year Of Registration: {{ $trustIncorporation->year_registration }} </h6>
            <h6>Trust Foundation Name: {{ isset($trustFoundation->name) ? $trustFoundation->name :" Unknown-certificate number didnt match" }}</h6>
          @else
              <h6><span class="badge badge-danger">New</span>&nbsp; Registered Trust Incorporation </h6>
          @endif
          <dt>Current Active Proposed Title</dt>
          <dd>{{ optional($trustIncorporation->trustProposedTitle)->title }}</dd>
          <dt>{{ trans('trust_incorporations.trust_category_id') }}</dt>
          <dd>{{ optional($trustIncorporation->TrustCategory)->name }}</dd>
           @if($trustIncorporation->trust_category_name)
              <dt>{{ trans('trust_incorporations.trust_category_name') }}</dt>
              <dd>{{ $trustIncorporation->trust_category_name }}</dd>
           @endif
        </dl>
        <dt>Trust Address</dt>
        <dd>{{ optional($trustIncorporation->trustPostalAddress->Country)->name }},{{ optional($trustIncorporation->trustPostalAddress->ward->district->region)->name }},{{ optional($trustIncorporation->trustPostalAddress->Ward->district)->name }},{{ optional($trustIncorporation->trustPostalAddress->Ward)->name }}</dd>
        <dt>P.O BOX {{ trans('t16_applications.box_number') }}</dt>
        <dd>{{ $trustIncorporation->trustPostalAddress->box_number }}</dd>

    </div>
</div>


<h4><span class="badge rounded-pill bg-primary">Other Attachments</span></h4>
<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
           <div id="accordion">
                @php
                    $index = 0;
                @endphp
                @foreach($trustAttachments as $key=>$path)
                @php
                    ++$index;
                @endphp
               <div class="card-header" id="heading{{$index}}">
                 <h5 class="mb-0">
                   <button class="btn btn-link" data-toggle="collapse" data-target="#collapse{{$index}}" aria-expanded="true" aria-controls="collapse{{$index}}">
                    {{$index}}. &nbsp; {{ $key }}
                   </button>
                 </h5>
               </div>

               <div id="collapse{{$index}}" class="collapse" aria-labelledby="heading{{$index}}" data-parent="#accordion">
                 <div class="card-body">
                  <iframe id="fred" style="border:1px solid #666CCC" title="PDF in an i-Frame" src="{{ asset($path) }}" frameborder="1" scrolling="auto" height="600" width="850" ></iframe>
                 </div>
               </div>
               @endforeach
           </div>

        </dl>
    </div>
</div>


<hr>
<h4><span class="badge rounded-pill bg-success">Current Active Trusts</span></h4>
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
                <!-- <th>{{ trans('trustees.postal_address') }}</th>
                <th>{{ trans('trustees.phone_number') }}</th>-->
                <th>Copy Of ID</th>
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
      url:'{{ route('admin.t11_application_detail_active.trustee.data',$trustIncorporationID) }}'
    },
    columns: [
        {data: 'photo', name: 'photo'},
        {data: 'first_name', name: 'first_name'},
        {data: 'last_name', name: 'last_name'},
        // {data: 'postal_address', name: 'postal_address'},
        // {data: 'phone_number', name: 'phone_number'},
        {data: 'copy_identity', name: 'copy_identity'},
        {data: 'cv', name: 'cv'},
        // {data: 'action', orderable: false, searchable: false}
    ]
});
</script>
