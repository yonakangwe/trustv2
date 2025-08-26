<div class="list-group">

  @if($steps['step1'])
   <a href="{{ route('consent_land_application.step1.edit',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('consent_land_application.step1.edit')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>  Location Details
   </a>
   @else
   <a href="#" class="list-group-item" style="color:#000000;">
      Location Details
   </a>
   @endif

   @if($steps['step2'])
   <a href="{{ route('consent_land_application.step2.index',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('consent_land_application.step2.index')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>  Land Details
   </a>
   @else
   <a href="#" class="list-group-item" style="color:#000000;">
    Land Details
   </a>
   @endif


    @if($steps['step3'])
     <a href="{{ route('consent_land_application.step3.index',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('consent_land_application.step3.index')}}">
         <i class="fas fa-check" style="color:#247FB7"></i>  Payments
     </a>
     @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Payments
     </a>
     @endif



    @if($steps['step4'])
     <a href="{{ route('consent_land_application.step4.edit',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('consent_land_application.step4.edit')}}">
         <i class="fas fa-check" style="color:#247FB7"></i>  Declarations
     </a>
     @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Declarations
     </a>
     @endif

</div>
