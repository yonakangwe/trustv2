<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row justify-content-center">
<div class="col-md-12">
<!-- card body-->
<div class="card-body">
      @if($totalTitles == 0)
          <div class="panel-body text-center">
              <h4>No Trust Titles Available</h4>
          </div>
      @else
        <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
            <thead>
              <tr>
                <th>Title Name</th>
                <th>Active</th>
              </tr>
              @foreach($titles as $key => $title)
              <tr>
                <td>{{ $title->title }}</td>
                <td>
                  @if($title->active)
                  <span class="badge rounded-pill bg-success">ACTIVE</span>
                  @else
                  <span class="badge rounded-pill bg-danger">INACTIVE</span>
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
