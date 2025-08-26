
<htmlpageheader name="letterheader">
  <br><br>
  @if(!$registrarStatus)
  <div>
    <div class="align-left" style="width:18%;">
    </div>
    <p class="align-center"  style="width:70%;"></p>

    <div class="align-right" style="width:12%;">
      <div  style="text-align: right" width="100%">
          <p class="align-center"><b>COPY</b></p>
      </div>
    </div>
  </div>
  <div style="clear: both;"></div>
  @endif

<div>
   <div style="text-align: right;font-size: 8pt;">
     <b><span style="text-align: left;">Form T.I.8</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>
   </div>

    <div  style="text-align: center" width="100%">
       <img src="admin-lte/dist/img/tz.jpg" alt="TZ LOGO"  style="max-height:110px;">
    </div>
    <br>
   <p style="font-size: 12pt;" class="align-center"><i>The Trustees Incorporation Act</i> (Cap. 318 R.E. 2002)</p>
   <br>

</div>

<div style="text-align: center;font-size: 15pt;"><b>CERTIFICATE OF INCORPORATION</b></div>
<div style="text-align: center;font-size: 14pt;"><b>NO. T{{$cert_number}}</b></div>
<br>
<br>
<div style="text-align: center;font-size: 13pt;"><b>THIS IS TO CERTIFY that</b></div>
<br>
<br>

<div style="text-align: center;font-size: 13pt;margin-right: 5pt; margin-left: 5pt;"><b>{{ strtoupper(optional($trustIncorporation->trustProposedTitle)->title) }}</b><div><br>


<p style="font-family: 'Times New Roman';word-spacing: 'normal';font-size: 12pt;margin-right: 15pt; margin-left: 15pt;line-height:1.7;">is  a body  incorporated under the  provisions of the  Trustees’ Incorporation Act (CAP.  318    R.E.  2002);  SUBJECT  to  the    following  conditions,  that  is  to  say  – First  that  such  body  corporate shall  not,  without first  obtaining my consent in writing acquire  any  estate or interest in Land, Finance, Shares, Monies, Security,  Stock or Other property  and  Secondly, that  such  body  corporate shall  not,  without like consent, use   or  permit or  suffer to  be  used   any  Land, Finance, Shares, Monies, Security, Stock or Other property vested in it otherwise than  in direct fulfilment of the  trusts for which  such  body corporate is established.</p>
<br><br>

<p style="font-size: 12pt ;margin-right: 15pt; margin-left: 15pt;">GIVEN at Dar es Salaam under my hand this {{date('j', strtotime($trustIncorporation->approved_date)) }}<sup>{{ date('S', strtotime($trustIncorporation->approved_date)) }}</sup> day of  {{ date('F', strtotime($trustIncorporation->approved_date)) }}, {{ date('Y', strtotime($trustIncorporation->approved_date)) }}.</p><br><br><br>

<!-- @if(!$registrarStatus)
 <p style="text-align: center">SGD</p>
@endif -->
<p  style="text-align: center;margin:0pt;padding:0;line-height:0;">
   &nbsp;  <img src="admin-lte/dist/img/frankceo.png" alt="Signature"  style="max-height:55px;max-width:175px;">
</p>
<!-- <p style="text-align: center;font-size: 14pt;margin:0pt;padding:0;line-height:0pt;">ANGELA K. ANATORY</p> -->
<p style="text-align: center;font-size: 14pt;margin:0pt;padding:0;line-height:0pt;">FRANK K. FRANK</p>
<p style="text-align: center;font-size: 13pt;"><b> <i>Administrator-General<i></b></p>


</htmlpageheader>


<htmlpagefooter name="letterfooter2">
  <div>
    <div class="align-left" style="width:100%;">
       <span id="text-overline" style="font-size: 8pt;"><b>RITA</b></span>-<span style="font-size: 7pt;">01</span>
    </div>
  </div>
</htmlpagefooter>

<style>

    #text-overline{
        display:inline-block;
        border-top:1px solid black;
        padding-top:3px;

    }
    <?php $css = file_get_contents(public_path('mpdf/css/pdf_page.css')); echo $css; ?>
</style>
