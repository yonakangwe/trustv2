<htmlpageheader name="letterheader">
  <div style="text-align: center" width="100%">
     <img src="{{ public_path('admin-lte/dist/img/rita.png')}}" alt="RITA LOGO"  style="max-height:75px">
  </div>

  <div style="margin-top:0.5cm; text-align: center"><b>{{ $title }}</b></div>
  <div style="margin-top:0.5cm; text-align: center; border-top: 1px solid;  border-bottom: 1px solid">{{ $heading }}</div>

</htmlpageheader>

<htmlpagefooter name="letterfooter2">
    <div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; font-family: sans-serif; ">
        This report was generated on {DATE jS F Y} | Page {PAGENO} of {nbpg}
    </div>
</htmlpagefooter>


<style>
<?php $css = file_get_contents(public_path('mpdf/css/pdf_page.css')); echo $css; ?>
</style>
