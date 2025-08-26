<?php
   $uniqueID = sha1(time().uniqid());
?>
<br>

<div class="row">
  <div class="col-md-12">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0 text-dark">TI.1 Applications Per Month  <b>{{ date('Y') }}</b></h5>
          </div><!-- /.col -->
          <div class="col-sm-2">
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Chart's container -->
    <div id="t11_applications_month_chart{{$uniqueID}}" style="height:300px;"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0 text-dark">TI.2 Applications Per Month  <b>{{ date('Y') }}</b></h5>
          </div><!-- /.col -->
          <div class="col-sm-2">
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Chart's container -->
    <div id="t12_applications_month_chart{{$uniqueID}}" style="height:300px;"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0 text-dark">TI.3 Applications Per Month  <b>{{ date('Y') }}</b></h5>
          </div><!-- /.col -->
          <div class="col-sm-2">
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Chart's container -->
    <div id="t13_applications_month_chart{{$uniqueID}}" style="height:300px;"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0 text-dark">TI.4 Applications Per Month  <b>{{ date('Y') }}</b></h5>
          </div><!-- /.col -->
          <div class="col-sm-2">
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Chart's container -->
    <div id="t14_applications_month_chart{{$uniqueID}}" style="height:300px;"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0 text-dark">TI.6 Applications Per Month  <b>{{ date('Y') }}</b></h5>
          </div><!-- /.col -->
          <div class="col-sm-2">
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Chart's container -->
    <div id="t16_applications_month_chart{{$uniqueID}}" style="height:300px;"></div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h5 class="m-0 text-dark">TI.7 Applications Per Month  <b>{{ date('Y') }}</b></h5>
          </div><!-- /.col -->
          <div class="col-sm-2">
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <!-- Chart's container -->
    <div id="t17_applications_month_chart{{$uniqueID}}" style="height:300px;"></div>
  </div>
</div>

<script src="{{ asset('js/echarts.min.js') }}"></script>
<script src="{{ asset('js/chart.min.js') }}"></script>
<script src="{{ asset('js/chartisan_chartjs.umd.js') }}"></script>

<script>

$(document).ready(function(){

(function() {

  const chart11 = new Chartisan({
  el: '#t11_applications_month_chart{{$uniqueID}}',
  url: '{!! route('admin.t11_dashboard.chart') !!}',
  hooks: new ChartisanHooks()
  .beginAtZero()
  .colors(['blue', 'green','red'])
  .borderColors()
  .datasets([{ type: 'bar', fill: false }]),
  });

})();

(function() {

  const chart12 = new Chartisan({
  el: '#t12_applications_month_chart{{$uniqueID}}',
  url: '{!! route('admin.t12_dashboard.chart') !!}',
  hooks: new ChartisanHooks()
  .beginAtZero()
  .colors(['blue', 'green','red'])
  .borderColors()
  .datasets([{ type: 'bar', fill: false }]),
  });

})();

(function() {

  const chart13 = new Chartisan({
  el: '#t13_applications_month_chart{{$uniqueID}}',
  url: '{!! route('admin.t13_dashboard.chart') !!}',
  hooks: new ChartisanHooks()
  .beginAtZero()
  .colors(['blue', 'green','red'])
  .borderColors()
  .datasets([{ type: 'bar', fill: false }]),
  });

})();

(function() {

  const chart14 = new Chartisan({
  el: '#t14_applications_month_chart{{$uniqueID}}',
  url: '{!! route('admin.t14_dashboard.chart') !!}',
  hooks: new ChartisanHooks()
  .beginAtZero()
  .colors(['blue', 'green','red'])
  .borderColors()
  .datasets([{ type: 'bar', fill: false }]),
  });

})();


(function() {

  const chart16 = new Chartisan({
  el: '#t16_applications_month_chart{{$uniqueID}}',
  url: '{!! route('admin.t16_dashboard.chart') !!}',
  hooks: new ChartisanHooks()
  .beginAtZero()
  .colors(['blue', 'green','red'])
  .borderColors()
  .datasets([{ type: 'bar', fill: false }]),
  });

})();

(function() {

  const chart17 = new Chartisan({
  el: '#t17_applications_month_chart{{$uniqueID}}',
  url: '{!! route('admin.t17_dashboard.chart') !!}',
  hooks: new ChartisanHooks()
  .beginAtZero()
  .colors(['blue', 'green','red'])
  .borderColors()
  .datasets([{ type: 'bar', fill: false }]),
  });

})();


});
</script>
