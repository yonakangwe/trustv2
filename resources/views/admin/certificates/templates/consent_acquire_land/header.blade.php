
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
          <p style="text-align: right;font-size: 8pt;"><b></b></p>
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
        <p>{{ $applicationID }}</p>
      </div>
    </div>

    <div class="align-center" style="width:20%;">&nbsp;</div>

    <div class="align-right" style="width:40%;">
      <div  style="text-align:right" width="100%">
        <p style="text-align:right">{{date('j') }}<sup>{{ date('S') }}</sup> {{ strtoupper(date('F')) }}, {{ date('Y') }}</b></p>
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
        <p style="text-align:center"><b><u>{{ optional($trustIncorporation->trustProposedTitle)->title }} </u></b></p>
        <p style="text-align:center"><b><u>APPLICATION FOR CONSENT TO ACQUIRE INTEREST IN LAND  </u></b></p>
        @foreach($consentApplication->landDetails as $landDetail )
        <p style="text-align:center"><b><u>{{ strtoupper($landDetail->description) }} </u></b></p>
        @endforeach
       

      </div>
    </div>

    <div class="align-right" style="width:1%;">
      <div  style="text-align:right" width="100%">
        <p>&nbsp;</p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <p>&nbsp;&nbsp;&nbsp;&nbsp;I acknowledge receipt of your letter dated {{date('j', strtotime($consentApplication->submitted_date)) }}<sup>{{ date('S', strtotime($consentApplication->submitted_date)) }}</sup> day of  {{ ucfirst(date('F', strtotime($consentApplication->submitted_date))) }}, {{ date('Y', strtotime($consentApplication->submitted_date)) }} together with enclosures as therein.</p>
  <p>2. By my signature hereto, I indicate my consent to the body corporate as named above in the heading of this letter acquiring an interest in above mentioned property on condition that such body corporate shall not use or permit or suffer to be used any land vested in it other than in direct fulfillment of the trusts for which such body corporate was established..</p>
  <p>3. My official receipt No.{{ $trustApplicationInvoice->payment_receipt }}  dated {{date('j', strtotime($trustApplicationInvoice->payment_date)) }}<sup>{{ date('S', strtotime($trustApplicationInvoice->payment_date)) }}</sup> day of  {{ ucfirst(date('F', strtotime($trustApplicationInvoice->payment_date))) }}, {{ date('Y', strtotime($trustApplicationInvoice->payment_date)) }}  for Tshs. {{ $trustApplicationInvoice->paid_amount }}/= being the appropiate consent fees paid have been already dispatched to you.</p><br>
  <p  style="text-align: center;margin:0pt;padding:0;line-height:0;">
     &nbsp;  <img src="admin-lte/dist/img/frankceo.png" alt="Signature"  style="max-height:55px;max-width:175px;">
  </p>
  <p style="text-align: center;font-size: 14pt;margin:0pt;padding:0;line-height:0pt;">FRANK K. FRANK</p>
  <p style="text-align: center"><b> ADMINISTRATOR GENERAL AND CHIEF EXECUTIVE OFFICER.</b> </p>

  <p><b>c.c</b> The Asst. Commissioner for Land</p>
  <p><b>c.c</b> The Asst. Registrar for Titles</p>
  <p><b>c.c</b> The District Director</p>
  <p><b>{{ strtoupper(optional($consentApplication->district->region)->name) }},{{ strtoupper(optional($consentApplication->district)->name) }}</b></p>
</htmlpageheader>


<htmlpagefooter name="letterfooter2">
</htmlpagefooter>

<style>
    <?php $css = file_get_contents(public_path('mpdf/css/pdf_page.css')); echo $css; ?>
</style>
