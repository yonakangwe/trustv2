<?php
 $uniqueID = sha1(time().uniqid());
?>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('role_id') ? 'has-error' : '' }}">
        <label for="role_id" class="control-label col-md-6">Send To:</label>
        <div class="col-md-12">

          <select class="form-control select2bs4" id="role_id" name="role_id" onchange="get_role_id{{$uniqueID}}($(this).val())" required>
             <option value="" style="display: none;" disabled selected>Select Role</option>
              @foreach ($roles as $key => $role)
    			    <option value="{{ $key }}">
    			    	{{ $role }}
    			    </option>
    		    	@endforeach
            </select>

        </div>
    </div>
  </div>
</div>


<div class="row" id="users{{$uniqueID}}">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('user_id') ? 'has-error' : '' }}">
        <label for="user_id" class="control-label col-md-6">UserName:</label>
        <div class="col-md-12">
          <select class="form-control select2bs4" name="user_id" id="list_users{{$uniqueID}}">
             <option value="" disabled="true" selected="true">----</option>
          </select>
        </div>
    </div>
  </div>
</div>



<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('comments') ? 'has-error' : '' }}">
        <label for="comments" class="control-label col-md-6">Comments</label>
        <div class="col-md-12">
          <input type="hidden" name="id" value="{{$trustApplicationProgressID}}">
            <textarea class="form-control" cols="50" rows="10" name="comments" id="comments"  required="true" placeholder=""></textarea>
            {!! $errors->first('comments', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>


<script>

$(function(){
  $("#users{{$uniqueID}}").hide();
});

function get_role_id{{$uniqueID}}(roleID){
  if(roleID == 2){
    $("#users{{$uniqueID}}").hide();
  }else{
    $("#users{{$uniqueID}}").show();
    view_users{{$uniqueID}}(roleID);
  }
}


function view_users{{$uniqueID}}(roleID) {
  $('#list_users{{$uniqueID}}').html('<div class="loader-sm"></div>');
        let request = $.post("{{ route('admin.consent_land_application_action.view_user') }}",{roleID:roleID,
            _token:"{{csrf_token()}}"});
        request.done(function (e) {
            $('#list_users{{$uniqueID}}').html(e);
        });
        request.fail(function(jqXHR, exception){
          var msg = '';
          if (jqXHR.status === 0) {
              msg = '<span style="color:red;"><b>Not connected.\n Verify Network.</b></span>';
          }else if (jqXHR.status == 401) {
              msg = '<span style="color:red;"><b>Unauthorized.[401]</b></span>';
          }else if (jqXHR.status == 403) {
              msg = '<span style="color:red;"><b>This action is unauthorized.[403(Forbidden)]</b></span>';
          } else if (jqXHR.status == 404) {
              msg = '<span style="color:red;"><b>Requested page not found.[404]</b></span>';
          } else if (jqXHR.status == 500) {
              msg = '<span style="color:red;"><b>Internal Server Error [500].</b></span>';
          } else if (exception === 'parsererror') {
              msg = '<span style="color:red;"><b>Requested JSON parse failed.</b></span>';
          } else if (exception === 'timeout') {
              msg = '<span style="color:red;"><b>Time out error.</b></span>';
          } else if (exception === 'abort') {
              msg = '<span style="color:red;"><b>Ajax request aborted.</b></span>';
          } else {
              msg = '<span style="color:red;"><b>Uncaught Error.\n' + jqXHR.responseText+'</b></span>';
          }
          $('#list_users{{$uniqueID}}').html(msg);

      });//fail
}

</script>
