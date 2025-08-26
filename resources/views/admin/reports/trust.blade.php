<style>
table, th, td {
  border: 1px solid black;
}
</style>
<br>
<h3>{{ $heading }}</h3>
<h4>{{ $title }}</h4>

<div class="letter">
    <table class="bpmTopnTail"  width="100%">
      <thead>
            <tr>
               <th style="width:17%;"><b>APPLICATION ID</b></th>
               <th style="text-align:center;width:20%;"><b>CERTIFICATE NUMBER</b></th>
               <th style="text-align:center;width:25%;"><b>REGISTRATION YEAR</b></th>
                <th style="text-align:center;width:25%;"><b>TRUST CATEGORY NAME</b></th>
                <th style="text-align:center;width:70%;"><b>PROPOSED TITLE</b></th>
                <th style="text-align:center;width:25%;"><b>APPLICATION SUBMITTED DATE</b></th>
                <th style="text-align:center;width:25%;"><b>REGION</b></th>
                <th style="text-align:center;width:25%;"><b>DISTRICT</b></th>
                <th style="text-align:center;width:25%;"><b>APPROVED DATE</b></th>
                <th style="text-align:center;width:25%;"><b>PAYMENT STATUS</b></th>

            </tr>
      </thead>
      <tbody>
        @foreach($results as $res)
        <tr>
          <td>{{ $res->application_request_id}}</td>
          <td>{{ $res->certificate_number }}</td>
          <td>{{ $res->year_registration }}</td>
          <td>
            @if(isset($res->trust_category_name))
                {{ strtoupper($res->trust_category_name) }}
            @else
                {{ strtoupper($res->name) }}
            @endif

          </td>
          <td>{{ strtoupper($res->title) }}</td>

          <td>{{ $res->submitted_date }}</td>
          <td>{{ $res->region_name }}</td>
          <td>{{ $res->district_name }}</td>
          <td>{{ $res->approved_date }}</td>
          <td>
            @if($res->application_payment_status == 1)
               PAID
            @else
               --
            @endif
          </td>
        </tr>
        @endforeach


      </tbody>
    </table>
</div>
