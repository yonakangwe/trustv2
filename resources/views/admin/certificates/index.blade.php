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
              <li class="breadcrumb-item"><a href="#"></a></li>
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
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Trust Response Certificates/Letters</h4>
        </div>

        <div class="card-body">
          <nav>
             <div class="nav nav-tabs" id="nav-tab" role="tablist">
                 <a class="nav-item nav-link active text-dark" id="nav-view-search-certificates-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-search-certificates{{$uniqueID}}" role="tab" aria-controls="nav-view-search-certificates{{$uniqueID}}" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i>Search Certificates </span></a>
                 <a class="nav-item nav-link text-dark" id="nav-view-trust-all-certificates-summary-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-trust-all-certificates-summary{{$uniqueID}}" role="tab" aria-controls="nav-view-trust-all-certificates-summary{{$uniqueID}}" aria-selected="true"><span class="tab-title"><i class="fas fa list"></i> All Certificates </span></a>
              </div>
           </nav>

           <div class="tab-content" id="nav-tabContent">
             <div  class="tab-pane fade show active" id="nav-view-search-certificates{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-search-certificates-tab{{$uniqueID}}">
                 <div id="viewSearchCertificatesTab{{$uniqueID}}"></div>
             </div>
               <div  class="tab-pane fade show" id="nav-view-trust-all-certificates-summary{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-trust-all-certificates-summary-tab{{$uniqueID}}">
                   <div id="viewAllCertificatesTab{{$uniqueID}}"></div>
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
      $('#viewSearchCertificatesTab{{$uniqueID}}').html('<div class="loader"></div>');
      let request = $.get("{{ route('admin.certificate.search_view') }}");

      request.done(function (e) {
        $('#viewSearchCertificatesTab{{$uniqueID}}').html(e);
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
          $('#viewSearchCertificatesTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  })();

  $('#nav-tab a[href="#nav-view-search-certificates{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewSearchCertificatesTab{{$uniqueID}}').html('<div class="loader"></div>');
      let request = $.get("{{ route('admin.certificate.search_view') }}");

      request.done(function (e) {
          $('#viewSearchCertificatesTab{{$uniqueID}}').html(e);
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
            $('#viewSearchCertificatesTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  });



    $('#nav-tab a[href="#nav-view-trust-all-certificates-summary{{$uniqueID}}').on('click', function (e) {
        e.preventDefault();
        $('#viewAllCertificatesTab{{$uniqueID}}').html('<div class="loader"></div>');
        let request = $.get("{{ route('admin.certificate.all_search_certificate') }}");

        request.done(function (e) {
            $('#viewAllCertificatesTab{{$uniqueID}}').html(e);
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
              $('#viewAllCertificatesTab{{$uniqueID}}').html(msg);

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


</script>
@endsection

@endsection
