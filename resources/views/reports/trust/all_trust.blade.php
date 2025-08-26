@include ('reports.pdf')
<br><br>
<div class="letter">
    <table class="bpmTopnTail" width="100%">
          <thead>
               <tr>
                 <td>S/no</td>
                 <td>ApplicationID</td>
                 <td>Title</td>
                 <td>Category</td>
                 <td>Region</td>
                 <td>District</td>
                 <td>SubmitedAt</td>
                 <td>ApprovedAt</td>
              </tr>


  </thead>

  <tbody>
      @foreach($results as $index => $res)
        <tr>
           <td>{{ ++$index }}</td>
           <td>{{ $res->application_request_id }}</td>
           <td>{{ $res->title }}</td>
           <td>{{ $res->name }}</td>
           <td>{{ $res->region_name }}</td>
           <td>{{ $res->district_name }}</td>
           <td>{{ $res->submitted_date }}<td>
          <td>{{ $res->approved_date }}<td>


        </tr>
      @endforeach
  </tbody>

</table>
</div>
