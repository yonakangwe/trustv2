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
              <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('admin.dashboard.index') }}</a></li>
          </ol>
        </div><!-- /.col -->
    </div><!-- /.row -->
 @endsection

@section('content')
<div class="row justify-content-center">
 <div class="col-md-12">
    <div class="card card-default">
        <!-- card-header -->
        <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Dashboard</h4>
        </div>

        <div class="card-body">
          <nav>
             <div class="nav nav-tabs" id="nav-tab" role="tablist">
                 <a class="nav-item nav-link active text-dark" id="nav-view-system-dashboard-summary-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-system-dashboard-summary{{$uniqueID}}" role="tab" aria-controls="nav-view-system-dashboard-summary{{$uniqueID}}" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i> Users Dashboard </span></a>
                 <a class="nav-item nav-link text-dark" id="nav-view-trust-applications-records-chart-summary-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-trust-applications-records-chart-summary{{$uniqueID}}" role="tab" aria-controls="nav-view-trust-applications-records-chart-summary{{$uniqueID}}" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i> Trust Applications </span></a>
                 <a class="nav-item nav-link text-dark" id="nav-view-t11-applications-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t11-applications{{$uniqueID}}" role="tab" aria-controls="nav-view-t11-applications{{$uniqueID}}" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i> Charts </span></a>
                 <a class="nav-item nav-link text-dark" id="nav-view-trust-reports-summary-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-trust-reports-summary{{$uniqueID}}" role="tab" aria-controls="nav-view-trust-reports-summary{{$uniqueID}}" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i> Trust Reports </span></a>
              </div>
           </nav>

           <div class="tab-content" id="nav-tabContent">
             <div  class="tab-pane fade show active" id="nav-view-system-dashboard-summary{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-system-dashboard-summary-tab{{$uniqueID}}">
                 <div id="viewSystemDashboardSummaryTab{{$uniqueID}}"></div>
             </div>
               <div  class="tab-pane fade show" id="nav-view-trust-applications-records-chart-summary{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-trust-applications-records-chart-summary-tab{{$uniqueID}}">
                   <div id="viewTrustApplicationSummaryTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t11-applications{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-t11-applications-tab{{$uniqueID}}">
                   <div id="viewT11ApplicationTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-trust-reports-summary{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-trust-reports-summary-tab{{$uniqueID}}">
                   <div id="viewTrustReportSummaryTab{{$uniqueID}}"></div>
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
      $('#viewSystemDashboardSummaryTab{{$uniqueID}}').html('<div class="loader"></div>');
      let request = $.get("{{ route('admin.dashboard.system_view') }}");

      request.done(function (e) {
        $('#viewSystemDashboardSummaryTab{{$uniqueID}}').html(e);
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
          $('#viewSystemDashboardSummaryTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  })();

  $('#nav-tab a[href="#nav-view-system-dashboard-summary{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewSystemDashboardSummaryTab{{$uniqueID}}').html('<div class="loader"></div>');
      let request = $.get("{{ route('admin.dashboard.system_view') }}");

      request.done(function (e) {
          $('#viewSystemDashboardSummaryTab{{$uniqueID}}').html(e);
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
            $('#viewSystemDashboardSummaryTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  });



    $('#nav-tab a[href="#nav-view-trust-applications-records-chart-summary{{$uniqueID}}').on('click', function (e) {
        e.preventDefault();
        $('#viewTrustApplicationSummaryTab{{$uniqueID}}').html('<div class="loader"></div>');
        let request = $.get("{{ route('admin.trust_application_dashboard.index') }}");

        request.done(function (e) {
            $('#viewTrustApplicationSummaryTab{{$uniqueID}}').html(e);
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
              $('#viewTrustApplicationSummaryTab{{$uniqueID}}').html(msg);

        });//fail

        request.always(function(jqXHR){
          //always do something on fail or success
        });

    });

    $('#nav-tab a[href="#nav-view-t11-applications{{$uniqueID}}').on('click', function (e) {
        e.preventDefault();
        $('#viewT11ApplicationTab{{$uniqueID}}').html('<div class="loader"></div>');
        let request = $.get("{{ route('admin.t11_dashboard.index') }}");

        request.done(function (e) {
            $('#viewT11ApplicationTab{{$uniqueID}}').html(e);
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
              $('#viewT11ApplicationTab{{$uniqueID}}').html(msg);

        });//fail

        request.always(function(jqXHR){
          //always do something on fail or success
        });

    });



    $('#nav-tab a[href="#nav-view-trust-reports-summary{{$uniqueID}}').on('click', function (e) {
        e.preventDefault();
        $('#viewTrustReportSummaryTab{{$uniqueID}}').html('<div class="loader"></div>');
        let request = $.get("{{ route('admin.trust_report_dashboard.index') }}");

        request.done(function (e) {
            $('#viewTrustReportSummaryTab{{$uniqueID}}').html(e);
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
              $('#viewTrustReportSummaryTab{{$uniqueID}}').html(msg);

        });//fail

        request.always(function(jqXHR){
          //always do something on fail or success
        });

    });


</script>
@endsection

@endsection
