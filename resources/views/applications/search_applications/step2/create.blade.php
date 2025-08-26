@extends('layouts.search')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">Search For Records Of Trustee</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('search.step_two.create') }}</a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')
<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="card card-default">
  <div class="card-header">
    <h3> <i class="fas fa-info-circle blue"> </i>Trust Information</h3>
  </div>
  <!-- /.card-header -->
  <div class="card-body">
    <form  id="trust_search_application_step_two_form{{$uniqueID}}">
      @csrf
      @include('applications.search_applications.step2.form')
  </div>
  <!-- /.card-body -->
  <div class="card-footer">
     <div class="row">
      <div class="col-md-4"></div>
       <div class="col-md-4"></div>
       <div class="col-md-4">
           <button type="submit" class="btn btn-block btn-default">Save & Continue|<i class="fa fa-angle-double-right"></i> </button>
       </div>
    </form>
     </div>
  </div>
</div>
<!-- /.card -->
@endsection

@section('js')

<script>

function sleep (time) {
    return new Promise((resolve) => setTimeout(resolve, time));
}

jQuery.validator.addMethod("lettersonly", function(value, element) {
    return this.optional(element) || /^[a-z ]+$/i.test(value);
}, "Please use letters only");

if ($("#trust_search_application_step_two_form{{$uniqueID}}").length > 0) {
 $("#trust_search_application_step_two_form{{$uniqueID}}").validate({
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
         url: "{{ route('search.step_two.store') }}",
         type: "POST",
         data: $("#trust_search_application_step_two_form{{$uniqueID}}").serialize(),
         success: function(response) {
           var msgs ="";
           var Toast = Swal.mixin({
               toast: true,
               position: 'top-end',
               showConfirmButton: false,
               timer: 3000
             });

           if(!response.error){
             Toast.fire({
               icon: 'success',
               title: response.messages[0]
             })


             sleep(2000).then(() => {
              window.location.href = response.path;
             });


           }else{
             for(var i = 0; i < (response.messages).length; i++){
               Toast.fire({
                 icon: 'error',
                 title: response.messages[i]
               })
             }
          }
       }});
    }

})}
</script>
<script src="{{ asset('admin-lte31/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
$(function () {
    //Initialize Select2 Elements
    $('.select2bs4').select2({
    theme: 'bootstrap4'
    })
});
</script>
@endsection
