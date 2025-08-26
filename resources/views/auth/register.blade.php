@extends('layouts.app')

@section('content')


<div class="modal fade" id="terms-conditions">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Terms and Conditions</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
      </div>
      <div class="modal-body">
      <p>
        I declare and verify that all information given above are correct and true to the best of my
        knowledge and anything that will be discovered to be contrary, I be subjected to the Legal
        Consequences according to the Laws of Trustees Incorporation.
        &hellip;
      </p>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<div class=" register-page">
<div class="register-box">
  <div class="register-logo">
    <!-- <a href=""><b>TRUS</b>TEES</a> -->
  </div>

  <div class="card">
    <div class="card-body register-card-body">

      <p class="login-box-msg"> <img src="{{ asset('images/rita-logo.png') }}" alt="RITA" height="100px" width="100px" ></p>
        <p class="login-box-msg"><b>TRUSTEES MANAGEMENT SYSTEM</b></p>

      <form  method="post" id='register-new-user-form'>
      {{ csrf_field() }}
        <div class="input-group mb-1 {{ $errors->has('name') ? 'has-error' : '' }}">
          <textarea name="name" id="name" cols="45" rows="2" placeholder="Name of Trust"></textarea>
        </div>
        {!! $errors->first('name', '<p class="help-block"  style="color:red;">:message</p>') !!}

        <div class="input-group mb-1 {{ $errors->has('phone_number') ? 'has-error' : '' }}">
          <input type="text" class="form-control" name="phone_number" placeholder="0756XXXXXXX" minlength="10" maxlength="10" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
        {!! $errors->first('phone_number', '<p class="help-block"  style="color:red;">:message</p>') !!}

        <div class="input-group mb-1 {{ $errors->has('email') ? 'has-error' : '' }}">
          <input type="email" class="form-control" name="email" placeholder="Email" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        {!! $errors->first('email', '<p class="help-block"  style="color:red;">:message</p>') !!}
        <div class="input-group mb-1 {{ $errors->has('password') ? 'has-error' : '' }}">
          <input type="password" class="form-control" name="password" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        {!! $errors->first('password', '<p class="help-block"  style="color:red;">:message</p>') !!}
        <div class="input-group mb-1 {{ $errors->has('password') ? 'has-error' : '' }}">
          <input type="password" class="form-control" name="password_confirmation" placeholder="Retype password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="agreeTerms" name="terms" value="agree" required>
              <label for="agreeTerms">
               I agree to the <a href="#"  data-toggle="modal" data-target="#terms-conditions">terms</a>
              </label>
            </div>
          </div>

          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block" style="background-color:#315c72 !important">Register</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <a href="{{ route('login') }}" class="text-center">I already have a membership</a>


    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<div class="footer" >
    <!-- <hr> -->
     &copy; {{ date('Y')}}   Powered By RITA
</div>

</div>
<!-- /.register-page -->
@endsection

@section('js')
<script>
    $(document).ready(function(){
        function sleep (time) {
            return new Promise((resolve) => setTimeout(resolve, time));
        }
        $('#register-new-user-form').on('submit', function(event){
        event.preventDefault();

            let $request = $.ajax({
            url:'{!! route('register') !!}',
            method:"POST",
            data:new FormData(document.getElementById('register-new-user-form')),
            dataType:'JSON',
            contentType: false,
            cache: false,
            processData: false
            });

            $request.done(function(e){
                  var msgs ="";
                    if(!e.error){
                      toastr.success(e.messages[0]);
                        sleep(1500).then(() => {
                            window.location.href = e.redirect;
                        });
                     }
                     else{
                        for(var i = 0; i < (e.messages).length; i++){
                          toastr.error(e.messages[i]);
                        }
                    }
                });
                $request.fail(function(jqXHR, exception){
                var msg = '';
                if (jqXHR.status === 0) {
                    msg = '<span style="color:white;"><b>Not connected.\n Verify Network.</b></span>';
                }else if (jqXHR.status == 401) {
                    msg = '<span style="color:white;"><b>Unauthorized.[401]</b></span>';
                }else if (jqXHR.status == 403) {
                    msg = '<span style="color:white;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
                } else if (jqXHR.status == 404) {
                    msg = '<span style="color:white;"><b>Requested page not found.[404]</b></span>';
                } else if (jqXHR.status == 500) {
                    msg = '<span style="color:white;"><b>Internal Server Error [500].</b></span>';
                } else if (exception === 'parsererror') {
                    msg = '<span style="color:white;"><b>Requested JSON parse failed.</b></span>';
                } else if (exception === 'timeout') {
                    msg = '<span style="color:white;"><b>Time out error.</b></span>';
                } else if (exception === 'abort') {
                    msg = '<span style="color:white;"><b>Ajax request aborted.</b></span>';
                } else {
                    msg = '<span style="color:white;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
                }

                    toastr.error(msg);

            });

        });

    });
</script>
@endsection
