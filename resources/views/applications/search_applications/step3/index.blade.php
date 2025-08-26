@extends('layouts.search')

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
  <div class="col-md-12">
      <div class="card card-default">
         <div class="card-header">
          <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Search Application Details</h4>
          </div>
         <div class="card-body">
             <p>Please copy and use the below applicatin ID to search for your application details after your search request has been processed <h3>{{ $applicationID }}</h3></p>
             <p>Application Fee :</p>
             <p>Control Number :</p>
             <p>Payment Status :</p>
         </div>

         <div class="card-footer">
           <div class="row">
             <!-- To the right -->
             <div class="float-right d-none d-sm-inline">
               RITA
             </div>
             <!-- Default to the left -->
               <strong>Copyright &copy; {{ date('Y')}} - {{ date('Y') + 1 }} <a href="#">RITA Information System</a>.</strong> All rights reserved.
           </div>
        </div>
        </div>
    </div>
  </div>
</div>

@endsection
