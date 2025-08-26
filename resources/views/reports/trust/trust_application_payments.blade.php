@include ('reports.pdf')
<br><br>
<div class="letter">
    <table class="bpmTopnTail" width="100%">
        <thead>
            <tr>
                <td>S/no</td>
                <td>Title</td>
                <td>Bill Amount</td>
                <td>Paid Amount</td>
                <td>Payment Status</td>
                <td>Control Number</td>
                <td>Receipt</td>
                <td>Payment Date</td>
            </tr>


        </thead>

        <tbody>
          @php
            $totalBill = 0;
            $totalPaid = 0;
         @endphp

            @foreach($bills as $index => $res)
            <tr>
                <td>{{ ++$index }}</td>
                <td>{{ $res->title }}</td>
                <td>{{ $res->bill_amount }}</td>
                <td>{{ $res->paid_amount }}</td>
                <td>
                    @if($res->payment_status)
                        @if($res->bill_amount - $res->paid_amount == 0)
                        FULL PAID
                        @else
                        PARTIAL PAID
                        @endif
                        @else
                        NOT PAID
                    @endif
                </td>
                <td>{{ $res->control_number }}</td>
                <td>{{ $res->payment_receipt }}</td>
                <td>{{ $res->payment_date }}</td>

            </tr>
            @php
              $totalBill += $res->bill_amount;
              $totalPaid += $res->paid_amount;
            @endphp

            @endforeach
            <tr>
              <td>-</td>
              <td>TOTAL</td>
              <td>{{ number_format($totalBill) }}/=</td>
              <td>{{ number_format($totalPaid) }}/=</td>
              <td>-</td>
              <td>-</td>
              <td>-</td>
              <td>-</td>
            </tr>
        </tbody>

    </table>
</div>
