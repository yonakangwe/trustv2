<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row justify-content-center">
<div class="col-md-12">
<!-- card body-->
<div class="card-body">
      @if($totalAddresses == 0)
          <div class="panel-body text-center">
              <h4>No Address Available</h4>
          </div>
      @else
        <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
            <thead>
              <tr>
                <th>Address</th>
                <th>P.O Box</th>
                <th>Active</th>
              </tr>
              @foreach($addresses as $key => $address)
              <tr>
                <td>{{ optional($address->Country)->name }},{{ optional($address->ward->district->region)->name }},{{ optional($address->Ward->district)->name }},{{ optional($address->Ward)->name }}</td>
                <td>{{ $address->box_number }}</td>
                <td>
                  @if($address->active)
                  <span class="badge rounded-pill bg-success">ACTIVE</span>
                  @else
                  <span class="badge rounded-pill bg-success">INACTIVE</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </thead>

        </table>
      @endif
      </div>
       <!-- end card body-->
  </div>
  <!-- col -->
</div>
<!-- row -->
