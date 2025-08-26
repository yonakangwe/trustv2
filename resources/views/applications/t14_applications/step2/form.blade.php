<?php
  $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('formt14_attachment') ? 'has-error' : '' }}">
        <label for="formt14_attachment" class="control-label col-md-6">Form TI.4<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="formt14_attachment" type="file" id="formt14_attachment" value="{{ $t14Application->formt14_attachment }}" required="true">
            {!! $errors->first('formt14_attachment', '<p class="help-block">:message</p>') !!}
            @if(optional($t14Application)->formt14_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t14Application)->formt14_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('minute_attachment') ? 'has-error' : '' }}">
        <label for="minute_attachment" class="control-label col-md-6">Minutes of the meeting approving the change of trustees<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="minute_attachment" type="file" id="minute_attachment" value="{{ $t14Application->minute_attachment }}" required="true">
            {!! $errors->first('minute_attachment', '<p class="help-block">:message</p>') !!}
            @if(optional($t14Application)->minute_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t14Application)->minute_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif
        </div>
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('date_minute') ? 'has-error' : '' }}">
        <label for="date_minute" class="control-label col-md-6">Date of the Minute<span style="color:red;">***(Date of the meeting approving the change)</span></label>
        <div class="col-md-6">
            <input class="form-control" name="date_minute" type="date" id="date_minute" value="{{ $t14Application->date_minute }}" required="true">
            {!! $errors->first('date_minute', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
