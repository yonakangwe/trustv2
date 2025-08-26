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
<?php
   $uniqueID = sha1(time().uniqid());
?>

<div class="callout callout-info">
  <h4><i class="fas fa-info"></i> TI.4 Notification of Change of or Concerning of Trustees </h4>
</div>

<div class="row">
    <div class="col-md-2 tab-registration-menu hidden-xs">
       @include('applications.t14_applications.partials.left_navbar')
    </div>
  <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
    <div class="card card-default">
          <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Form T1.4 (Please download the below T1.4,Sign then upload)(<span style="color:red;">***</span> Mandatory fields)</h4>
          </div>
        <div class="card-body">
          <p>FormT1.4 Here<a href="{{ route('t14application.step2.get_form_t14',$t14Application->id) }}" target="_blank"> Download</a></p>

         <form id="trust_incorporation_forms_id{{$uniqueID}}">
             @include('applications.t14_applications.step2.form')
        </div>
         <div class="card-footer">
             <div class="row">
               <div class="col-md-4">
                  <a href ="#" class="btn btn-block btn-default"><i class="fa fa-angle-double-left"></i>Go Back|</a>
               </div>
               <div class="col-md-4"></div>
               <div class="col-md-4">
                   <button type="submit" class="btn btn-block btn-primary">Save & Continue|<i class="fa fa-angle-double-right"></i> </button>
               </div>
               </form>
             </div>
         </div>
    </div>
  </div>
</div>

@endsection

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

if ($("#trust_incorporation_forms_id{{$uniqueID}}").length > 0) {
 $("#trust_incorporation_forms_id{{$uniqueID}}").validate({
   rules: {

        },
       messages:{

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

    $.ajax({
        url: "{{ route('t14application.step2.update',$t14Application->id) }}",
        type: "POST",
        data:new FormData(document.getElementById('trust_incorporation_forms_id{{$uniqueID}}')),
        dataType:'JSON',
        contentType: false,
        cache: false,
        processData: false,
        success: function(response) {
          var msgs ="";
          if(!response.error){
              toastr.success(response.messages[0]);
              window.location.href = "{{ route('t14application.step3.index') }}";
          }else{
            for(var i = 0; i < (response.messages).length; i++){
               toastr.error(response.messages[i]);
               msgs += "<p><medium><i class='fa fa-info-circle text-danger'></i>"+response.messages[i]+"</medium></p>"
            }
        }
      }});
     }
})}
</script>
@endsection
