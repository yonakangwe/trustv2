@include ('layouts.forms.t13.header')
<br><br><br><br><br><br><br><br>
<p>Notice is hereby given that the body coorporate formerly known as : <br> <b>{{ strtoupper($old_proposed_title)}}</b>
<br> has, on the ...................{{ $dateOfChange->format('j') }}<sup>{{ $dateOfChange->format('S') }}</sup>......................day of...................{{ $dateOfChange->format('F') }}.............{{$dateOfChange->format('Y')}} changed its name </p>
<p>to <h4 style="text-align: center;"><b>{{ strtoupper($new_proposed_title) }}</b></h4></p>
<br><br>
<p style="text-align:center;">Dated this...................{{ date('j') }}<sup>{{ date('S') }}</sup>.....................................day of..................................{{ date('F') }}.......................{{date('Y')}}</p>

<br><br>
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


<br><br>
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
