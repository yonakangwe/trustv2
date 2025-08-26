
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
    <div class="align-center" style="width:100%;">
      <div  style="text-align: left" width="100%">
        <p style="text-align:center"><h4><u> RETURN OF TRUSTEES PAYMENT RECEIPT</u></h4></p>
      </div>
    </div>
    <p>Execution of this payment receipt serves as approval of the correctness of the details by the applicant for the particalur service.</p>

  </div>
  <div style="clear: both;"></div>

  <div style="margin-top:0.5cm;"></div>

  <div>

      <div class="align-left" style="width:80%;">
        <div  style="text-align: left" width="100%">
          <p><b>TRUSTEES NAME :</b> {{ optional($trustIncorporation->trustProposedTitle)->title }}</p>
          <br>



          <p><b>BILL ID :</b>{{ $trustApplicationInvoice->bill_id }}</p>
            <br>
          <p><b>CONTROL NUMBER:</b> {{ $trustApplicationInvoice->control_number }}</p>
            <br>
          <p><b>PAYMENT RECEIPT:</b> {{ $trustApplicationInvoice->payment_receipt }}</p>
            <br>
          <p><b>PAYMENT DATE:</b> {{ $trustApplicationInvoice->payment_date }}</p>
            <br>

            <p><b>START DATE :</b>{{ $t15Application->start_date }}</p>
              <br>

            <p><b>END DATE :</b>{{ $t15Application->end_date }}</p>
              <br>

          <p><b>BILL AMOUNT:</b> {{ number_format($trustApplicationInvoice->bill_amount) }}/=</p>
            <br>
          <p><b>PAID AMOUNT:</b> {{ number_format($trustApplicationInvoice->paid_amount) }}/=</p>
        </div>
      </div>


  </div>



</htmlpageheader>


<htmlpagefooter name="letterfooter2">
  <div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; font-family: sans-serif; ">
      This report was generated on {DATE jS F Y} | Page {PAGENO} of {nbpg}
  </div>
</htmlpagefooter>

<style>
    <?php $css = file_get_contents(public_path('mpdf/css/pdf_page.css')); echo $css; ?>
</style>
