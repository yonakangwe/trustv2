@include ('layouts.forms.trust_returns.header')

<div class="letter">
    <table class="bpmTopnTail"  width="100%">
      <thead>
          <tr>
            <th>S/No</th>
            <th>ApplicationID</th>
            <th>Trust Name</th>
            <th>Outstanding Return</th>
            <th>Penalty</th>
            <th>Total</th>
            <th>Last Payment Date</th>
          </tr>
      </thead>
         @php
           $index = 0;
         @endphp
      <tbody>
        @foreach($trustReturns as  $returns)
        <tr>
          <td>{{ ++$index }}</td>
          <td>{{ $returns->application_request_id }}</td>
          <td>{{ strtoupper($returns->title) }}</td>
          <td>{{ $returns->outstanding_return }}</td>
          <td>{{ $returns->penalty }}</td>
          <td>{{ $returns->due }}</td>
          <td>{{ $returns->last_payment_date }}</td>
        </tr>
        @endforeach
      </tbody>


    </table>
</div>
