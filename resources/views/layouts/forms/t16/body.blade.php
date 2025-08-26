@include ('layouts.forms.t16.header')
<br><br><br><br><br><br><br><br>

<p>Notice is hereby given that the postal address of the body Corporate formerly known as <br>

<b>P.O BOX {{$old_box_number}}, {{$old_region_name}}</b>

<br> <b>{{ strtoupper($proposed_title)}}</b>(Name of the body Corporate)

has as from the ...................{{ date('j') }}<sup>{{ date('S') }}</sup>......................day of...................{{ date('F') }}.............{{date('Y')}} changed its name </p>

<p>to <h4 style="text-align: center;"><b>P.O BOX {{$new_box_number}},{{$new_region_name}}</b></h4></p>

<br><br>

<p style="text-align:center;">Dated this...................{{ date('j') }}<sup>{{ date('S') }}</sup>.....................................day of..................................{{ date('F') }}.......................{{date('Y')}}</p>

<br><br>
<div>
  <div class="align-left" style="width:50%;">
    <br><br>
  </div>
  <div class="align-right" style="width:50%;margin-left: 0.3cm;">
      <span>Name</span>........................................................<br>
      <span >Trustee..............................................................</span><br>
      <span>(Signature)</span>
  </div>
</div>
<div style="clear: both;"></div>


<br><br>
<div>
  <div class="align-left" style="width:50%;">
    <br><br>
  </div>
  <div class="align-right" style="width:50%;margin-left: 0.3cm;">
    <span>Name</span>........................................................<br>
    <span >Trustee..............................................................</span><br>
    <span>(Signature)</span>
  </div>
</div>
<div style="clear: both;"></div>
