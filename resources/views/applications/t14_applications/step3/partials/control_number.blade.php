<div class="table-responsive">
    <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>s/no</th>
        <th>Bill ID</th>
        <th>Control Number</th>
        <th>Bill Amount</th>
        <th>Paid Amount</th>
        <th>Receipt Number</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($invoices as $index => $invoice)
      <tr>
        <td>{{ ++$index }}</td>
        <td>{{ $invoice->bill_id }} </td>
        <td>{{ $invoice->control_number }}</td>
        <td>{{ $invoice->bill_amount }} </td>
        <td>{{ $invoice->paid_amount }} </td>
        <td>{{ $invoice->payment_receipt }}</td>
        <td>
          @if($invoice->payment_status)
             <span class="badge bg-success">PAID</span>
          @else
             <span class="badge bg-danger">NOT PAID</span>
          @endif
        </td>
      </tr>
      @endforeach
    </tbody>
    </table>
</div>
