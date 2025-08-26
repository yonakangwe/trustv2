<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('formt17_attachment') ? 'has-error' : '' }}">
        <label for="formt17_attachment" class="control-label col-md-6">Form T.I.7 (.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="formt17_attachment" type="file" id="formt17_attachment" value="{{ old('formt17_attachment', optional($t17Application)->formt17_attachment) }}" required="true" placeholder="">
            @if(optional($t17Application)->formt17_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t17Application)->formt17_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif


            {!! $errors->first('formt17_attachment', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 ">
    <div class="form-group {{ $errors->has('letter_attachment') ? 'has-error' : '' }}">
        <label for="letter_attachment" class="control-label col-md-6">Minutes of the meeting approving change of trust(.pdf)<span style="color:red;">***(Must Indicate the Date of Meeting)</span></label>
        <div class="col-md-6">
            <input class="form-control" name="letter_attachment" type="file" id="letter_attachment" value="{{ old('letter_attachment', optional($t17Application)->letter_attachment) }}" required="true" placeholder="">

            @if(optional($t17Application)->letter_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t17Application)->letter_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif

            {!! $errors->first('letter_attachment', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 ">
    <div class="form-group {{ $errors->has('constitution_attachment') ? 'has-error' : '' }}">
        <label for="constitution_attachment" class="control-label col-md-6">Constitution(.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-6">
            <input class="form-control" name="constitution_attachment" type="file" id="constitution_attachment" value="{{ old('constitution_attachment', optional($t17Application)->constitution_attachment) }}" required="true" placeholder="">
            @if(optional($t17Application)->constitution_attachment)
            <label for="attachments" class="col-sm-2 col-form-label"> <a
                    href="/{{ optional($t17Application)->constitution_attachment }}">Preview</a> </label>
            @else
            <label for="attachments" class="col-sm-2 col-form-label"><span class="badge bg-danger">No
                file</span> </label>
            @endif


            {!! $errors->first('constitution_attachment', '<p class="help-block">:message</p>') !!}
        </div>
    </div>
  </div>
</div>
