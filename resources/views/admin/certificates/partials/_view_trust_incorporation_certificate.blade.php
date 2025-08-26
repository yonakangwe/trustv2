@if($trustIncorporation)
<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-8">
     <div class="card card-primary card-outline">
       <div class="card-header">
         <h5 class="m-0">THE REGISTERED TRUSTEES OF {{ strtoupper(optional($trustIncorporation->trustProposedTitle)->title) }}</h5>
       </div>
       <div class="card-body">
         <h6 class="card-title">Trust Category {{ strtoupper(optional($trustIncorporation->trustCategory)->name) }}</h6><br>
         <p class="card-text">
           <h6><b>Incorporation Status</b> {!! $trustIncorporation->incorporation_status == "ACTIVE" ? "<span class='badge badge-success'>$trustIncorporation->incorporation_status</span>" : "<span class='badge badge-danger'>$trustIncorporation->incorporation_status</span>" !!} </h6>
           <h6><b>Payment Status</b> {!! $trustIncorporation->application_payment_status ? "<span class='badge badge-success'>PAID</span>" : "<span class='badge badge-danger'>NOT PAID</span>" !!}</h6>
           <h6><b>Date Of Approval</b> <span class='badge badge-success'>{{ $trustIncorporation->approved_date }}</span></h6>
         </p>

               <button type="submit" class="btn btn-info download-pdf">Download Pdf</button>


       </div>
     </div>
  </div>
</div>
<div class="col-md-6">
   <div id ="viewLoadingStatus{{$uniqueID}}"></div>
</div>

<script>
toastr.success("Trust Incorporation Certificate Found!");

$(".download-pdf").click(function(){
$('#viewLoadingStatus{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
let request = $.post("{{ route('admin.certificate_view.print')}}",{
                                                           'application_id':'{{$applicationID}}',
                                                           'certificate_type_id':'{{$certificateTypeID}}'
                                                          ,'_token':'{{csrf_token()}}'
                                                        });
   request.done(function (response) {


        var link = document.createElement('a');
        link.href = response.path;
        link.click();

         });

   request.fail(function(jqXHR, exception){
           var msg = '';
           if (jqXHR.status === 0) {
               msg = '<span style="color:white;"><b>Not connected.\n Verify Network.</b></span>';
           }else if (jqXHR.status == 401) {
               msg = '<span style="color:white;"><b>Unauthorized.[401]</b></span>';
           }else if (jqXHR.status == 403) {
               msg = '<span style="color:white;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
           } else if (jqXHR.status == 404) {
               msg = '<span style="color:white;"><b>Requested page not found.[404]</b></span>';
           } else if (jqXHR.status == 500) {
               msg = '<span style="color:white;"><b>Internal Server Error [500].</b></span>';
           } else if (exception === 'parsererror') {
               msg = '<span style="color:white;"><b>Requested JSON parse failed.</b></span>';
           } else if (exception === 'timeout') {
               msg = '<span style="color:white;"><b>Time out error.</b></span>';
           } else if (exception === 'abort') {
               msg = '<span style="color:white;"><b>Ajax request aborted.</b></span>';
           } else {
               msg = '<span style="color:white;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
           }
           toastr.error(msg);
          });//fail

     request.always(function(jqXHR){
             //always do something on fail or success
          });
});


</script>

@else
<p class="text-center"><big><i class="fa fa-info-circle text-danger"></i> Trust Incorporation Certificate Not Found Please Confirm Registration!</big></p>
<script>
   toastr.error("Trust Incorporation Certificate Not Found Please Confirm Registration!");
</script>
@endif
