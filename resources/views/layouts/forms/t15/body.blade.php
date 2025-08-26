@include ('layouts.forms.t15.header')
<br><br><br><br><br><br><br><br>

<div>
  <div class="align-left" style="width:85%;">
    <p>The following are the trustees of the body corporate known as <br> <b>{{ strtoupper($title) }}</b></p><br>
  </div>
  <div class="align-right" style="width:15%;margin-left: 0.3cm;">
    <p>(Name of body Corporate)</p>
  </div>
</div>
<div style="clear: both;"></div>
<br><br>

<div class="letter">
    <table border='0.5' width="100%">
          <thead>

               <tr>
                 <td>Name</td>
                 <td>Residence/Location</td>
                 <td style="text-align:center;">Postal Addres</td>
               </tr>
          </thead>

          <tbody>
            @foreach($trustees as $trustee)
              <tr>
                 <td>{{ $trustee->first_name }}&nbsp;{{ $trustee->middle_name }}&nbsp;{{ $trustee->last_name }}</td>
                 <td>{{ optional($trustee->ward->district->region)->name }}/{{ optional($trustee->ward->district)->name }}/{{ optional($trustee->ward)->name }}</td>
                 <td style="text-align:center">P.O BOX {{ $trustee->box_number }},{{ optional($trustee->ward->district->region)->name }}</td>
              </tr>
            @endforeach
          </tbody>
    </table>
  </div>



<br><br>
<p style="text-align:center;">Dated this...................{{ date('j') }}<sup>{{ date('S') }}</sup>.....................................day of..................................{{ date('F') }}.......................{{date('Y')}}</p>

<br><br>
<div>
  <div class="align-left" style="width:65%;">
    <br><br>
  </div>
  <div class="align-right" style="width:35%;margin-left: 0.3cm;">
      <span>1</span>........................................................<br>
      <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(Signature)</span>
  </div>
</div>
<div style="clear: both;"></div>


<br><br>
<div>
  <div class="align-left" style="width:65%;">
    <br><br>
  </div>
  <div class="align-right" style="width:35%;margin-left: 0.3cm;">
      <span>2</span>........................................................<br>
      <span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(Signature)</span>
  </div>
</div>
<div style="clear: both;"></div>
