<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('formt13_attachment') ? 'has-error' : '' }}">
        <label for="formt13_attachment" class="control-label col-md-4">Form T1.3(.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-4">
            <input class="form-control" name="formt13_attachment" type="file" id="formt13_attachment" value="{{ old('formt13_attachment', optional($t13Application)->formt13_attachment) }}" required="true" >
            {!! $errors->first('formt13_attachment', '<p class="help-block">:message</p>') !!}
        </div>
          <div class="col-md-4">
              @if(optional($t13Application)->formt13_attachment)
                <label for="attachments" class="col-sm-4 col-form-label"> <a
                        href="/{{ optional($t13Application)->formt13_attachment }}">Preview</a> </label>
              @else
              <label for="attachments" class="col-sm-4 col-form-label"><span class="badge bg-danger">No
                  file uploaded</span> </label>
              @endif
        </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group {{ $errors->has('original_certificate') ? 'has-error' : '' }}">
        <label for="original_certificate" class="control-label col-md-4">Original Certificate(TI.8)(.pdf)<span style="color:red;">***</span></label>
        <div class="col-md-4">
            <input class="form-control" name="original_certificate" type="file" id="original_certificate" value="{{ old('original_certificate', optional($t13Application)->original_certificate) }}" required="true" >
            {!! $errors->first('original_certificate', '<p class="help-block">:message</p>') !!}
        </div>
      <div class="col-md-4">
        @if(optional($t13Application)->original_certificate)
          <label for="attachments" class="col-sm-4 col-form-label"> <a
                  href="/{{ optional($t13Application)->original_certificate }}">Preview</a> </label>
        @else
        <label for="attachments" class="col-sm-4 col-form-label"><span class="badge bg-danger">No
            file uploaded</span> </label>
        @endif
    </div>
  </div>
</div>
