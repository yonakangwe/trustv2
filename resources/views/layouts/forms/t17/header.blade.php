
<htmlpageheader name="letterheader">
  <br><br><br>
<div>
  <div class="align-left" style="width:20%;">
    <div  style="text-align: left" width="100%">
       <img src="admin-lte/dist/img/tz.jpg" alt="TZ LOGO"  style="max-height:60px;">
    </div>
  </div>
  <p class="align-center"  style="width:60%;"><b>THE UNITED REPUBLIC OF TANZANIA<br> MINISTRY OF CONSTITUTIONAL AFFAIRS AND JUSTICE</b></p>
  <div class="align-right" style="width:20%;">
    <div  style="text-align: right" width="100%">
       <img src="admin-lte/dist/img/rita.png" alt="RITA LOGO"  style="max-height:60px">
        <p style="text-align: right;font-size: 8pt;"><b>Form T.I.7</b></p>
    </div>
  </div>
</div>
<div style="clear: both;"></div>

<div style="margin-top:0cm; text-align: center"><b>REGISTRATION INSOLVENCY AND TRUSTEESHIP AGENCY (RITA)</b></div>
<div style="margin-top:0.1cm; text-align: center"><b><u>THE TRUSTEES INCORPORATION ACT [CAP 318-R.E 2002]</u></b></div>

<div style="margin-top:0.5cm; text-align: center;"><b>(Section 19)</b></div>
<div style="margin-top:0.1cm; text-align: center;"><b>NOTIFICATION OF CHANGE OF TRUST</div>


<div >
  <div class="align-left" style="width:88%;">
     <p style="font-family:Times New Roman;font-size:12px;">1. Notice is hereby given<br>
     <b>{{ $title }}</b></p>
  </div>
  <div class="align-right" style="width:12%;margin-left: 0.3cm;">
    <br>
    <span  style="font-size: 9pt;">(Name of body corporate)</span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
  <div >
    <div class="align-left" style="width:100%;">
     <p>that the power and duties of the trustees thereof, or their appointment and tenure of office, or the trusts to which they are subject, have been changed as follows:-</p>
     <p>Date of Change <b>{{ date('j', strtotime($t17Application->date_change)) }}<sup>{{ date('S', strtotime($t17Application->date_change)) }}</sup>day of {{ date('F', strtotime($t17Application->date_change)) }} {{ date('Y', strtotime($t17Application->date_change)) }}</b></p>
   </div>
  </div>
<div style="clear: both;"></div>

<br>
  <div class="align-left" style="width:88%;">
    <p style="font-family:Times New Roman;font-size:12px;">Form of Change </p>
    <p><b>{{ $t17Application->form_change }}</b></p>
 </div>
  <div class="align-right" style="width:12%;margin-left: 0.3cm;">
    <br>
    <span  style="font-size: 9pt;">(Given details of resolutions,deed,order, ect.,by which change was effected)</span>
  </div>
</div>
<div style="clear: both;"></div>

<br>
  <div class="align-left" style="width:88%;">
    <p style="font-family:Times New Roman;font-size:12px;">Effect of Change </p>
    <p><b>{{ $t17Application->effect_change }}</b></p>
 </div>
  <div class="align-right" style="width:12%;margin-left: 0.3cm;">
    <br>
    <span  style="font-size: 9pt;">(Given full particulars of new provisions)</span>
  </div>
</div>
<div style="clear: both;"></div>




<br><br>
<p style="text-align:center;">Dated this...................{{ date('j') }}<sup>{{ date('S') }}</sup>.....................................day of..................................{{ date('F') }}.......................{{date('Y')}}</p>

<br><br>
<div>
  <div class="align-left" style="width:50%;">
    <br><br>
  </div>
  <div class="align-right" style="width:50%;margin-left: 0.3cm;">
      <span>Name Of Trustee</span>........................................................<br><br>
      <span >Signature....................................................................</span>
  </div>
</div>
<div style="clear: both;"></div>


<br><br>
<div>
  <div class="align-left" style="width:50%;">
    <br><br>
  </div>
  <div class="align-right" style="width:50%;margin-left: 0.3cm;">
      <span>Name Of Trustee</span>........................................................<br><br>
      <span >Signature....................................................................</span>
  </div>
</div>
<div style="clear: both;"></div>

</htmlpageheader>


<htmlpagefooter name="letterfooter2">
 <span style="text-decoration:overline;padding-top: 10px;">RITA-07</span>
</htmlpagefooter>

<style>
    <?php $css = file_get_contents(public_path('mpdf/css/pdf_page.css')); echo $css; ?>
</style>
