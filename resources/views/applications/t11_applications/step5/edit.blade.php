 @extends('layouts.master')

 @section('breadcrumb')
 <div class="row mb-2">
     <div class="col-sm-6">
       <h4 class="m-0 text-dark">Application for Incorporation</h4>
     </div><!-- /.col -->
     <div class="col-sm-6">
     <ol class="breadcrumb float-sm-right">
         <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('t11application.step5.edit') }}</a></li>
     </ol>
     </div><!-- /.col -->
 </div><!-- /.row -->
 @endsection

 @section('content')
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
     @if(Session::has('success_message'))
       <div class="alert alert-success">
           <i class=" fas fa-fw fa-check" aria-hidden="true"></i>
           {!! session('success_message') !!}

           <button type="button" class="close" data-dismiss="alert" aria-label="close">
               <span aria-hidden="true">&times;</span>
           </button>

       </div>
      @endif

      @if ($errors->any())
        <ul class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
      @endif
     <div class="card card-default">
           <div class="card-header">
             <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Declaration</h4>
           </div>
         <div class="card-body">
            <h6><input type="checkbox"  checked disabled> &nbsp;I declare and verify that all information given above are correct and true to the best of my
                knowledge and anything that will be discovered to be contrary, I be subjected to the Legal
                Consequences according to the Laws of the Land.</h6><br>
            <form action="{{ route('t11application.step5.update') }}" method="POST" id="declaration_form_{{$uniqueID}}">
            <input type="hidden" name="trust_incorporation_id" value="{{$trustIncorporationID}}">
              @csrf
         </div>
          <div class="card-footer">
              <div class="row">
                <div class="col-md-4">
                   <a href ="{{ route('t11application.step4.edit') }}" class="btn btn-block btn-default"><i class="fa fa-angle-double-left"></i>Go Back|</a>
                </div>
                <div class="col-md-4"></div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-block btn-primary">
                      @if($existing)
                         Submit Application|
                      @else
                        @if($payment_status)
                           Submit Application|
                        @else
                           Complete Payment|
                        @endif

                      @endif
                      <i class="fa fa-angle-double-right"></i> </button>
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


// if ($("#declaration_form{{$uniqueID}}").length > 0) {
// $("#declaration_form{{$uniqueID}}").validate({
//   submitHandler: function(form) {
//    $.ajax({
//        url: "{{ route('t11application.step5.update') }}",
//        type: "POST",
//        data:new FormData(document.getElementById('declaration_form{{$uniqueID}}')),
//        dataType:'JSON',
//        contentType: false,
//        cache: false,
//        processData: false,
//        success: function(response) {
//          var msgs ="";
//          if(!response.error){
//              toastr.success(response.messages[0]);
//              window.location.href = "{{ route('t11application.application.index') }}";
//          }else{
//            for(var i = 0; i < (response.messages).length; i++){
//               toastr.error(response.messages[i]);
//            }
//          }
//      }});
//    }
// })}
</script>
@endsection
