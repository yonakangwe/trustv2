<?php
  $uniqueID = sha1(time().uniqid());
?>
<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('formt12_attachment') ? 'has-error' : '' }}">
        <label for="formt12_attachment" class="control-label col-md-4">Form TI.2 (.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-4">
            <input class="form-control" name="formt12_attachment" type="file" id="formt12_attachment" value="{{ old('formt12_attachment', optional($t12Application)->formt12_attachment)  }}"  required="true" placeholder="">
            {!! $errors->first('formt12_attachment', '<p class="help-block">:message</p>') !!}
        </div>
        @if(optional($t12Application)->formt12_attachment)
          <label for="attachments" class="col-sm-2 col-form-label"> <a
                  href="/{{ optional($t12Application)->formt12_attachment }}">Preview</a> </label>
        @else
        <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
            file</span> </label>
        @endif
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 ">
    <div class="form-group {{ $errors->has('minute_attachment') ? 'has-error' : '' }}">
        <label for="minute_attachment" class="control-label col-md-4">Minutes of the meeting approving the change(.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-4">
            <input class="form-control" name="minute_attachment" type="file" id="minute_attachment" value="{{ old('minute_attachment', optional($t12Application)->minute_attachment) }}" required="true" placeholder="">
            {!! $errors->first('minute_attachment', '<p class="help-block">:message</p>') !!}
        </div>
        @if(optional($t12Application)->minute_attachment) 
          <label for="attachments" class="col-sm-2 col-form-label"> <a
                  href="/{{ optional($t12Application)->minute_attachment }}">Preview</a> </label>
        @else
        <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
            file</span> </label>
        @endif
    </div>
  </div>
</div>
