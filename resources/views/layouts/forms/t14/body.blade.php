@include ('layouts.forms.t14.header')
<br><br><br><br><br><br><br><br>

  <div >
    <div class="align-left" style="width:88%;">
       <p style="font-family:Times New Roman;font-size:12px;">1. Notice is hereby given that the following change of or concerning the trustees constituting the <br>&nbsp;&nbsp; body corporate known as
       <b>{{ $title }}</b></p>
       <br>
       <p>&nbsp;&nbsp;occcured on the ..........{{ date('j', strtotime($trustRegisteredDate)) }}<sup>{{ date('S', strtotime($trustRegisteredDate)) }}</sup>.........day of ....{{ date('F', strtotime($trustRegisteredDate)) }} {{ date('Y', strtotime($trustRegisteredDate)) }}.........</p>
    </div>
    <div class="align-right" style="width:12%;margin-left: 0.3cm;">
      <br>
      <span  style="font-size: 9pt;">(Name of body corporate)</span>
    </div>
  </div>
  <div style="clear: both;"></div>

  <br>
    <div >
      <div class="align-left" style="width:88%;">
        @foreach($previousTrustees as $index => $trustee)
            @php  ++$index  @endphp
           <span style="font-family:Times New Roman;font-size:12px;">&nbsp;&nbsp;&nbsp;&nbsp;{{$trustee->first_name}}&nbsp;{{$trustee->middle_name}}&nbsp;{{$trustee->last_name}}&nbsp;<b>{{$trustee->status}}</b></span>
           @if($index%2 == 0)
               <br>
           @endif
        @endforeach
     </div>
      <div class="align-right" style="width:12%;margin-left: 0.3cm;">
        <span  style="font-size: 9pt;">:-(Specify change)</span>
      </div>
    </div>
    <div style="clear: both;"></div>

  <br>
    <div class="align-left" style="width:88%;">
      <p style="font-family:Times New Roman;font-size:12px;">2. The following are the present trustees:-</p>
     @foreach($presentTrustees as $index => $trustee)
         @php  ++$index  @endphp
        <span style="font-family:Times New Roman;font-size:12px;">&nbsp;&nbsp;&nbsp;&nbsp;{{$trustee->first_name}}&nbsp;{{$trustee->middle_name}}&nbsp;{{$trustee->last_name}}&nbsp;<b>{{$trustee->status}}</b></span>
        @if($index%2 == 0)
            <br>
        @endif
     @endforeach
   </div>
    <div class="align-right" style="width:12%;margin-left: 0.3cm;">
      <br>
      <span  style="font-size: 9pt;">(Give full name of all trustees at date of notice)</span>
    </div>
  </div>
  <div style="clear: both;"></div>


    <div class="align-left" style="width:88%;">
      <p style="font-family:Times New Roman;font-size:12px;">3. The trustees are ordinarily resident in the Territory</p>

      @if(($trust->trustPostalAddress)->country_id ==220)
      <p>&nbsp;&nbsp;&nbsp;&nbsp;{{ strtoupper(($trust->trustPostalAddress->country)->name) }} </p>
      @else
      <p>&nbsp;&nbsp;&nbsp;&nbsp;{{ strtoupper(($trust->trustPostalAddress->country)->name) }}</p>
      @endif

   </div>
    <div class="align-right" style="width:12%;margin-left: 0.3cm;">
      <br>
      <span  style="font-size: 9pt;">(Substitute "The following trustees are ordinarily resident in the Territory" Where appropriate)</span>
    </div>
  </div>
  <div style="clear: both;"></div>




 <br>
  <p style="text-align:center;">Dated this...................{{ date('j') }}<sup>{{ date('S') }}</sup>.....................................day of..................................{{ date('F') }}.......................{{date('Y')}}</p>
  <div>
    <div class="align-left" style="width:50%;">
      <br><br>
    </div>
    <div class="align-right" style="width:50%;margin-left: 0.3cm;">
        <span>Name Of Trustee</span>........................................................<br><br>
        <span >Signature....................................................................</span>
    </div>
  </div>
  <div style="clear: both;"></div>


  <br>
  <div>
    <div class="align-left" style="width:50%;">
      <br><br>
    </div>
    <div class="align-right" style="width:50%;margin-left: 0.3cm;">
        <span>Name Of Trustee</span>........................................................<br><br>
        <span >Signature....................................................................</span>
    </div>
  </div>
  <div style="clear: both;"></div>
