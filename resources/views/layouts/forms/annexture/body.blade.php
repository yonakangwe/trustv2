@include ('layouts.forms.annexture.header')
@foreach($trustees as $index => $trustee)
<div>
  <div class="align-left" style="width:100%;">
     <p>{{++$index}}&nbsp;&nbsp;&nbsp;&nbsp;<b>NAME</b> (INSERT FULL NAMES) </p>
     <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ strtoupper($trustee->first_name) }}&nbsp; {{ isset($trustee->middle_name) ? strtoupper($trustee->middle_name) : "" }}&nbsp;{{ strtoupper($trustee->last_name)}}</p>
     <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>RESIDENCE/LOCATION/STREET/HOUSE NO</b>&nbsp;
      @if($trustee->ward_id)
      {{  strtoupper(($trustee->ward->district->region)->name) }},
      {{  strtoupper(($trustee->ward->district)->name) }},
      {{  strtoupper(($trustee->ward)->name) }},
      {{  $trustee->house_number }}
      @endif
    </p>
     <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>POSTAL ADDRESS</b> &nbsp;{{ $trustee->postal_address }}</p>
     <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>TELEPHONE/MOBILE</b>&nbsp;{{ $trustee->phone_number }}</p>
     <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>FAX</b> &nbsp;{{ $trustee->fax }}&nbsp;<b> EMAIL</b>&nbsp;{{ $trustee->email_address }} </p>
  </div>
</div>
<div style="clear: both;"></div>
@endforeach
