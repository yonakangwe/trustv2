<div class="card">
    <div class="card-body">
        <dl class="dl-horizontal">
     

           <h4>Application Request ID</h4>
           <dd>{{ $t14NotificationDeath->application_id }}</dd>

           <h5><b>Payment Receipt</b> : {{ $invoice->payment_receipt }}</h5>
           <h5><b>Bill Amount</b> : {{ number_format($invoice->bill_amount) }}/=</h5>
           <h5><b>Paid Amount</b> : {{ number_format($invoice->paid_amount) }}/=</h5>
           <h5><b>Payment Date</b> : {{ $invoice->payment_date }} </h5>
           <h5><b>Phone Number</b>: {{ $invoice->pay_phone }}</h5>
           <h5> <b>Death Certificate/Burial Permit</b> :  <a href="{{ asset($t14NotificationDeath->death_attachment) }}">Download Attachment</a></h5>

 
          <h4><b>Trustee Details</b></h4>


          <div class="table-responsive">
            <table class="table table-bordered table-striped" id="datatable">
                <thead>
                    <tr>   
                      <th>Photo</th>
                      <th>First Name</th>
                      <th>Last Name</th>
                      <th>Identity Card</th>
                      <th>CV</th>
                    </tr>
                </thead>
                <tbody>
          
                  <tr>
                    <td> <img class="profile-user-img img-fluid img-circle" src="{{ asset(optional($t14NotificationDeath->trustee)->photo) }}" alt="user image"/> </td>
                    <td>{{ optional($t14NotificationDeath->trustee)->first_name }}</td>
                    <td>{{ optional($t14NotificationDeath->trustee)->last_name }}</td>
                    <td> <a href="{{ asset(optional($t14NotificationDeath->trustee)->copy_identity) }}"> Preview </a></td>
                    <td> <a href="{{ asset(optional($t14NotificationDeath->trustee)->cv) }}"> Preview </a></td>
                  </tr>
              
                </tbody>
            </table>

        </dl>
    </div>
</div>
