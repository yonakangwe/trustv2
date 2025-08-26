
<htmlpageheader name="letterheader">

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
        <p style="text-align:right">{{date('j') }}<sup>{{ date('S') }}</sup> {{ strtoupper(date('F')) }}, {{ date('Y') }}</b></p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <div style="margin-top:0.5cm;"></div>

  <div>
    <div class="align-left" style="width:80%;">
      <div  style="text-align: left" width="100%">
        <p>{{ $searchApplication->title}}&nbsp;{{ $searchApplication->first_name}}&nbsp;{{ $searchApplication->last_name }} </p>
        <p><b><u> {{ strtoupper(optional($searchApplication->region)->name) }}-{{ strtoupper(optional($searchApplication->country)->name) }} </u></b></p>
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
        <p style="text-align:center"><b><u>THE REGISTERED TRUSTEES OF {{ strtoupper(optional($trustIncorporation->trustProposedTitle)->title) }} </u></b></p>
        <p style="text-align:center"><b><u>OFFICIAL SEARCH </u></b></p>

      </div>
    </div>

    <div class="align-right" style="width:1%;">
      <div  style="text-align:right" width="100%">
        <p>&nbsp;</p>
      </div>
    </div>

  </div>
  <div style="clear: both;"></div>

  <p>>&nbsp;&nbsp;I acknowledge receipt for search of trust  dated {{date('j', strtotime($searchApplication->submitted_date)) }}<sup>{{ strtoupper(date('S', strtotime($searchApplication->submitted_date))) }}</sup> day of  {{ strtoupper(date('F', strtotime($searchApplication->submitted_date))) }}, {{ date('Y', strtotime($searchApplication->submitted_date)) }} the contents of which have been noted.</p>
  <p>2. According to the records in custody the Registered Trustees of {{ optional($trustIncorporation->trustProposedTitle)->title }} was registered on {{date('j', strtotime($trustIncorporation->approved_date)) }}<sup>{{ strtoupper(date('S', strtotime($trustIncorporation->approved_date))) }}</sup> day of  {{ strtoupper(date('F', strtotime($trustIncorporation->approved_date))) }}, {{ date('Y', strtotime($trustIncorporation->approved_date)) }} and issued a Certificate of Incorporation No.{{ $trustIncorporation->application_request_id }}</p>
  <p>3. The current registered trustees of {{ strtoupper(optional($trustIncorporation->trustProposedTitle)->title) }} are:-</p>
     <ol type="a">
       @foreach($trustIncorporation->trustees as $trustee)
       <li>{{ $trustee->first_name }} {{ $trustee->last_name }}</li>
       @endforeach
     </ol>
  <br><br>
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
