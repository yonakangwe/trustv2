@extends('layouts.master')

@section('content')

@section('breadcrumb')
    <div class="row mb-2">
        <div class="col-sm-6">
        <h1 class="m-0 text-dark">  </h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item">Change password</li>
        </ol>
        </div><!-- /.col -->
    </div><!-- /.row -->
@endsection

@section('content')
<div class="row justify-content-center">


<div class="col-md-12">

    <div class="card card-default">
        <!-- card-header -->
        <div class="card-header">
            <h4  class="my-1 float-left"> <i class="fas fa-info-circle blue"></i>&nbsp;Change Password</h4>
             <div class="btn-group btn-group-sm float-right" role="group">
               <span style="color:red">Please make sure your password has a minimum of 8 character and with aleast 1 special character,1 numeric value, 1 capital letter example trust@RITA123</span>

            </div>
        </div>

        <div class="card-body">
        <div class="row">
              <div class="col-md-12">
                    @if(Session::has('success_message'))
                       <div class="alert alert-success">
                           <span class="glyphicon glyphicon-ok"></span>
                           {!! session('success_message') !!}

                           <button type="button" class="close" data-dismiss="alert" aria-label="close">
                               <span aria-hidden="true">&times;</span>
                           </button>

                       </div>
                   @endif
                   @if ($errors->any())
                       <ul class="alert alert-danger">
                           @foreach ($errors->all() as $error)
                               <li>{{ $error }}</li>
                           @endforeach
                       </ul>
                   @endif
                     <form id="change_user_password_form" action="{{ route('reset_password') }}" method="POST" name="change_user_password_form" accept-charset="UTF-8" class="form-horizontal">

                         @csrf
                         @include('admin.users.accounts.form')
                         <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <input class="btn btn-primary btn-submit-editing-user-password" type="submit" value="reset password">
                            </div>
                        </div>

                     </form>

              </div><!--col-->
            </div><!--row-->
        </div><!--card body-->

        <div class="card-footer">

        </div>


    </div>

   </div>
   <!-- col -->
</div>
<!-- row -->


@endsection

@section('js')

@endsection
