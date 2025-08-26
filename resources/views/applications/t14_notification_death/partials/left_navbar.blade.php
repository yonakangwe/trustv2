<div class="list-group">

  @if($steps['step1'])
   <a href="{{ route('t14notification_death.step1.edit',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('t14notification_death.step1.edit')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>  Death Details
   </a>
   @else
   <a href="#" class="list-group-item" style="color:#000000;">
      Death Details
   </a>
   @endif


    @if($steps['step2'])
     <a href="{{ route('t14notification_death.step2.index',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('t14notification_death.step2.index')}}">
         <i class="fas fa-check" style="color:#247FB7"></i>  Payments
     </a>
     @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Payments
     </a>
     @endif



    @if($steps['step3'])
     <a href="{{ route('t14notification_death.step3.edit',['applicationID' => $applicationID]) }}" class="list-group-item {{ active('t14notification_death.step3.edit')}}">
         <i class="fas fa-check" style="color:#247FB7"></i>  Declarations
     </a>
     @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Declarations
     </a>
     @endif

</div>
