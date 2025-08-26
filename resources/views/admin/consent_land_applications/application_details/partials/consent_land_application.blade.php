<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
          <h4>{{ trans('consent_land_applications.application_id') }} Request ID</h4>
          <dd>{{ $consentApplication->application_id }}</dd>

           <h5><b>Payment Receipt</b> : {{ $invoice->payment_receipt }}</h5>
           <h5><b>Bill Amount</b> : {{ number_format($invoice->bill_amount) }}/=</h5>
           <h5><b>Paid Amount</b> : {{ number_format($invoice->paid_amount) }}/=</h5>
           <h5><b>Payment Date</b> : {{ $invoice->payment_date }} </h5>
           <h5><b>Phone Number</b>: {{ $invoice->pay_phone }}</h5>
          <h5> <b>Download {{ trans('consent_land_applications.attachment') }}</b> :  <a href="{{ asset($consentApplication->attachment) }}">Download Letter Attachment</a></h5>

          <br>
          <h4><b>Land Details</b></h4>
          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="datatable">
                <thead>
                    <tr>   
                      <th>Property Type</th>
                      <th>Description</th>
                      <th></th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($consentApplication->landDetails as $landDetail)
                  <tr>
                    <td>{{ $landDetail->property_type }}</td>
                    <td>{{ $landDetail->description }}</td>
                    <td></td>
                  </tr>
                  @endforeach

                </tbody>
            </table>



        </dl>
    </div>
</div>
