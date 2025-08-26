<?php
  $uniqueID = sha1(time().uniqid());
?>
@extends('layouts.master')

@section('breadcrumb')
    <div class="row mb-2">
        <div class="col-sm-6">
        <h1 class="m-0 text-dark">  </h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            {{-- <li class="breadcrumb-item"><a href="#">Application Progress</a></li> --}}
        </ol>
        </div><!-- /.col -->
    </div><!-- /.row -->
@endsection

@section('content')

<div class="callout callout-info">
    <h4><i class="fas fa-info"></i> TI.2 Application for Approval of a Change of Name of a Body Coorporate </h4>
  </div>

<div class="row justify-content-center">
<div class="col-md-12">
    <div class="card card-default">
        <!-- card-header -->
        <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Approval for Change of Body Name Application Progress</h4>
        </div>
        <div class="card-body">
          <nav>
               <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <a class="nav-item nav-link active text-dark" id="nav-view-pending-application-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-pending-application-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-pending-application-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">Pending Application Requests  &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-on-going-application-requests{{$uniqueID}}-tab" data-toggle="tab" href="#nav-view-on-going-application-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-on-going-application-requests{{$uniqueID}}" aria-selected="false" ><span>In Progress Application Requests &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-completed-application-requests{{$uniqueID}}-tab" data-toggle="tab" href="#nav-view-completed-application-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-completed-application-requests{{$uniqueID}}" aria-selected="false" ><span>Completed Application Requests &nbsp;<i class="fas fa-angle-right"></i></span></a>

              </div>
           </nav>

           <div class="tab-content" id="nav-tabContent">
               <div  class="tab-pane fade show active" id="nav-view-pending-application-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-pending-application-requests-tab{{$uniqueID}}">
                   <div id="viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}"></div>
               </div>
               <div class="tab-pane fade show" id="nav-view-on-going-application-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-on-going-application-requests{{$uniqueID}}-tab">
                  <div id="viewAllIncorporationOngoingApplicationRequestsTab{{$uniqueID}}"></div>
               </div>
               <div class="tab-pane fade show" id="nav-view-completed-application-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-completed-application-requests{{$uniqueID}}-tab">
                  <div id="viewAllIncorporationCompletedApplicationRequestsTab{{$uniqueID}}"></div>
               </div>


           </div>
        </div>
    </div>
   </div>
   <!-- col -->
</div>
<!-- row -->

@section('js')
<script>
  (function() {
      $('#viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}').html('<div class="loader"></div>');
      let request =$.get("{{ route('admin.t12_application_progress.pending.index') }}");

      request.done(function (e) {
          $('#viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}').html(e);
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
           $('#viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  })();

  $('#nav-tab a[href="#nav-view-pending-application-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}').html('<div class="loader"></div>');
      let request = $.get("{{ route('admin.t12_application_progress.pending.index') }}");
      request.done(function (e) {
          $('#viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}').html(e);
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
           $('#viewAllApplicationPendingApplicationRequestTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  });

  $('#nav-tab a[href="#nav-view-on-going-application-requests{{$uniqueID}}').on('click', function (e) {
             e.preventDefault();
                $('#viewAllIncorporationOngoingApplicationRequestsTab{{$uniqueID}}').html('<div class="loader"></div>');
                let request = $.get("{{ route('admin.t12_application_progress.onprogress.index') }}");

                request.done(function (e) {
                    $('#viewAllIncorporationOngoingApplicationRequestsTab{{$uniqueID}}').html(e);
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
                       $('#viewAllIncorporationOngoingApplicationRequestsTab{{$uniqueID}}').html(msg);

                });//fail

                request.always(function(jqXHR){
                    //always do something on fail or success
                });
             });


       $('#nav-tab a[href="#nav-view-completed-application-requests{{$uniqueID}}').on('click', function (e) {
                  e.preventDefault();
                     $('#viewAllIncorporationCompletedApplicationRequestsTab{{$uniqueID}}').html('<div class="loader"></div>');
                     let request = $.get("{{ route('admin.t12_application_progress.completed.index') }}");

                     request.done(function (e) {
                         $('#viewAllIncorporationCompletedApplicationRequestsTab{{$uniqueID}}').html(e);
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
                            $('#viewAllIncorporationCompletedApplicationRequestsTab{{$uniqueID}}').html(msg);

                     });//fail

                     request.always(function(jqXHR){
                         //always do something on fail or success
                     });
                  });


</script>

@endsection

@endsection
