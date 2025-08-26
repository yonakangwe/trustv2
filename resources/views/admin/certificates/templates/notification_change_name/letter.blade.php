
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
      <div style="text-align: left" width="100%">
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
        <p style="text-align:center"><b><u>APPLICATION FOR NOTIFICATION OF A CHANGE OF NAME (FORM T.I.3) </u></b></p>

      </div>
    </div>

    <div class="align-right" style="width:1%;">
      <div  style="text-align:right" width="100%">
        <p>&nbsp;</p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <p>&nbsp;&nbsp;&nbsp;&nbsp;Kindly refer to the above heading.</p>

  <p>2. I acknowledge receipt of Notification of a change of name Form T.I.3 together with attachments enclosed with a payment of Tshs. {{ number_format($trustApplicationInvoice->paid_amount) }}/= as
    seen in receipt number {{ $trustApplicationInvoice->payment_receipt }} dated {{date('j', strtotime($trustApplicationInvoice->payment_date)) }}<sup>{{ date('S', strtotime($trustApplicationInvoice->payment_date)) }}</sup> {{ date('F', strtotime($trustApplicationInvoice->payment_date)) }}, {{ date('Y', strtotime($trustApplicationInvoice->payment_date)) }}, the contents of which have been noted.</p>

  <p>3. I wish to inform you that the forms appears to be in order and the same has been placed in our office records. You are new name is now officially known as <br>

    {{ optional($trustIncorporation->trustProposedTitle)->title }}

  <p>&nbsp;&nbsp; Kindly be informed.</p><br>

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
