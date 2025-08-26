<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('formt16_attachment') ? 'has-error' : '' }}">
        <label for="formt16_attachment" class="control-label col-md-6">Form TI.6 (.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="formt16_attachment" type="file" id="formt16_attachment" value="{{ old('formt16_attachment', optional($t16Application)->formt16_attachment) }}" required="true" placeholder="">
           
            @if(optional($t16Application)->formt16_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t16Application)->formt16_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif
            {!! $errors->first('formt16_attachment', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 ">
    <div class="form-group {{ $errors->has('minute_attachment') ? 'has-error' : '' }}">
        <label for="minute_attachment" class="control-label col-md-6">Minutes of the meeting approving change of postal address(.pdf)<span style="color:red;">***(Must Indicate the Date of Meeting)</span></label>
        <div class="col-md-6">
            <input class="form-control" name="minute_attachment" type="file" id="minute_attachment" value="{{ old('minute_attachment', optional($t16Application)->minute_attachment) }}" required="true" placeholder="">

            @if(optional($t16Application)->minute_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t16Application)->minute_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif

            {!! $errors->first('minute_attachment', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
