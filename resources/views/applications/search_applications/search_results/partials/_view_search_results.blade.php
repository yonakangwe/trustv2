@if($searchResults)
<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-6">
     <div class="card card-default card-outline">
       <div class="card-header">
         <h5 class="m-0">Search Results</h5>
       </div>
       <div class="card-body">
         <h6 class="card-title"></h6><b
         <p class="card-text">
           <h6></h6>
         </p>
         <button type="button" class="btn btn-info download-pdf">Download PDF</button>
       </div>
     </div>
  </div>
</div>
<div class="col-md-6">
   <div id ="viewLoadingStatus{{$uniqueID}}"></div>
</div>

<script>

Swal.fire({
  position: 'top-end',
  icon: 'info',
  title: 'Search Result for Record of Trustees Found',
  showConfirmButton: false,
  timer: 1500
})

$(".download-pdf").click(function(){
$('#viewLoadingStatus{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
let request = $.post("{{ route('search.search_application.report')}}",{
                                                           'application_id':'{{$applicationID}}',
                                                          '_token':'{{csrf_token()}}'
                                                        });
   request.done(function (response) {

        if(!response.error){
          var link = document.createElement('a');
          link.href = response.path;
          link.click();

        }else{

          Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Oops Something Went Wrong!Try Again Later',
            showConfirmButton: false,
            timer: 1500
          })

          $('#viewLoadingStatus{{$uniqueID}}').html("");
        }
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

         Toast.fire({
           icon: 'error',
           title: msg
        })
     });//fail

     request.always(function(jqXHR){
           //always do something on fail or success
    });
});

</script>
@else
<p class="text-center"><big><i class="fa fa-info-circle text-info"></i> Search Result for Record of Trustees In Progress. Please Wait....!</big></p>
<script>
  Swal.fire({
    position: 'top-end',
    icon: 'info',
    title: 'Search Result for Record of Trustees In Progress. Please Wait....',
    showConfirmButton: false,
    timer: 2000
  })
</script>
@endif
