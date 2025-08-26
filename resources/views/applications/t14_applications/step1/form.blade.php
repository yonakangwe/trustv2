<?php
   $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-10">
    <div class="form-group {{ $errors->has('status') ? 'has-error' : '' }}">
        <label for="status" class="control-label">Select Status</label>
        <div class="col-md-10">
          <select class="form-control select2bs4" id="status_id{{$uniqueID}}" name="status" required>
          <option value="" style="display: none;" {{ old('status', optional($trustee)->status ?: '') == '' ? 'selected' : '' }} disabled selected>Select status</option>
            	@foreach($statuses as $key => $status)
    			    <option value="{{ $key }}" {{ old('status', optional($trustee)->status) == $key ? 'selected' : '' }}>
    			    	{{ $status }}
    			    </option>
    		     	@endforeach
            </select>
            {!! $errors->first('status', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
<div class="row">
<div class="col-md-10">
  <div class="form-group {{ $errors->has('attachment') ? 'has-error' : '' }}" id="attachment_input_field{{$uniqueID}}"  style="display:none;">
      <label for="attachment" class="control-label">Specify Attachment</label>
      <div class="col-md-10">
          <input class="form-control" name="attachment" type="file" id="attachment{{$uniqueID}}" value="{{ old('attachment', optional($trustee)->attachment) }}" required>
          {!! $errors->first('attachment', '<p class="help-block">:message</p>') !!}
      </div>
  </div>
</div>
</div>

<script src="{{ asset('admin-lte/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
$(function () {
    //Initialize Select2 Elements
    $('.select2bs4').select2({
    theme: 'bootstrap4'
    })
});
</script>

<script>
$('#status_id{{$uniqueID}}').change(function(){
  if($(this).val() == "REMOVED"){
    $("#attachment_input_field{{$uniqueID}}").show();
    $('#attachment{{$uniqueID}}').attr('required', true);
  }else if($(this).val() == "RESIGNED"){
    $("#attachment_input_field{{$uniqueID}}").show();
    $('#attachment{{$uniqueID}}').attr('required', true);
  }else{
    $("#attachment_input_field{{$uniqueID}}").hide();
    $('#attachment{{$uniqueID}}').attr('required', false);
  }
})

$(function(){
  let selectedValue = $("#status_id{{$uniqueID}}").children("option:selected").val();
  if(selectedValue == "REMOVED"){
    $("#attachment_input_field{{$uniqueID}}").show();
    $('#attachment{{$uniqueID}}').attr('required', true);
  }else if(selectedValue == "RESIGNED"){
    $("#attachment_input_field{{$uniqueID}}").show();
    $('#attachment{{$uniqueID}}').attr('required', true);
  }else{
    $("#attachment_input_field{{$uniqueID}}").hide();
    $('#attachment{{$uniqueID}}').attr('required', false);
  }
});
</script>
