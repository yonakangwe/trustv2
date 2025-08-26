
<htmlpageheader name="letterheader">
<br><br><br>
  <div>
    <div class="align-left" style="width:18%;">
      <div  style="text-align: left" width="100%">
         <img src="admin-lte/dist/img/tz.jpg" alt="TZ LOGO"  style="max-height:60px;">
      </div>
    </div>
      <p class="align-center"  style="width:64%;">
        <b>THE UNITED REPUBLIC OF TANZANIA<br> MINISTRY OF CONSTITUTIONAL AND LEGAL AFFAIRS <br>REGISTRATION INSOLVENCY AND TRUSTEESHIP AGENCY (RITA) </b>
      </p>

    <div class="align-right" style="width:18%;">
      <div  style="text-align: right" width="100%">
         <img src="admin-lte/dist/img/rita.png" alt="RITA LOGO"  style="max-height:60px">

      </div>
    </div>
  </div>
  <div style="clear: both;"></div>

  <div>
    <div class="align-left" style="width:40%;">
      <div  style="text-align: left" width="100%">
        <p><b>Telegraphic Address: "HATI" DSM.</b></p>
        <p><b>Telephone: 022-2924180/181</b></p>
        <p><b>Fax: 022-29824182</b></p>
        <p><b>Website: <u>www.rita.go.tz</u></b></p>
        <p><b><i>In reply please quote:</i></b></p>
      </div>
    </div>

    <div class="align-center"  style="width:20%;">&nbsp;</div>

    <div class="align-right" style="width:40%;">
      <div  style="text-align:right" width="100%">
        <p style="text-align:right"><b>Office of the Administrator General,</b></p>
        <p style="text-align:right"><b>P.O Box 9183,</b></p>
        <p style="text-align:right"><b>4 Makunganya Street/Simu</b></p>
        <p style="text-align:right"><b>111304 Dar es Salaam</b></p>
        <p style="text-align:right"><b>TANZANIA.</b></p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <div style="margin-top:0.5cm;"></div>

  <div>
    <div class="align-left" style="width:40%;">
      <div  style="text-align: left" width="100%">
        <p>ADG/T1.281629</p>
      </div>
    </div>

    <div class="align-center" style="width:20%;">&nbsp;</div>

    <div class="align-right" style="width:40%;">
      <div  style="text-align:right" width="100%">
        <p style="text-align:right">{{date('j',strtotime($trustApplicationInvoice->payment_date)) }}<sup>{{ date('S',strtotime($trustApplicationInvoice->payment_date)) }}</sup> {{ strtoupper(date('F',strtotime($trustApplicationInvoice->payment_date))) }}, {{ date('Y',strtotime($trustApplicationInvoice->payment_date)) }}</b></p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <div style="margin-top:0.5cm;"></div>

  <div>
    <div class="align-left" style="width:80%;">
      <div  style="text-align: left" width="100%">
        <p>{{ optional($trustIncorporation->trustProposedTitle)->title }}</p>
        <p>P.O. BOX {{ optional($trustIncorporation->trustPostalAddress)->box_number }}</p>
        <p><b><u> {{ strtoupper(optional($trustIncorporation->trustPostalAddress->ward->district->region)->name) }}-{{ strtoupper(optional($trustIncorporation->trustPostalAddress->country)->name) }} </u></b></p>
      </div>
    </div>

    <div class="align-center" style="width:10%;">&nbsp;</div>

    <div class="align-right" style="width:10%;">
      <div  style="text-align:right" width="100%">
      </div>
    </div>

  </div>

  <div style="clear: both;"></div>
  <div style="margin-top:0.5cm;"></div>

  <div>
    <div class="align-left" style="width:1%;">
      <div  style="text-align: left" width="100%">
        <p>&nbsp;</p>
      </div>
    </div>

    <div class="align-center" style="width:98%;">
      <div  style="text-align:center" width="100%">
        <p style="text-align:center">RE:<b><u>THE TRUSTEES INCORPORATION ACT (CAP. 318 R.E 2002) </u></b></p>
        <p style="text-align:center"><b><u>THE REGISTERED TRUSTEES OF {{ optional($trustIncorporation->trustProposedTitle)->title }} </u></b></p>
        <p style="text-align:center"><b><u>RETURN OF TRUSTEES FORM (T.I.5) </u></b></p>

      </div>
    </div>

    <div class="align-right" style="width:1%;">
      <div  style="text-align:right" width="100%">
        <p>&nbsp;</p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <p>&nbsp;&nbsp;&nbsp;&nbsp;Kindly refer to the above heading</p>
  <p>2. I acknowledge receipt of Form T.I.5 for Returns of Trustees  with a payment of Tshs. {{ number_format($trustApplicationInvoice->paid_amount) }}/= as seen on the attached receipt No. {{ $trustApplicationInvoice->payment_receipt }} dated {{date('j', strtotime($trustApplicationInvoice->payment_date)) }}<sup>{{ date('S', strtotime($trustApplicationInvoice->payment_date)) }}</sup> {{ date('F', strtotime($trustApplicationInvoice->payment_date)) }}, {{ date('Y', strtotime($trustApplicationInvoice->payment_date)) }}, the contents of which have been noted.</p>
  <p>3. The Returns of Trustees Form T.I.5 appears to be in order and has been placed in our custody. Note that trustees are required to file returns Form T.I.5 annually and pay the prescribed fee in {{ date('F', strtotime($t15Application->end_date)) }}</p><br>
  <p>Kindly be informed.</p><br>
  <p  style="text-align: center;margin:0pt;padding:0;line-height:0;">
     &nbsp;  <img src="admin-lte/dist/img/frankceo.png" alt="Signature"  style="max-height:55px;max-width:175px;">
  </p>
  <p style="text-align: center;font-size: 14pt;margin:0pt;padding:0;line-height:0pt;">FRANK K. FRANK</p>
  <p style="text-align: center"><b> ADMINISTRATOR GENERAL AND CHIEF EXECUTIVE OFFICER.</b> </p>



</htmlpageheader>


<htmlpagefooter name="letterfooter2">
</htmlpagefooter>

<style>
    <?php $css = file_get_contents(public_path('mpdf/css/pdf_page.css')); echo $css; ?>
</style>
