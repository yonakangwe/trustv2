<?php
  $uniqueID = sha1(time().uniqid());
?>
<div class="row justify-content-center">
<div class="col-md-12">
    <div class="card card-default">
        <!-- card-header -->
        <!-- <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Trusts Application Progress</h4>
        </div> -->
        <div class="card-body">
          <nav>
               <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <a class="nav-item nav-link active text-dark" id="nav-view-incorporation-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-incorporation-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-incorporation-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">Incorporation Details  &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-trustees-requests{{$uniqueID}}-tab" data-toggle="tab" href="#nav-view-trustees-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-trustees-requests{{$uniqueID}}" aria-selected="false" ><span>Trustees&nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-attachments-requests{{$uniqueID}}-tab" data-toggle="tab" href="#nav-view-attachments-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-attachments-requests{{$uniqueID}}" aria-selected="false" ><span>Attachments &nbsp;<i class="fas fa-angle-right"></i></span></a>
               </div>
           </nav>

           <div class="tab-content" id="nav-tabContent">
               <div  class="tab-pane fade show active" id="nav-view-incorporation-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-incorporation-details-requests-tab{{$uniqueID}}">
                   <div id="viewAllApplicationIncorporationDetailsTab{{$uniqueID}}"></div>
               </div>
               <div class="tab-pane fade show" id="nav-view-trustees-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-trustees-requests{{$uniqueID}}-tab">
                  <div id="viewAllIncorporationTrusteesRequestsTab{{$uniqueID}}"></div>
               </div>
               <div class="tab-pane fade show" id="nav-view-attachments-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-attachments-requests{{$uniqueID}}-tab">
                  <div id="viewAllIncorporationAttachmentsRequestsTab{{$uniqueID}}"></div>
               </div>
           </div>
        </div>

      </div>
   </div>
   <!-- col -->
</div>
<!-- row -->


<script>
  (function() {
      $('#viewAllApplicationIncorporationDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.t11_application_detail.incorporation.index')}}",{
                                                                'id':'{{$trustIncorporationID}}'
                                                                ,'_token':'{{csrf_token()}}'
                                                              });
      request.done(function (e) {
          $('#viewAllApplicationIncorporationDetailsTab{{$uniqueID}}').html(e);
      });
      request.fail(function(jqXHR, exception){
        var msg = '';
        if (jqXHR.status === 0) {
            msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
        }else if (jqXHR.status == 401) {
            msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
        }else if (jqXHR.status == 403) {
            msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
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
           $('#viewAllApplicationIncorporationDetailsTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  })();

  $('#nav-tab a[href="#nav-view-incorporation-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewAllApplicationIncorporationDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');

      let  request = $.post("{{ route('admin.t11_application_detail.incorporation.index')}}",{
                                                                'id':'{{$trustIncorporationID}}'
                                                                ,'_token':'{{csrf_token()}}'
                                                              });

      request.done(function (e) {
          $('#viewAllApplicationIncorporationDetailsTab{{$uniqueID}}').html(e);
      })
      request.fail(function(jqXHR, exception){
        var msg = '';
        if (jqXHR.status === 0) {
            msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
        }else if (jqXHR.status == 401) {
            msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
        }else if (jqXHR.status == 403) {
            msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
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
           $('#viewAllApplicationIncorporationDetailsTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  });

  $('#nav-tab a[href="#nav-view-trustees-requests{{$uniqueID}}').on('click', function (e) {
             e.preventDefault();
                $('#viewAllIncorporationTrusteesRequestsTab{{$uniqueID}}').html('<div class="loader"></div>');

                let  request = $.post("{{ route('admin.t11_application_detail.trustee.index')}}",{
                                                                          'id':'{{$trustIncorporationID}}'
                                                                          ,'_token':'{{csrf_token()}}'
                                                                        });

                request.done(function (e) {
                    $('#viewAllIncorporationTrusteesRequestsTab{{$uniqueID}}').html(e);
                  });
                  request.fail(function(jqXHR, exception){
                    var msg = '';
                    if (jqXHR.status === 0) {
                        msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
                    }else if (jqXHR.status == 401) {
                        msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
                    }else if (jqXHR.status == 403) {
                        msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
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
                       $('#viewAllIncorporationTrusteesRequestsTab{{$uniqueID}}').html(msg);

                });//fail

                request.always(function(jqXHR){
                    //always do something on fail or success
                });
             });


       $('#nav-tab a[href="#nav-view-attachments-requests{{$uniqueID}}').on('click', function (e) {
                  e.preventDefault();
                     $('#viewAllIncorporationAttachmentsRequestsTab{{$uniqueID}}').html('<div class="loader"></div>');
                     let  request = $.post("{{ route('admin.t11_application_detail.attachment.index')}}",{
                                                                               'id':'{{$trustIncorporationID}}'
                                                                               ,'_token':'{{csrf_token()}}'
                                                                             });

                     request.done(function (e) {
                         $('#viewAllIncorporationAttachmentsRequestsTab{{$uniqueID}}').html(e);
                       });
                       request.fail(function(jqXHR, exception){
                         var msg = '';
                         if (jqXHR.status === 0) {
                             msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
                         }else if (jqXHR.status == 401) {
                             msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
                         }else if (jqXHR.status == 403) {
                             msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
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
                            $('#viewAllIncorporationAttachmentsRequestsTab{{$uniqueID}}').html(msg);

                     });//fail

                     request.always(function(jqXHR){
                         //always do something on fail or success
                     });
                  });


</script>
