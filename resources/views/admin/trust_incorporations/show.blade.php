@extends('layouts.master')

@section('content')

@section('breadcrumb')
  <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark">  </h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('admin.trust_incorporation.index') }}</a></li>
        </ol>
      </div><!-- /.col -->
  </div><!-- /.row -->
@endsection


<?php
  $uniqueID = sha1(time().uniqid());
?>
<div class="row justify-content-center">
<div class="col-md-12">
    <div class="card card-default">

      <!-- card-header -->
      <div class="card-header">
          <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Trust Incorporation Details</h4>
           <div class="btn-group btn-group-sm float-right" role="group">
              <a href="{{ route('admin.trust_incorporation.index') }}"
                      class="btn btn-primary"
                      title="All Trust Incorporations">
                      <i class="fas fa-list" aria-hidden="true">All Trusts</i>
              </a>
          </div>
      </div>
        <div class="card-body">
          <nav>
               <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <a class="nav-item nav-link active text-dark" id="nav-view-incorporation-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-incorporation-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-incorporation-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">Trust incorporation &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-trustees-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-trustees-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-incorporation-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">All Trustees(Current & Old) &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-address-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-address-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-incorporation-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">Address &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-titles-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-titles-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-incorporation-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">Trust Proposed Titles &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-t11-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t11-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t11-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.1 &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-t12-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t12-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t12-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.2 &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <!-- <a class="nav-item nav-link text-dark" id="nav-view-t13-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t13-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t13-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.3 &nbsp;<i class="fas fa-angle-right"></i></span></a> -->
                  <a class="nav-item nav-link text-dark" id="nav-view-t14-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t14-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t14-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.4 &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-t15-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t15-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t15-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.5 &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-t16-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t16-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t16-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.6 &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-t17-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-t17-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t17-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">T1.7 &nbsp;<i class="fas fa-angle-right"></i></span></a>
                  <a class="nav-item nav-link text-dark" id="nav-view-consent-land-details-requests-tab{{$uniqueID}}" data-toggle="tab" href="#nav-view-consent-land-details-requests{{$uniqueID}}" role="tab" aria-controls="nav-view-t17-details-requests{{$uniqueID}}" aria-selected="true"><span class="tab-title">Consent Land &nbsp;<i class="fas fa-angle-right"></i></span></a>
              </div>
           </nav>

           <div class="tab-content" id="nav-tabContent">
               <div  class="tab-pane fade show active" id="nav-view-incorporation-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-incorporation-details-requests-tab{{$uniqueID}}">
                   <div id="viewTrustIncorporationDetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-trustees-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-trustees-details-requests-tab{{$uniqueID}}">
                   <div id="viewTrusteesDetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-address-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-address-details-requests-tab{{$uniqueID}}">
                   <div id="viewAddressDetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-titles-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-titles-details-requests-tab{{$uniqueID}}">
                   <div id="viewTitlesDetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t11-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t11-details-requests-tab{{$uniqueID}}">
                   <div id="viewT11DetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t12-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t12-details-requests-tab{{$uniqueID}}">
                   <div id="viewT12DetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t13-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t13-details-requests-tab{{$uniqueID}}">
                   <div id="viewT13DetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t14-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t14-details-requests-tab{{$uniqueID}}">
                   <div id="viewT14DetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t15-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t15-details-requests-tab{{$uniqueID}}">
                   <div id="viewT15DetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t16-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t16-details-requests-tab{{$uniqueID}}">
                   <div id="viewT16DetailsTab{{$uniqueID}}"></div>
               </div>
               <div  class="tab-pane fade show" id="nav-view-t17-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-t17-details-requests-tab{{$uniqueID}}">
                   <div id="viewT17DetailsTab{{$uniqueID}}"></div>
               </div>

               <div  class="tab-pane fade show" id="nav-view-consent-land-details-requests{{$uniqueID}}" role="tabpanel" aria-labelledby="nav-view-all-consent-land-details-requests-tab{{$uniqueID}}">
                   <div id="viewConsentLandDetailsTab{{$uniqueID}}"></div>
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
      $('#viewTrustIncorporationDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});
      request.done(function (e) {
          $('#viewTrustIncorporationDetailsTab{{$uniqueID}}').html(e);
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
           $('#viewTrustIncorporationDetailsTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  })();

  $('#nav-tab a[href="#nav-view-incorporation-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewTrustIncorporationDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewTrustIncorporationDetailsTab{{$uniqueID}}').html(e);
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
           $('#viewTrustIncorporationDetailsTab{{$uniqueID}}').html(msg);

    });//fail

    request.always(function(jqXHR){
        //always do something on fail or success
    });

  });


  $('#nav-tab a[href="#nav-view-trustees-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewTrusteesDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.trustees_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewTrusteesDetailsTab{{$uniqueID}}').html(e);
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
           $('#viewTrusteesDetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });

  $('#nav-tab a[href="#nav-view-address-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewAddressDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.address_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewAddressDetailsTab{{$uniqueID}}').html(e);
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
           $('#viewAddressDetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });


  $('#nav-tab a[href="#nav-view-titles-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewTitlesDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.titles_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewTitlesDetailsTab{{$uniqueID}}').html(e);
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
           $('#viewTitlesDetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });


  $('#nav-tab a[href="#nav-view-t11-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT11DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t11_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT11DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT11DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });

  $('#nav-tab a[href="#nav-view-t12-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT12DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t12_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT12DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT12DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });


  $('#nav-tab a[href="#nav-view-t13-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT13DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t13_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT13DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT13DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });

  $('#nav-tab a[href="#nav-view-t14-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT14DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t14_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT14DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT14DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });


  $('#nav-tab a[href="#nav-view-t15-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT15DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t15_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT15DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT15DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });

  $('#nav-tab a[href="#nav-view-t16-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT16DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t16_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT16DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT16DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });

  $('#nav-tab a[href="#nav-view-t17-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewT17DetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.t17_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewT17DetailsTab{{$uniqueID}}').html(e);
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
           $('#viewT17DetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });


  $('#nav-tab a[href="#nav-view-consent-land-details-requests{{$uniqueID}}').on('click', function (e) {
      e.preventDefault();
      $('#viewConsentLandDetailsTab{{$uniqueID}}').html('<div class="loader"></div>');
      let  request = $.post("{{ route('admin.trust_incorporation.consent_land_info')}}",{'id':'{{$id}}','_token':'{{csrf_token()}}'});

      request.done(function (e) {
          $('#viewConsentLandDetailsTab{{$uniqueID}}').html(e);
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
           $('#viewConsentLandDetailsTab{{$uniqueID}}').html(msg);
    });//fail
    request.always(function(jqXHR){
        //always do something on fail or success
    });
  });


</script>

@endsection


@endsection
