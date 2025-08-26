<div class="list-group">

   @if($steps['step1'])
    <a href="{{ route('t14application.step1.index') }}" class="list-group-item {{ active('t14application.step1.index')}}">
        <i class="fas fa-check" style="color:#247FB7"></i>  Add/Verify Trustees
    </a>
    @else
    <a href="#" class="list-group-item" style="color:#000000;">
       Add/Specify Change
    </a>
    @endif

   @if($steps['step2'])
    <a href="{{ route('t14application.step2.edit') }}" class="list-group-item {{ active('t14application.step2.edit')}}">
        <i class="fas fa-check" style="color:#247FB7"></i>Attachments
    </a>
    @else
    <a href="#" class="list-group-item" style="color:#000000;">
       Attachments
    </a>
    @endif

  @if($editable)
    @if($steps['step3'])
     <a href="{{ route('t14application.step3.index') }}" class="list-group-item {{ active('t14application.step3.index')}}" >
         <i class="fas fa-check" style="color:#247FB7"></i>  Payments
     </a>
     @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Payments
     </a>
     @endif
  @endif


    @if($steps['step4'])
     <a href="{{ route('t14application.step4.edit') }}" class="list-group-item {{ active('t14application.step4.edit')}}">
         <i class="fas fa-check" style="color:#247FB7"></i>  Declarations
     </a>
     @else
     <a href="#" class="list-group-item" style="color:#000000;">
      Declarations
     </a>
     @endif

</div>
