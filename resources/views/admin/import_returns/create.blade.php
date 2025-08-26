<?php  ?>@extends('layouts.master')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">  </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#"></a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')
<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-12 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
    <div class="card card-default">
          <div class="card-header">
            <h5  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Trust Returns Due</h5>
            <div class="btn-group btn-group-sm float-right" role="group">
                <a href="{{ route('admin.trust_returns_import.download') }}"
                        class="btn btn-success"
                        title="{{ trans('districts.create') }}">
                        <i class=" fas fa-fw fa-plus" aria-hidden="true"></i>Download OutStanding Trust Returns
                </a>
            </div>
          </div>
        <div class="card-body">
          <h5>Excel should contain the following columns with a given format(Amount should not contain comma(,))</h5>
          <div class="row">
              <div class="col-md-1"><b>S/No</b></div>
              <div class="col-md-1"><b>ID</b></div>
              <div class="col-md-2"><b>Trust</b></div>
              <div class="col-md-2"><b>Return</b></div>
              <div class="col-md-2"><b>Penalty</b></div>
              <div class="col-md-2"><b>Total</b></div>
              <div class="col-md-2"><b>Date(2022-12-30)</b></div>
            </div>
            <br>

         <form action="{{ route('admin.trust_returns_import.store') }}" method="POST" id="import_returns_form_id{{$uniqueID}}" enctype="multipart/form-data">
             @csrf
             @include('admin.import_returns.form',[])
         </div>
      <div class="card-footer">
         <div class="row">
          <div class="col-md-4">
               <button type="submit" class="btn btn-block btn-primary">Upload |<i class="fa fa-angle-double-right"></i> </button>
           </div>
             <div class="col-md-4"></div>
            <div class="col-md-4"></div>

           </form>
         </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('js')
<script>

</script>
@endsection
