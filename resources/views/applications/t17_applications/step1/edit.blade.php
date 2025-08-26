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
  <h4><i class="fas fa-info"></i> TI.7 Notification of Change of Trust </h4>
</div>

<div class="row">
    <div class="col-md-2 tab-registration-menu hidden-xs">
       @include('applications.t17_applications.partials.left_navbar',[
               'steps' => $steps
       ])
    </div>
  <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
    <div class="card card-default">
          <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Notification for Change of Trust (<span style="color:red;">***</span>Mandatory fields) </h4>
          </div>
        <div class="card-body">
         <form id="t17_application_form_id{{$uniqueID}}">
             <!-- <input name="_method" type="hidden" value="PUT"> -->
             @include('applications.t17_applications.step1.form',[
                                        't17Application' =>$t17Application
                                 ])
        </div>
      <div class="card-footer">
         <div class="row">
             <div class="col-md-4">
                <a href ="{{ route('t17application.application.index') }}" class="btn btn-block btn-default"><i class="fa fa-angle-double-left"></i>|Go Back</a>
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

if ($("#t17_application_form_id{{$uniqueID}}").length > 0) {
 $("#t17_application_form_id{{$uniqueID}}").validate({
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
        url: "{{ route('t17application.step1.update',$t17Application->id) }}",
        type: "POST",
        data: $("#t17_application_form_id{{$uniqueID}}").serialize(),
        success: function(response) {
          var msgs ="";
          if(!response.error){
              toastr.success(response.messages[0]);
              window.location.href = "{{ route('t17application.step2.edit') }}";
          }else{
            for(var i = 0; i < (response.messages).length; i++){
               toastr.error(response.messages[i]);
            }
         }
      }});
    }
})}
</script>
@endsection
