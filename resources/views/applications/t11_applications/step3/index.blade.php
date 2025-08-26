@extends('layouts.master')

@section('content')

@section('breadcrumb')
  <div class="row mb-2">
      <div class="col-sm-6">
          <h4 class="m-0 text-dark"></h4>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('t11application.step3.index') }}</a></li>
        </ol>
      </div><!-- /.col -->
  </div><!-- /.row -->
@endsection

<?php
   $uniqueID = sha1(time().uniqid());
?>

<div class="callout callout-info">
  <h4><i class="fas fa-info"></i> TI.1 Application for Incorporation </h4>
</div>

<div class="row">
  <div class="col-md-2 tab-registration-menu hidden-xs">
    @include('applications.t11_applications.partials.left_navbar')
  </div>

  <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
    <div class="card">
        <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Other Attachments </h4>
            <div id="viewLoadingStatus{{$uniqueID}}"></div>
        </div>
        <div class="card-body">
            <form  accept-charset="UTF-8" id="create_trust_application_attachment_form{{$uniqueID}}" name="create_trust_application_attachment_form" class="form-horizontal" enctype="multipart/form-data">
              <input type="hidden" name="trust_incorporation_id" value="{{$trustIncorporationID}}">
              @include('applications.t11_applications.step3.form', [
                                        'trustApplicationAttachment' => $trustApplicationAttachment,
                                      ])

                <div class="form-group">
                  <div class="row">
                    <div class="col-md-4">
                       <a href ="{{ route('t11application.step2.index') }}" class="btn btn-block btn-default"><i class="fa fa-angle-double-left"></i>Go Back|</a>
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-block btn-primary">Save & Continue|<i class="fa fa-angle-double-right"></i> </button>
                    </div>
                 
                  </div>
                </div>
                 </form>
                 <div id="viewResponseTrustApplicationAttachmentDetails{{$uniqueID}}"></div>
              </div>
           
        </div>
    </div>
    <!-- col -->
  </div>
   <!-- row -->


@section('js')
<script>

function sleep (time) {
  return new Promise((resolve) => setTimeout(resolve, time));
}
jQuery.validator.addMethod("lettersonly", function(value, element) {
   return this.optional(element) || /^[a-z ]+$/i.test(value);
}, "Please use letters only");

$.validator.addMethod(
    /* The value you can use inside the email object in the validator. */
    "regex",
    /* The function that tests a given string against a given regEx. */
    function(value, element, regexp)  {
        /* Check if the value is truthy (avoid null.constructor) & if it's not a RegEx. (Edited: regex --> regexp)*/
        if (regexp && regexp.constructor != RegExp) {
           /* Create a new regular expression using the regex argument. */
           regexp = new RegExp(regexp);
        }
        /* Check whether the argument is global and, if so set its last index to 0. */
        else if (regexp.global) regexp.lastIndex = 0;
        /* Return whether the element is optional or the result of the validation. */
        return this.optional(element) || regexp.test(value);
    }
);

if ($("#create_trust_application_attachment_form{{$uniqueID}}").length > 0) {

 $("#create_trust_application_attachment_form{{$uniqueID}}").validate({
   rules: {

       },
       messages: {

       },
 errorElement: 'span',
 errorPlacement: function (error, element) {
   error.addClass('invalid-feedback');
   element.closest('.form-group').append(error);
 },

 highlight: function (element, errorClass, validClass) {
   $(element).addClass('is-invalid');
 },

 unhighlight: function (element, errorClass, validClass) {
   $(element).removeClass('is-invalid');
 },

 submitHandler: function(form) {
  $('#viewLoadingStatus{{$uniqueID}}').html("<div class='loader'>Loading...</div>");
   $.ajax({
       url: "{{ route('t11application.step3.store') }}",
       type: "POST",
       data:new FormData(document.getElementById('create_trust_application_attachment_form{{$uniqueID}}')),
       dataType:'JSON',
       contentType: false,
       cache: false,
       processData: false,
       success: function(response) {
           var msgs ="";
          if(!response.error){
              toastr.success(response.messages[0]);
              window.location.href = "{{ route('t11application.step4.edit') }}";
              $('#viewLoadingStatus{{$uniqueID}}').html("");

        }else{
            for(var i = 0; i < (response.messages).length; i++){
              toastr.error(response.messages[i]);
               msgs += "<p><medium><i class='fa fa-info-circle text-danger'></i>"+response.messages[i]+"</medium></p>"
            }

            $('#viewLoadingStatus{{$uniqueID}}').html("");
            $('#viewResponseTrustApplicationAttachmentDetails{{$uniqueID}}').html(msgs);
            sleep(2000).then(() => {
              $('#viewResponseTrustApplicationAttachmentDetails{{$uniqueID}}').html("");
            });
          }
       }
    });
   }
 })
}
</script>
@endsection

@endsection
