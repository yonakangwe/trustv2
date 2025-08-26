@include ('layouts.forms.t11.header')
<br><br><br><br><br><br><br><br>
<div>
  <div class="align-left" style="width:82%;" >
     <p><b>WE</b><br>(USE ANNEXTURE "A" ATTACHED)</p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;">(Insert full names,residence postal addresses of trustees,emails,websites,mobile,telephones,fax,locations etc)</span>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:82%;" >
     <p style="font-size: 12px;">
       <b>HEREBY APPLY </b>for incorporation as a body corporate, and WE solemnly and sincerely <br>
       <b>DECLARE</b> as follows
     </p>
  </div>
</div>
<div style="clear: both;"></div>




<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">1. The proposed title of the body corporate is</p>
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->trustProposedTitle)->title) }}</b></p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 12px;">(The title must include the words "The Registered Trustees")</span>
  </div>
</div>
<div style="clear: both;"></div>




<br>
<div>
  <div class="align-left" style="width:82%;">
    <p style="font-size: 12px;">2. The physical and postal address of the proposed body corporate will be</p>
      @if(($trust->trustPostalAddress)->ward_id)
        <p style="font-size: 12px;"><b>P.O BOX {{ ($trust->trustPostalAddress)->box_number }},{{ ($trust->trustPostalAddress->ward->district)->name }},TANZANIA</b></p>
      @else
        <p style="font-size: 12px;"><b>{{ ($trust->trustPostalAddress->country)->name }}</b></p>
      @endif
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;"> <br><br><br><br><br> </span>
  </div>
</div>
<div style="clear: both;"></div>



<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">3. We are ordinarily residence in the Territory</p>
     @if(($trust->trustPostalAddress)->country_id ==220)
     <p style="font-size: 12px;"> <b>{{ strtoupper(($trust->trustPostalAddress->country)->name) }}, {{ ($trust->trustPostalAddress->ward->district)->name }}<b></p>
     @else
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->trustPostalAddress->country)->name) }}</b></p>
     @endif
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;">(Substitute "The following of us are ordinarily resident in the territory;" where appropriate)</span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">4. The trust to which we are subject are those contained in </p>
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->trust_subject)) }}</b></p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;">(Refer to constitution and rules or trust instrument or declaration of trust)<br><br></span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">5. The number of trustees not be less that ....2..... nor more than ....10.....</p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;"></span>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">6. Persons cease to be trustees in the following circumstances:-</p>
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->persons_cease_circumstances)) }}</b></p>

  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;"> <br><br><br></span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">7. New trustees may be appointed by / elected by</p>
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->trustees_appointed_by)) }}</b></p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;"> <br><br><br><br> </span>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">8. The proposed device of the common seal is</p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span  style="font-size: 9pt;">(Draw the seal & Insert the name of the body corporate "Insert the word The Registered Trustees") <br> </span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">9. The common seal will be affixed to documents in the presence of</p>
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->common_seal_affix)) }}</b></p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span> <br><br> </span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">10. The following lands will vest in the proposed body corporate if and when incorporated</p>
     <p style="font-size: 12px;"><b>{{ strtoupper(($trust->lands_proposed_body)) }}</b></p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
    <span> <br><br> </span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;">11. Annexed to this application are verified copies of the following documents</p>
     @foreach($attachments as $index=> $attachment)
      <p style="font-size:11px;"><b>{{++$index}}.&nbsp;{{ $attachment }}</b></p>
     @endforeach
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
      <span  style="font-size: 9pt;">(Copies of constitution and rules and of any trust instrument and declaration of trust must be annexed) <br><br><br> </span>
  </div>
</div>
<div style="clear: both;"></div>

<br><br>
<div>
  <div class="align-left" style="width:82%;">
     <p style="font-size: 12px;"> <b>I/WE THE REGISTERED TRUSTEES {{ strtoupper(($trust->trustProposedTitle)->title) }} </b> </p>
  </div>
  <div class="align-right" style="width:18%;margin-left: 0.3cm;">
      <span  style="font-size: 9pt;"></span>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:100%;">
     <p style="font-size: 12px;">DO SOLEMNLY AND SINCERELY declare that the particular contained on the other side hereof are true and correct;
      AND I/WE make this declaration conscientiously believing the same to be true and in accordance with the provisions
      of the Oaths and Statutory Declarations Act, [CAP 34 R.E. 2002]
     </p>
  </div>
</div>
<div style="clear: both;"></div>
<br>

<div>
  <div class="align-left" style="width:100%;">
     <p  style="font-size: 12px;" >
      <b>This Declaration is made and subscribed by:-</b>
     </p>
  </div>
</div>
<div style="clear: both;"></div>

@foreach($trustees as $index => $trustee)
<div>
  <div class="align-left" style="width:70%;">
     <p style="font-size: 12px;"><b>{{++$index}}. &nbsp; {{ strtoupper($trustee->first_name) }}&nbsp; {{ isset($trustee->middle_name) ? strtoupper($trustee->middle_name) : "" }}&nbsp; {{ strtoupper($trustee->last_name)}}</b></p>
  </div>
  <div class="align-right" style="width:30%;margin-left: 0.3cm;">
      <span style="font-size: 12px;">Signature...............................</span>
  </div>
</div>
<div style="clear: both;"></div>
@endforeach



<br><br>
<div>
  <div class="align-left" style="width:100%;">
     <p style="font-size: 12px;">Who is known to me personally (or who has been identified to me by</p>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:100%;">
     <p> ...............................................................................................................................................................................</p>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:100%;">
     <p style="font-size: 12px;">the letter being known me personally) ..........................................day of ......................... </p>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:100%;">
     <p> ...............................................................................................................................................................................</p>
  </div>
</div>
<div style="clear: both;"></div>

<div>
  <div class="align-left" style="width:100%;">
     <p style="font-size: 12px;">(Name,Signature ,qualification and address of the person taking the declaration)</p>
  </div>
</div>
<div style="clear: both;"></div>
<div>
  <div class="align-left" style="width:100%;">
     <p><b>RITA</b></p>
  </div>
</div>
<div style="clear: both;"></div>
