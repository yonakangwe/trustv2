@extends('layouts.master')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">  </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('landing') }}</a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')
<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-12">
      <div class="card card-default">
            <div class="card-header">
              <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Trust Certificates</h4>
            </div>
           <div class="card-body">
            <form id="trust_certificate_form_id{{$uniqueID}}">
              <div class="row">
                    @csrf
                    @include('admin.certificates.form')
                  <div class="col-md-offset-2 col-md-10">
                    <input class="btn btn-primary" type="submit" value="Search">
                  </div>
                </form>
              </div>
              <br>

              <div id="certificate_preview_id">
                <div id="viewLoadingStatus{{$uniqueID}}"></div>
              </div>
          </div>
         <div class="card-footer">
           <div class="row">
             <!-- To the right -->
             <div class="float-right d-none d-sm-inline">
               RITA
             </div>
             <!-- Default to the left -->
               <strong>Copyright &copy; {{ date('Y')}} - {{ date('Y') + 1 }} <a href="#">RITA Information System</a>.</strong> All rights reserved.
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

if ($("#trust_certificate_form_id{{$uniqueID}}").length > 0) {
 $("#trust_certificate_form_id{{$uniqueID}}").validate({
   rules: {
         certificate_type_id: {
             required: true,
         },
         application_id: {
             required: true,
             minlength: 5,
         },
       },
       messages: {
         certificate_type_ids: {
             required: "Please select the Certifcate Type",
             name: "Please select the Certificate Type"
         },
         application_id: {
             required: "Please enter the Application ID",
             name: "Please enter the Application ID"
         },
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
        url: "{{ route('admin.certificate_view.index')}}",
        type: "POST",
        data: $("#trust_certificate_form_id{{$uniqueID}}").serialize(),
        success: function(response) {
           if(response.error){
             for(var i = 0; i < (response.messages).length; i++){
                   toastr.error(response.messages[i]);
            }
          }

          $('#viewLoadingStatus{{$uniqueID}}').html("");
          $('#viewLoadingStatus{{$uniqueID}}').html(response);

      }});
     }
})}
</script>
@endsection


@push('script')
        <script src="{{ asset('admin-lte/plugins/select2/js/select2.full.min.js') }}"></script>
        <script>
        $(function () {
            //Initialize Select2 Elements
            $('.select2bs4').select2({
            theme: 'bootstrap4'
            })
        });
        </script>
@endpush
