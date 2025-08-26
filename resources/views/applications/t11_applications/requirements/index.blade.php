@extends('layouts.master')

@section('breadcrumb')
<div class="row mb-2">
    <div class="col-sm-6">
    <h1 class="m-0 text-dark">  </h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">{{ Breadcrumbs::render('t11application.step1.index') }}</a></li>
    </ol>
    </div><!-- /.col -->
</div><!-- /.row -->
@endsection

@section('content')
<div class="row">
    <div class="col-md-2 tab-registration-menu hidden-xs">
       @include('applications.t11_applications.partials.left_navbar')
    </div>
    <div class="col-md-10 tab-registration-body" style="margin-top: 1px;  padding-right: 1px">
     <div class="card card-default">
        <div class="card-header">
          <h3 class="card-title">T1.1 Application Requirements</h3>
        </div>
     <div class="card-body">
        <div class="row">
          <h5><b>Requirements /Procedure</b></h5><br>
          <h6 class="text-dark"><img src="{{asset('assets/icons/one.png')}}" style="width: 20px;" alt=""> Submit Application <b>Form TI .1</b> and
               <b>Annexture "A"</b> accompanied by Trust Deed Constitution of the bodies seeking incorporation.</h6>
          <h6 class="text-dark"><img src="{{asset('assets/icons/two.png')}}" style="width: 20px;" alt=""> Passport size photo of proposed trustees.</h6>
          <h6 class="text-dark"><img src="{{asset('assets/icons/three.png')}}" style="width: 20px;" alt=""> Recommendation Letter from District Commissioner Office of the District in
              which the intended body corporate has its headquarters.</h6>
          <h6 class="text-dark"><img src="{{asset('assets/icons/four.png')}}" style="width: 20px;" alt=""> Recommendation Letter from the relevant Sectoral Government Institutions if applicable.</h6>
          <h6 class="text-dark"><img src="{{asset('assets/icons/five.png')}}" style="width: 20px;" alt=""> Recommendation Letter from relevant supreme religious Institutions if the applicant is a religious organization/body.</h6>
          <h6 class="text-dark"><img src="{{asset('assets/icons/six.png')}}" style="width: 20px;" alt=""> Pay appropriate fee (current fee rate <b> Tshs 200,000/=</b>).</h6>
        </div>
      </div>
       <div class="card-footer">
           <div class="row">
             <div class="col-md-4"></div>
             <div class="col-md-4"></div>
             <div class="col-md-4">
                 <a  href="{{ route('t11application.step2.edit') }}" class="btn btn-block btn-primary">Continue|<i class="fa fa-angle-double-right"></i> </a>
             </div>
           </div>
       </div>
    </div>
  </div>
</div>
@endsection
