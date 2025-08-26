<div class="list-group">

  @if($steps['step1'])
     <a href="{{ route('t11application.step1.edit') }}" class="list-group-item {{ active('t11application.step1.edit')}}">
         <i class="fas fa-check" style="color:#247FB7"></i>  Incorporation Details
     </a>
   @else
     <a href="#" class="list-group-item" style="color:#000000;">
        Incorporation Details
     </a>
   @endif
  @if($steps['step2'])
    <a href="{{ route('t11application.step2.index') }}" class="list-group-item {{ active('t11application.step2.index')}}">
      <i class="fas fa-check" style="color:#247FB7"></i>  Trustees Particulars
    </a>
  @else
    <a href="#" class="list-group-item" style="color:#000000;">
       Trustees Particulars
    </a>
   @endif

   @if($steps['step3'])
     <a href="{{ route('t11application.step3.index') }}" class="list-group-item {{ active('t11application.step3.index')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>  Attachments
     </a>
   @else
     <a href="#" class="list-group-item" style="color:#000000;">
        Attachments
     </a>
   @endif

   @if($steps['step4'])
     <a href="{{ route('t11application.step4.edit') }}" class="list-group-item {{ active('t11application.step4.edit')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>Annexture & FormT11
     </a>
   @else
     <a href="#" class="list-group-item" style="color:#000000;">
      FormT11
     </a>
   @endif

   @if($steps['step5'])
     <a href="{{ route('t11application.step5.edit') }}" class="list-group-item {{ active('t11application.step5.edit')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>Declaration
     </a>
   @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Declaration
     </a>
   @endif

 @if(!$existing)
   @if($steps['step6'])
     <a href="{{ route('t11application.step6.index') }}" class="list-group-item {{ active('t11application.step6.index')}}">
       <i class="fas fa-check" style="color:#247FB7"></i>Payment
     </a>
   @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Payment
     </a>
   @endif

 @else
   <a href="#" class="list-group-item" style="color:#000000;">
    <del>Payment</del>
   </a>
 @endif




</div>
