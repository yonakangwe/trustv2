@extends('layouts.master')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
      <h4 class="m-0 text-dark"></h4>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('t11application.step6.index') }}</a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')

<div class="callout callout-info">
  <h4><i class="fas fa-info"></i> TI.1 Application for Incorporation </h4>
</div>

<?php
   $uniqueID = sha1(time().uniqid());
?>
<script>
function requestControlNumber{{$uniqueID}}() {
     $('#request-control-number{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
     let request = $.post("{{ route('t11application.step6.request_control_number') }}",{
                                                        'trustIncorporationID':'{{$trustIncorporationID}}'
                                                        ,_token:"{{csrf_token()}}"
                                                      });
      request.done(function (e) {
        $('#request-control-number{{$uniqueID}}').html(e);

    })
    request.fail(function(jqXHR, exception){
      var msg = '';
      if (jqXHR.status === 0) {
          msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
      }else if (jqXHR.status == 401) {
          msg = '<span style="color:red;"><b>Unauthorized.[401] Refresh page</b></span>';
      }else if (jqXHR.status == 403) {
          msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)] Refresh page</b></span>';
      } else if (jqXHR.status == 404) {
          msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
      } else if (jqXHR.status == 500) {
          msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
      } else if (exception === 'parsererror') {
          msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
      } else if (exception === 'timeout') {
          msg = '<span style="color:red;"><b>Time out error.</b></span>';
      } else if (exception === 'abort') {
          msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
      } else {
          msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
      }
      $('#request-control-number{{$uniqueID}}').html(msg);
    });//fail

    request.always(function(jqXHR){
      //always do something on fail or success
    });
}
</script>

<div class="row">
  <div class="col-md-2 tab-registration-menu hidden-xs">
      @include('applications.t11_applications.partials.left_navbar')
  </div>
    <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
      @if(Session::has('success_message'))

       @endif

       @if ($errors->any())
             @foreach ($errors->all() as $error)
             <div class="alert alert-danger">
                 <i class=" fas fa-fw fa-times" aria-hidden="true"></i>
                 {!! $error !!}
                 <button type="button" class="close" data-dismiss="alert" aria-label="close">
                     <span aria-hidden="true">&times;</span>
                 </button>

             </div>
             @endforeach
       @endif
      <div class="callout callout-info">
           <h4><i class="fas fa-info"></i> Note:Payment for Application for Incorporation(fee 200,000/= Tsh)</h4>
           <p>Please request control number by clicking the button below, &nbsp;<span style="color:red;">Control Number expires within 7 days</span></p>
           <p>Once you have paid refresh the page,then complete the appication,for further assistance contact RITA office.</p>

       </div>
     <div class="card card-default">
          <div class="card-header">
           <div class="d-flex align-items-center">

              <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Request Control Number</h4>
                @if(count($invoices) == 0)
                  <div class="ml-auto">
                     <div class="btn-group btn-group-sm float-right" role="group">
                        <a href="#"
                           class="btn btn-success"
                             onclick="requestControlNumber{{$uniqueID}}()"
                             title="Control Number"
                             style="text-decoration: none">
                              Request Control Number
                          </a>
                    </div>
                  </div>
                @endif
            </div>
      </div>

     <div class="card-body">
       <div id="request-control-number{{$uniqueID}}">
       @if(count($invoices) == 0)
             <div class="panel-body text-center">
                 <h4>No request available</h4>
             </div>
       @else
          <div class="table-responsive">
              <table class="table table-bordered table-striped" id="datatable{{$uniqueID}}">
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
                  <th>{{ ++$index }}</th>
                  <th>{{ $invoice->bill_id }} </th>
                  <th>{{ $invoice->control_number }}</th>
                  <th>{{ $invoice->bill_amount }} </th>
                  <th>{{ $invoice->paid_amount }} </th>
                  <th>{{ $invoice->payment_receipt }}</th>
                  <th>
                    @if($invoice->payment_status)
                       <span class="badge bg-success">PAID</span>
                    @else
                       <span class="badge bg-danger">NOT PAID</span>
                    @endif

                  </th>
                </tr>
                @endforeach
              </tbody>
              </table>
          </div>
        </div>

       <div class="card-footer"></div>
           <div class="row">
             <div class="col-md-4">
                <a  href="{{ route('t11application.step5.edit') }}" class="btn btn-block btn-default">|<i class="fa fa-angle-double-left"></i>|Go Back </a>
             </div>
             <div class="col-md-4"></div>
               @foreach($invoices as $index => $invoice)
                @if($invoice->payment_status)
                 <div class="col-md-4">
                   <form action="{{ route('t11application.step5.update') }}" method="POST" id="declaration_form_{{$uniqueID}}">
                     <input type="hidden" name="trust_incorporation_id" value="{{$trustIncorporationID}}">
                       @csrf
                     <button type="submit" class="btn btn-block btn-primary" id="submit-application-step6{{$uniqueID}}">Submit Application|<i class="fa fa-angle-double-right"></i> </a>
                    <form>
                 </div>
                 @endif
               @endforeach
           </div>

       @endif
     </div>
  </div>
 </div>
</div>
@endsection


@section('js')

@endsection
